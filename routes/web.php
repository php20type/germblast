<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\ActivityController;
use App\Http\Controllers\Admin\NoteController;
use App\Http\Controllers\Admin\TaskController;
use App\Http\Controllers\Admin\ActionPlanController;
use App\Http\Controllers\Admin\AuditCalendarController;
use App\Http\Controllers\Admin\AuditQuestionController;
use App\Http\Controllers\Admin\AuditController;
use App\Http\Controllers\Admin\AuditSubmissionController;
use App\Http\Controllers\Admin\EvaluationController;
use App\Http\Controllers\Admin\EvaluationQuestionController;
use App\Http\Controllers\Admin\Operations\SitProgramController;
use App\Http\Controllers\Admin\Operations\SitProgressController;
use App\Http\Controllers\Admin\Operations\SitModuleController;
use App\Http\Controllers\Admin\NotificationController;
use App\Http\Controllers\Admin\TrainingReportController;
use App\Http\Controllers\Admin\EmployeeTrainingController;
use App\Http\Controllers\Admin\EmployeeController;
use App\Http\Controllers\Admin\ExpenseReportController;
use App\Http\Controllers\Admin\RolePermissionController;
use App\Http\Controllers\Admin\ConsumableReportController;
use App\Http\Controllers\Admin\OfficeDutyController;
use App\Http\Controllers\Admin\InventoryReportController;
use App\Http\Controllers\Admin\JobProfitabilityController;
use App\Http\Controllers\Admin\ResidentialReportController;
use App\Http\Controllers\Admin\ResourceLibraryController;
use App\Http\Controllers\Admin\SopLibraryController;
use App\Http\Controllers\Admin\FetPerformanceController;
use App\Http\Controllers\Admin\RevenueReportController;
use App\Http\Controllers\Admin\SurveyConfigurationController;
use App\Http\Controllers\Admin\ChangeControlController;
use App\Http\Controllers\Admin\QuickBooksController;
use App\Http\Controllers\Admin\BusinessFailureController;
use App\Http\Controllers\Admin\IsdAttendanceController;
use App\Http\Controllers\Admin\LoanEquipmentController;
use App\Http\Controllers\Admin\AnonymousFeedbackController;
use App\Http\Controllers\Admin\TimeOffRequestController;
use App\Http\Controllers\Admin\CoreValuePraiseController;
use App\Http\Controllers\Admin\EmployeeRewardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\EmployeePerformanceController;
use App\Http\Controllers\EquipmentManagementController;
use App\Http\Controllers\WarehouseController;
use App\Http\Controllers\Admin\TrainingCategoryController;
use App\Http\Controllers\Admin\TrainingTestController;
use App\Http\Controllers\Admin\TrainingQuestionController;
use App\Http\Controllers\Admin\HR\NominationController;
use App\Http\Controllers\Employee\VotingController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

