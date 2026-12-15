<?php

namespace App\Services;

use App\Models\EmployeeAvailability;
use App\Models\ServiceOrder;
use App\Models\ServiceOrderSlot;
use App\Models\ServiceOrderSlotClock;
use Carbon\Carbon;

/**
 * FET Performance: labor budget versus actual labor for every service order in a 30 day window,
 * plus a summary per lead owner. Same labor logic as the Job Profitability report.
 */
class FetPerformanceService
{
    // Budget Hours = price / PRICE_PER_LABOR_HOUR; Budget $ = Budget Hours * BUDGET_LABOR_RATE
    private const PRICE_PER_LABOR_HOUR = 86.25;
    private const BUDGET_LABOR_RATE = 24.15;

    // Actual labor = wages * 1.20 (benefits)
    private const BENEFITS_MULTIPLIER = 1.20;

    // Ratio at or above this is shown in red
    private const DANGER_RATIO = 1.10;

    // Weekly hours before overtime when the employee has no availability limit
    private const DEFAULT_WEEKLY_LIMIT = 40;

    public function getData(Carbon $end): array
    {
        $start = $end->copy()->subDays(29)->startOfDay();
        $end = $end->copy()->endOfDay();

        $orders = ServiceOrder::where(function ($q) use ($start, $end) {
            $q->whereBetween('intended_date', [$start->toDateString(), $end->toDateString()])
              ->orWhereHas('orderSlots', function ($slotQ) use ($start, $end) {
                  $slotQ->whereBetween('scheduled_start_time', [$start, $end]);
              });
        })
        ->whereHas('orderSlots')
        ->with([
            'service.lead.company',
            'service.lead.assignee',
            'invoice',
            'orderSlots.office',
            'orderSlots.clocks',
            'orderSlots.staff.user',
        ])
        ->get();

        $cards = $orders->map(fn ($order) => $this->buildCard($order))
            ->sortBy('sort_date')
            ->values()
            ->all();

        return [
            'start' => $start,
            'end' => $end,
            'cards' => $cards,
            'summaries' => $this->buildSummaries($cards),
        ];
    }

    private function buildCard(ServiceOrder $order): array
    {
        $slots = $order->orderSlots->sortBy('scheduled_start_time')->values();
        $firstSlot = $slots->first();
        $firstSlotTime = $firstSlot->scheduled_start_time ?? ($order->intended_date ? Carbon::parse($order->intended_date) : now());

        // Invoice amount without the Sales Tax line, as Matrix does
        $price = $order->invoice
            ? collect($order->invoice->line_items ?? [])
                ->where('type', '!=', 'Sales Tax')
                ->sum(fn ($item) => (float) ($item['total'] ?? 0))
            : ($order->service->price_per_service ?? $order->service->total_price ?? 0);

        $budget = ($price / self::PRICE_PER_LABOR_HOUR) * self::BUDGET_LABOR_RATE;

        // Clocked hours per technician on this order
        $employees = [];
        foreach ($slots as $slot) {
            $slotHours = $slot->clocks->sum(fn ($clock) => $clock->clocked_hours ?? $clock->calculateHours());

            foreach ($slot->staff as $staff) {
                if (!$staff->user) {
                    continue;
                }
                $employees[$staff->user_id]['user'] = $staff->user;
                $employees[$staff->user_id]['hours'] = ($employees[$staff->user_id]['hours'] ?? 0) + $slotHours;
            }
        }

        $regularHours = 0;
        $overtimeHours = 0;
        $actual = 0;

        foreach ($employees as $userId => $employee) {
            [$regular, $overtime] = $this->splitHours($userId, $order->id, $firstSlotTime, $employee['hours']);

            $regularHours += $regular;
            $overtimeHours += $overtime;
            $actual += (($employee['user']->hourly_rate ?? 0) * $regular + ($employee['user']->overtime_rate ?? 0) * $overtime) * self::BENEFITS_MULTIPLIER;
        }

        $ratio = $budget > 0 ? $actual / $budget : 0;

        return [
            'customer' => $order->service->lead->company->name ?? 'System',
            'date' => $firstSlotTime->format('m/d/y'),
            'sort_date' => $firstSlotTime->timestamp,
            'office' => $firstSlot->office->name ?? '',
            'owner' => $order->service->lead->assignee->name ?? '',
            'reg' => $regularHours,
            'ot' => $overtimeHours,
            'total' => $regularHours + $overtimeHours,
            'budget' => $budget,
            'actual' => $actual,
            'ratio' => $ratio,
            'danger' => $ratio >= self::DANGER_RATIO,
            'order_id' => $order->id,
        ];
    }

    /**
     * Regular / overtime hours for a technician on an order, after the hours already worked
     * on other orders in the same week.
     */
    private function splitHours(int $userId, int $orderId, Carbon $date, float $hours): array
    {
        $weekStart = $date->copy()->startOfWeek();
        $weekEnd = $date->copy()->endOfWeek();

        $priorHours = ServiceOrderSlotClock::whereHas('serviceOrderSlot', function ($q) use ($userId, $orderId, $weekStart, $weekEnd) {
            $q->where('service_order_id', '!=', $orderId)
              ->whereBetween('scheduled_start_time', [$weekStart, $weekEnd])
              ->whereHas('staff', fn ($staffQ) => $staffQ->where('user_id', $userId));
        })->get()->sum(fn ($clock) => $clock->clocked_hours ?? $clock->calculateHours());

        $availability = EmployeeAvailability::where('user_id', $userId)
            ->where('start_date', '<=', $date->toDateString())
            ->where('end_date', '>=', $date->toDateString())
            ->first();

        $limit = $availability && $availability->max_hours > 0 ? $availability->max_hours : self::DEFAULT_WEEKLY_LIMIT;

        $regular = max(0, min($hours, $limit - $priorHours));

        return [$regular, $hours - $regular];
    }

    /**
     * One summary per lead owner: average ratio, jobs, budget over/under and the biggest misses.
     */
    private function buildSummaries(array $cards): array
    {
        $summaries = [];

        foreach (collect($cards)->where('owner', '!=', '')->groupBy('owner') as $owner => $ownerCards) {
            $biggestRatio = $ownerCards->sortByDesc('ratio')->first();
            $biggestAmount = $ownerCards->sortByDesc(fn ($card) => $card['actual'] - $card['budget'])->first();

            $summaries[] = [
                'owner' => $owner,
                'ratio' => $ownerCards->avg('ratio'),
                'leads_owned' => $ownerCards->count(),
                'budget_over_under' => $ownerCards->sum('actual') - $ownerCards->sum('budget'),
                'biggest_miss_ratio' => ['customer' => $this->shortName($biggestRatio['customer']), 'value' => $biggestRatio['ratio']],
                'biggest_miss_amount' => ['customer' => $this->shortName($biggestAmount['customer']), 'value' => $biggestAmount['actual'] - $biggestAmount['budget']],
            ];
        }

        return $summaries;
    }

    private function shortName(string $name): string
    {
        return mb_strlen($name) > 20 ? mb_substr($name, 0, 20) . '...' : $name;
    }
}
