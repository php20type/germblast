<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    // Facility manhours that differ from ICIMatrix
    private array $facilityHours = [
        'offices' => 0.20,
        'shoulder_pads' => 0.035,
        'helmets' => 0.045,
    ];

    // Equipment manhours that differ from ICIMatrix
    private array $equipmentHours = [
        'anesthesia_cart' => 0.12,
        'hospital_bed' => 0.25,
        'defibrillator' => 0.12,
        'ultrasound' => 0.12,
        'treadmill' => 0.08,
        'misc_carts_baskets' => 0.16,
    ];

    // Facilities missing from GermBlast: input_name => [name, manhours, facility types]
    private array $newFacilities = [
        'elementary_classrooms' => ['Elementary Classrooms', 0.50, ['elementary school']],
        'clinic_procedure_rooms' => ['Clinic - Procedure Rooms', 0.25, ['clinic']],
        'clinic_exam_room' => ['Clinic - Exam Room', 0.25, ['clinic']],
        'clinic_nurses_station' => ['Clinic - Nurses Station', 0.25, ['clinic']],
        'clinic_office' => ['Clinic - Office', 0.25, ['clinic']],
        'clinic_break_room' => ['Clinic - Break Room', 0.25, ['clinic']],
        'clinic_lobby' => ['Clinic - Lobby (price based on chair count)', 0.05, ['clinic']],
    ];

    // Master parameters missing from GermBlast: key => [label, value]
    private array $newParameters = [
        'residential_2500_price' => ['Residential less than 2500 sq ft', 349.00],
        'residential_3500_price' => ['Residential less than 3500 sq ft', 449.00],
        'residential_4500_price' => ['Residential less than 4500 sq ft', 549.00],
        'residential_5500_price' => ['Residential less than 5500 sq ft', 649.00],
        'inventory_microfiber' => ['Inventory - Disposable Microfiber (each)', 10.59],
        'inventory_atp_swabs' => ['Inventory - ATP Swabs (each)', 1.71],
        'inventory_water' => ['Inventory - Water (gallon)', 1.63],
        'inventory_oxivir' => ['Inventory - Oxivir (gallon diluted, concentrate/16)', 1.76],
        'inventory_opticide' => ['Inventory - Opticide (gallon)', 10.64],
        'inventory_halomist' => ['Inventory - Halomist (gallon)', 80.00],
        'inventory_gloves' => ['Inventory - Gloves (box)', 15.50],
        'inventory_sterifab' => ['Inventory - Sterifab (gallon)', 50.74],
        'inventory_d2' => ['Inventory - D2 (gallon)', 15.50],
        'inventory_bioshield' => ['Inventory - Bioshield 75 (gallon, if Proshield divide gallon by 8)', 10.07],
        'price_per_sq_ft' => ['Price Per Square Foot (used only in special circumstances)', 0.035],
    ];

    public function up(): void
    {
        foreach ($this->facilityHours as $inputName => $hours) {
            DB::table('facility_room_types')->where('input_name', $inputName)->update(['hours_required' => $hours]);
        }

        foreach ($this->equipmentHours as $inputName => $hours) {
            DB::table('equipment_types')->where('input_name', $inputName)->update(['hours_required' => $hours]);
        }

        $now = now();

        foreach ($this->newFacilities as $inputName => [$name, $hours, $types]) {
            DB::table('facility_room_types')->updateOrInsert(
                ['input_name' => $inputName],
                ['name' => $name, 'hours_required' => $hours, 'facility_types' => json_encode($types), 'created_at' => $now, 'updated_at' => $now]
            );
        }

        $sortOrder = (int) DB::table('survey_parameters')->max('sort_order');

        foreach ($this->newParameters as $key => [$label, $value]) {
            DB::table('survey_parameters')->updateOrInsert(
                ['key' => $key],
                ['label' => $label, 'value' => $value, 'sort_order' => ++$sortOrder, 'created_at' => $now, 'updated_at' => $now]
            );
        }
    }

    public function down(): void
    {
        DB::table('facility_room_types')->whereIn('input_name', array_keys($this->newFacilities))->delete();
        DB::table('survey_parameters')->whereIn('key', array_keys($this->newParameters))->delete();

        DB::table('facility_room_types')->where('input_name', 'offices')->update(['hours_required' => 0.25]);
        DB::table('facility_room_types')->where('input_name', 'shoulder_pads')->update(['hours_required' => 0.04]);
        DB::table('facility_room_types')->where('input_name', 'helmets')->update(['hours_required' => 0.05]);

        foreach (['anesthesia_cart' => 0.62, 'hospital_bed' => 0.75, 'defibrillator' => 0.62, 'ultrasound' => 0.62, 'treadmill' => 0.58, 'misc_carts_baskets' => 0.66] as $inputName => $hours) {
            DB::table('equipment_types')->where('input_name', $inputName)->update(['hours_required' => $hours]);
        }
    }
};