/*
|--------------------------------------------------------------------------
| Authenticated Dashboards
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', function () {
    $user = auth()->user();
    if ($user->isCustomer()) {
        return view('dashboard'); // customer dashboard
    }
    return redirect()->route('admin.dashboard'); // others
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::view('/sales/dashboard', 'sales.dashboard')->name('sales.dashboard');
    Route::view('/technician/dashboard', 'technician.dashboard')->name('technician.dashboard');
    Route::view('/client/dashboard', 'client.dashboard')->name('client.dashboard');
});

/*
|--------------------------------------------------------------------------
| Profile
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Admin Core Routes
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {

    Route::get('dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('forms', [AdminController::class, 'forms'])->name('forms.index');
    Route::get('imports', [AdminController::class, 'imports'])->name('imports.index');
    Route::get('global-search', [AdminController::class, 'search'])->name('global-search');

    // Profile
    Route::get('profile/view', [ProfileController::class, 'view'])->name('profile.view');
    Route::post('profile/update', [ProfileController::class, 'adminUpdate'])->name('profile.admin.update');

    Route::post('/tasks/ajax', [TaskController::class, 'ajax_store'])->name('task.ajax.store');

    // Activities & Notes
    Route::post('/schedule_activity', [ActivityController::class, 'schedule_activity'])->name('schedule.activity');
    Route::post('/login_activity', [ActivityController::class, 'login_activity'])->name('login.activity');
    Route::post('/log_activity/{id}', [ActivityController::class, 'log_activity'])->name('log.activity');
    Route::post('/delete_activity/{id}', [ActivityController::class, 'delete_activity'])->name('delete.activity');
    Route::post('activity/add_comment/{id}', [ActivityController::class, 'add_comment'])->name('add.activity.comment');
    Route::post('activity/delete_comment/{id}', [ActivityController::class, 'delete_comment'])->name('delete.activity.comment');
    Route::post('/add_note', [NoteController::class, 'add_note'])->name('add.note');
    Route::post('/delete_note/{id}', [NoteController::class, 'delete_note'])->name('delete.note');
    Route::post('note/add_comment/{id}', [NoteController::class, 'add_comment'])->name('add.note.comment');
    Route::post('note/delete_comment/{id}', [NoteController::class, 'delete_comment'])->name('delete.note.comment');

    // Roles
    Route::get('roles/permissions', [RolePermissionController::class, 'index'])->name('roles.permissions');
    Route::post('roles/permissions/update', [RolePermissionController::class, 'update'])->name('roles.permissions.update');

    // Employees
    Route::get('employee/index', [EmployeeController::class, 'index'])->name('employee.index');
    Route::get('employee/create', [EmployeeController::class, 'create'])->name('employee.create');
    Route::post('employee/store', [EmployeeController::class, 'store'])->name('employee.store');
    Route::get('employee/edit/{id}', [EmployeeController::class, 'edit'])->name('employee.edit');
    Route::post('employee/update/{id}', [EmployeeController::class, 'update'])->name('employee.update');
    Route::post('employee/{id}/mask-fit-test/store', [EmployeeController::class, 'storeMaskFitTest'])->name('employee.mask-fit-test.store');
    Route::post('employee/{id}/driver-log/store',[EmployeeController::class, 'storeDriverLog'])->name('employee.driver-log.store');
    Route::post('employee/{id}/driver-suspension/store',[EmployeeController::class, 'storeDriverSuspension'])->name('employee.driver-suspension.store');
    Route::post('employee/{id}/availability/store', [EmployeeController::class, 'storeAvailability'])->name('employee.availability.store');
    Route::get('operations/workforce-coverage', [EmployeeController::class, 'workforceCoverage'])->name('operations.workforce-coverage');
    Route::get('operations/action-plan', [ActionPlanController::class, 'index'])->name('operations.action-plan');
    Route::post('operations/action-plan/store', [ActionPlanController::class, 'store'])->name('operations.action-plan.store');
    Route::post('operations/action-plan/{id}/resolve', [ActionPlanController::class, 'markResolved'])->name('operations.action-plan.resolve');
    Route::get('operations/audit-calendar', [AuditCalendarController::class, 'index'])->name('operations.audit-calendar');
    Route::get('operations/audit-calendar/orders', [AuditCalendarController::class, 'auditCalendarOrders'])->name('operations.audit-calendar.orders');
    Route::get('operations/audits', [AuditController::class, 'index'])->name('operations.audits');
    Route::get('operations/audits/{id}', [AuditController::class, 'show'])->name('operations.audits.show');
    Route::post('operations/audits/{id}/finalize', [AuditController::class, 'finalize'])->name('operations.audits.finalize');
    Route::post('operations/audits/{id}/reopen', [AuditController::class, 'reopen'])->name('operations.audits.reopen');
    Route::post('operations/slots/{slot_id}/audit-this', [AuditController::class, 'auditThis'])->name('operations.slots.audit-this');
    Route::post('operations/slots/{slot_id}/cancel-audit', [AuditController::class, 'cancelAudit'])->name('operations.slots.cancel-audit');
    Route::post('operations/audits/submission', [AuditSubmissionController::class, 'store'])->name('operations.audits.submission.store');
    Route::post('operations/audits/submission/{id}/delete', [AuditSubmissionController::class, 'destroy'])->name('operations.audits.submission.destroy');
    Route::post('operations/audits/submission/{id}/update', [AuditSubmissionController::class, 'update'])->name('operations.audits.submission.update');
    Route::get('operations/evaluations', [EvaluationController::class, 'index'])->name('operations.evaluations');
    Route::get('operations/evaluations/create/{target_id}', [EvaluationController::class, 'create'])->name('operations.evaluations.create');
    Route::post('operations/evaluations/store', [EvaluationController::class, 'store'])->name('operations.evaluations.store');
    Route::get('operations/evaluations/user/{id}', [EvaluationController::class, 'show'])->name('operations.evaluations.show');
    
    // Evaluation Questions Management
    Route::get('operations/evaluation-questions', [EvaluationQuestionController::class, 'index'])->name('operations.evaluation_questions.index');
    Route::post('operations/evaluation-questions', [EvaluationQuestionController::class, 'store'])->name('operations.evaluation_questions.store');
    Route::put('operations/evaluation-questions/{id}', [EvaluationQuestionController::class, 'update'])->name('operations.evaluation_questions.update');
    Route::delete('operations/evaluation-questions/{id}', [EvaluationQuestionController::class, 'destroy'])->name('operations.evaluation_questions.destroy');

    // SIT Program
    Route::get('operations/sit-program', [SitProgramController::class, 'index'])->name('operations.sit-program.index');
    Route::post('operations/sit-program/store', [SitProgramController::class, 'store'])->name('operations.sit-program.store');

    // SIT Progress
    Route::get('operations/sit-progress', [SitProgressController::class, 'index'])->name('operations.sit-progress.index');
    Route::post('operations/sit-progress/{id}/update', [SitProgressController::class, 'update'])->name('operations.sit-progress.update');
    Route::post('operations/sit-progress/{id}/drop', [SitProgressController::class, 'drop'])->name('operations.sit-progress.drop');

    // SIT Modules (CRUD)
    Route::get('operations/sit-modules', [SitModuleController::class, 'index'])->name('operations.sit-modules.index');
    Route::post('operations/sit-modules', [SitModuleController::class, 'store'])->name('operations.sit-modules.store');
    Route::post('operations/sit-modules/reorder', [SitModuleController::class, 'reorder'])->name('operations.sit-modules.reorder');
    Route::put('operations/sit-modules/{sitModule}', [SitModuleController::class, 'update'])->name('operations.sit-modules.update');
    Route::post('operations/sit-modules/{sitModule}/toggle', [SitModuleController::class, 'toggleActive'])->name('operations.sit-modules.toggle');
    Route::delete('operations/sit-modules/{sitModule}', [SitModuleController::class, 'destroy'])->name('operations.sit-modules.destroy');


    // Expense Reports
    Route::get('expense-report/index', [ExpenseReportController::class, 'index'])->name('expense-report.index');
    Route::get('expense-report/personal/create', [ExpenseReportController::class, 'personal_create'])->name('expense-report.personal.create');
    Route::get('expense-report/corporate/create', [ExpenseReportController::class, 'corporate_create'])->name('expense-report.corporate.create');
    Route::get('expense-report/edit/{id}', [ExpenseReportController::class, 'edit'])->name('expense-report.edit');
    Route::post('expense-report/update/{id}', [ExpenseReportController::class, 'update'])->name('expense-report.update');
    Route::post('expense-report/submit/{id}', [ExpenseReportController::class, 'submit'])->name('expense-report.submit');
    Route::post('expense-report/{id}/approve-item',[ExpenseReportController::class, 'approveItem'])->name('expense-report.approve-item');
    Route::post('expense-report/{id}/unsubmit',       [ExpenseReportController::class, 'unsubmit'])->name('expense-report.unsubmit');
    Route::post('expense-report/{id}/accept-and-fill', [ExpenseReportController::class, 'acceptAndFill'])->name('expense-report.accept-and-fill');

    Route::get('equipment-management/index', [EquipmentManagementController::class, 'index'])->name('equipment-management.index');
    Route::post('equipment-management/store', [EquipmentManagementController::class, 'store'])->name('equipment-management.store');
    Route::post('equipment-management/update-status/{id}', [EquipmentManagementController::class, 'updateStatus'])->name('equipment-management.update-status');
    Route::get('equipment-management/{id}/history', [EquipmentManagementController::class, 'history'])->name('equipment-management.history');

    // Resource Library (SOPs)
    Route::get('resource-library', [SopLibraryController::class, 'index'])->name('resource-library.index');

    // Corporate Tools - Resource Library
    Route::get('corporate-tools/resource-library', [ResourceLibraryController::class, 'index'])->name('corporate-tools.resource-library');
    Route::get('corporate-tools/residential-report', [ResidentialReportController::class, 'index'])->name('corporate-tools.residential-report');
    Route::get('corporate-tools/residential-report/export/pdf', [ResidentialReportController::class, 'exportPdf'])->name('corporate-tools.residential-report.pdf');
    Route::get('corporate-tools/residential-report/export/csv', [ResidentialReportController::class, 'exportCsv'])->name('corporate-tools.residential-report.csv');
    
    // Survey Configuration
    Route::get('corporate-tools/survey-configuration', [SurveyConfigurationController::class, 'index'])->name('corporate-tools.survey-configuration');
    Route::post('corporate-tools/survey-configuration/parameters', [SurveyConfigurationController::class, 'updateParameters'])->name('corporate-tools.survey-configuration.updateParameters');
    Route::post('corporate-tools/survey-configuration/facilities', [SurveyConfigurationController::class, 'updateFacilities'])->name('corporate-tools.survey-configuration.updateFacilities');
    Route::post('corporate-tools/survey-configuration/equipment', [SurveyConfigurationController::class, 'updateEquipment'])->name('corporate-tools.survey-configuration.updateEquipment');
    Route::get('corporate-tools/revenue-report', [RevenueReportController::class, 'index'])->name('corporate-tools.revenue-report');
    Route::get('corporate-tools/fet-performance', [FetPerformanceController::class, 'index'])->name('corporate-tools.fet-performance');

    // Consumable Reports
    Route::get('consumable-reports/index', [ConsumableReportController::class, 'index'])->name('consumable-reports.index');
    Route::post('consumable-reports/store', [ConsumableReportController::class, 'store'])->name('consumable-reports.store');
    Route::put('consumable-reports/update/{id}', [ConsumableReportController::class, 'update'])->name('consumable-reports.update');
    Route::post('consumable-reports/delete/{id}', [ConsumableReportController::class, 'destroy'])->name('consumable-reports.destroy');

    // Office Duties
    Route::get('office-duties', [OfficeDutyController::class, 'index'])->name('office-duties.index');
    Route::post('office-duties/store', [OfficeDutyController::class, 'store'])->name('office-duties.store');
    Route::put('office-duties/update/{id}', [OfficeDutyController::class, 'update'])->name('office-duties.update');
    Route::post('office-duties/complete/{id}', [OfficeDutyController::class, 'complete'])->name('office-duties.complete');

    // Equipment Loan System
    Route::get('equipment-loan/index', [LoanEquipmentController::class, 'index'])->name('equipment-loan.index');
    Route::post('equipment-loan/store', [LoanEquipmentController::class, 'store'])->name('equipment-loan.store');
    Route::post('equipment-loan/{id}/checkout', [LoanEquipmentController::class, 'checkout'])->name('equipment-loan.checkout');
    Route::post('equipment-loan/{id}/disposition', [LoanEquipmentController::class, 'disposition'])->name('equipment-loan.disposition');

    // Warehouse 
    Route::get('/warehouse/maintenance-dashboard', [WarehouseController::class, 'maintenance'])->name('warehouse.maintenance');
    Route::post('/warehouse/tasks/store', [WarehouseController::class, 'store'])->name('warehouse.tasks.store');
    Route::post('/warehouse/tasks/update/{id}', [WarehouseController::class, 'update'])->name('warehouse.tasks.update');
    Route::post('/warehouse/tasks/complete/{id}', [WarehouseController::class, 'complete'])->name('warehouse.tasks.complete');
    Route::post('/warehouse/tasks/reset/{id}', [WarehouseController::class, 'reset'])->name('warehouse.tasks.reset');
    Route::post('/warehouse/tasks/delete/{id}', [WarehouseController::class, 'destroy'])->name('warehouse.tasks.destroy');

    // System Notifications
    Route::get('notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('notifications/{id}/mark-read', [NotificationController::class, 'markAsRead'])->name('notifications.mark-read');
    Route::post('notifications/mark-all-read', [NotificationController::class, 'markAllAsRead'])->name('notifications.mark-all-read');
    Route::get('notifications/latest', [NotificationController::class, 'getLatest'])->name('notifications.latest');

    // Training Categories
    Route::get('training-categories/index', [TrainingCategoryController::class, 'index'])->name('training-categories.index');
    Route::get('training-categories/create', [TrainingCategoryController::class, 'create'])->name('training-categories.create');
    Route::post('training-categories/store', [TrainingCategoryController::class, 'store'])->name('training-categories.store');
    Route::get('training-categories/edit/{id}', [TrainingCategoryController::class, 'edit'])->name('training-categories.edit');
    Route::post('training-categories/update/{id}', [TrainingCategoryController::class, 'update'])->name('training-categories.update');

    // Training Tests
    Route::get('training-tests/index', [TrainingTestController::class, 'index'])->name('training-tests.index');
    Route::get('training-tests/create', [TrainingTestController::class, 'create'])->name('training-tests.create');
    Route::post('training-tests/store', [TrainingTestController::class, 'store'])->name('training-tests.store');
    Route::get('training-tests/edit/{id}', [TrainingTestController::class, 'edit'])->name('training-tests.edit');
    Route::post('training-tests/update/{id}', [TrainingTestController::class, 'update'])->name('training-tests.update');

    // Training Questions
    Route::get('training-questions/index', [TrainingQuestionController::class, 'index'])->name('training-questions.index');
    Route::get('training-questions/show/{test_id}', [TrainingQuestionController::class, 'show'])->name('training-questions.show');
    Route::post('training-questions/store', [TrainingQuestionController::class, 'store'])->name('training-questions.store');
    Route::post('training-questions/update/{id}', [TrainingQuestionController::class, 'update'])->name('training-questions.update');

    // Training Report
    Route::get('training-report/index', [TrainingReportController::class, 'index'])->name('training-report.index');

    // Employee Training Portal
    Route::get('employee-training', [EmployeeTrainingController::class, 'index'])->name('employee-training.index');
    Route::get('employee-training/{test_id}/quiz', [EmployeeTrainingController::class, 'show'])->name('employee-training.show');
    Route::post('employee-training/{test_id}/submit', [EmployeeTrainingController::class, 'submit'])->name('employee-training.submit');
    Route::get('employee-training/certificate/{attempt_id}', [EmployeeTrainingController::class, 'certificate'])->name('employee-training.certificate');

    Route::get('/warehouse/calendar', [WarehouseController::class, 'calendar'])->name('warehouse.calendar');
    Route::post('/warehouse/calendar/store', [WarehouseController::class, 'storeSchedule'])->name('warehouse.calendar.store');
    Route::post('/warehouse/calendar/delete/{id}', [WarehouseController::class, 'destroySchedule'])->name('warehouse.calendar.destroy');
    // Anonymous Feedback
    Route::get('hr/feedback', [AnonymousFeedbackController::class, 'index'])->name('hr.feedback.index');
    Route::get('hr/feedback/create', [AnonymousFeedbackController::class, 'create'])->name('hr.feedback.create');
    Route::post('hr/feedback/store', [AnonymousFeedbackController::class, 'store'])->name('hr.feedback.store');

    // Time Off Requests
    Route::get('hr/time-off', [TimeOffRequestController::class, 'index'])->name('hr.time-off.index');
    Route::post('hr/time-off/store', [TimeOffRequestController::class, 'store'])->name('hr.time-off.store');
    Route::post('hr/time-off/{id}/approve', [TimeOffRequestController::class, 'approve'])->name('hr.time-off.approve');
    Route::post('hr/time-off/{id}/reject', [TimeOffRequestController::class, 'reject'])->name('hr.time-off.reject');

    // Nominations
    Route::get('hr/nominations', [NominationController::class, 'index'])->name('hr.nominations.index');
    Route::post('hr/nominations/cycle/store', [NominationController::class, 'storeCycle'])->name('hr.nominations.cycle.store');
    Route::post('hr/nominations/cycle/{id}/close', [NominationController::class, 'closeCycle'])->name('hr.nominations.cycle.close');

    // Core Value Praise
    Route::get('hr/praise', [CoreValuePraiseController::class, 'index'])->name('hr.praise.index');
    Route::get('hr/praise/create', [CoreValuePraiseController::class, 'create'])->name('hr.praise.create');
    Route::post('hr/praise/store', [CoreValuePraiseController::class, 'store'])->name('hr.praise.store');
    
    // Employee Voting
    Route::post('employee/voting/submit', [VotingController::class, 'submitVote'])->name('employee.voting.submit');

    // GB Rewards
    Route::get('hr/rewards', [EmployeeRewardController::class, 'index'])->name('hr.rewards.index');
    Route::post('hr/rewards/store', [EmployeeRewardController::class, 'store'])->name('hr.rewards.store');
    Route::delete('hr/rewards/{id}/destroy', [EmployeeRewardController::class, 'destroy'])->name('hr.rewards.destroy');

    // Driver Reports
    Route::get('hr/driver-report', [EmployeeController::class, 'driverReport'])->name('hr.driver-report.index');
    Route::get('employee-performance', [EmployeePerformanceController::class, 'index'])->name('employee-performance');
    Route::post('employee-performance/store', [EmployeePerformanceController::class, 'store'])->name('employee-performance.store');
    Route::post('hr/driver-report/{userId}', [EmployeeController::class, 'updateDriverReport'])->name('hr.driver-report.update');

    // HR Timecards
    Route::get('hr/timecards', [EmployeeController::class, 'hr_timecards'])->name('hr.timecards.index');

    // Employee Work Report
    Route::get('work-report', [EmployeeController::class, 'workReport'])->name('work-report.index');

    // Timecards
    Route::get('timecards', [EmployeeController::class, 'timecard_index'])->name('timecards.index');
    Route::post('timecards', [EmployeeController::class, 'store_timecard'])->name('timecards.store');
    Route::get('timecards/{id}', [EmployeeController::class, 'timecard_details'])->name('timecards.details');
    Route::put('timecards/{id}', [EmployeeController::class, 'update_timecard'])->name('timecards.update');
    Route::get('my-timeclock', [EmployeeController::class, 'my_timeclock'])->name('my-timeclock');

    // Inventory Report
    Route::get('inventory-report', [InventoryReportController::class, 'index'])->name('inventory-report.index');
    Route::post('inventory-report', [InventoryReportController::class, 'store'])->name('inventory-report.store');
    Route::post('inventory-report/{id}/update', [InventoryReportController::class, 'update'])->name('inventory-report.update');
    Route::post('inventory-report/{id}/delete', [InventoryReportController::class, 'destroy'])->name('inventory-report.destroy');

    // Job Profitability
    Route::get('job-profitability', [JobProfitabilityController::class, 'index'])->name('job-profitability.index');
    Route::get('job-profitability/pdf', [JobProfitabilityController::class, 'downloadPdf'])->name('job-profitability.pdf');
    Route::get('job-profitability/csv', [JobProfitabilityController::class, 'downloadCsv'])->name('job-profitability.csv');

    // Change Control
    Route::get('change-control', [ChangeControlController::class, 'index'])->name('change-control.index');
    Route::post('change-control', [ChangeControlController::class, 'store'])->name('change-control.store');
    Route::get('change-control/{id}', [ChangeControlController::class, 'show'])->name('change-control.show');
    Route::post('change-control/{id}/update', [ChangeControlController::class, 'update'])->name('change-control.update');
    Route::post('change-control/{id}/status', [ChangeControlController::class, 'updateStatus'])->name('change-control.status.update');
    Route::post('change-control/{id}/task', [ChangeControlController::class, 'storeTask'])->name('change-control.task.store');
    Route::post('change-control/{id}/task/{taskId}/status', [ChangeControlController::class, 'updateTaskStatus'])->name('change-control.task.status.update');
    Route::post('change-control/{id}/documentation', [ChangeControlController::class, 'storeDocumentation'])->name('change-control.documentation.store');

    // QuickBooks Export
    Route::get('quickbooks', [QuickBooksController::class, 'index'])->name('quickbooks.index');
    Route::post('quickbooks/export-customers', [QuickBooksController::class, 'exportCustomers'])->name('quickbooks.export-customers');
    Route::post('quickbooks/export-invoices', [QuickBooksController::class, 'exportInvoices'])->name('quickbooks.export-invoices');

    // Business Failures
    Route::get('business-failures', [BusinessFailureController::class, 'index'])->name('failures.index');
    Route::post('business-failures', [BusinessFailureController::class, 'store'])->name('failures.store');
    Route::post('business-failures/{id}/update', [BusinessFailureController::class, 'update'])->name('failures.update');
    Route::post('business-failures/{id}/documentation', [BusinessFailureController::class, 'storeDocumentation'])->name('failures.documentation.store');
    Route::post('business-failures/documentation/{id}/update', [BusinessFailureController::class, 'updateDocumentation'])->name('failures.documentation.update');

    // ISD Attendance Module
    Route::get('isd-attendance', [IsdAttendanceController::class, 'index'])->name('isd-attendance.index');
    Route::get('isd-attendance/campus/{campusId}', [IsdAttendanceController::class, 'attendance'])->name('isd-attendance.campus');
    Route::post('isd-attendance/store', [IsdAttendanceController::class, 'store'])->name('isd-attendance.store');
    Route::put('isd-attendance/{id}/update', [IsdAttendanceController::class, 'update'])->name('isd-attendance.update');
    Route::delete('isd-attendance/{id}/destroy', [IsdAttendanceController::class, 'destroy'])->name('isd-attendance.destroy');

    // ISD School Management
    Route::post('isd-attendance/school', [IsdAttendanceController::class, 'storeSchool'])->name('isd-attendance.school.store');
    Route::put('isd-attendance/school/{id}', [IsdAttendanceController::class, 'updateSchool'])->name('isd-attendance.school.update');
    Route::delete('isd-attendance/school/{id}', [IsdAttendanceController::class, 'destroySchool'])->name('isd-attendance.school.destroy');

    // ISD Campus Management
    Route::post('isd-attendance/campus', [IsdAttendanceController::class, 'storeCampus'])->name('isd-attendance.campus.store');
    Route::put('isd-attendance/campus/{id}', [IsdAttendanceController::class, 'updateCampus'])->name('isd-attendance.campus.update');
    Route::delete('isd-attendance/campus/{id}', [IsdAttendanceController::class, 'destroyCampus'])->name('isd-attendance.campus.destroy');
});

Route::view('survey-proposal.pdf', 'survey-proposal.pdf')->name('survey.proposal');

/*
|--------------------------------------------------------------------------
| Modular Route Files (REQUIRES)
|--------------------------------------------------------------------------
*/
require __DIR__ . '/auth.php';
require __DIR__ . '/company.php';
require __DIR__ . '/people.php';
require __DIR__ . '/lead.php';
require __DIR__ . '/sale.php';
require __DIR__ . '/survey.php';
require __DIR__ . '/service.php';
require __DIR__ . '/settings.php';
require __DIR__ . '/reports.php';
