<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\DarkModeController;
use App\Http\Controllers\AllotmentClassController;
use App\Http\Controllers\AllotmentReleaseOrderController;
use App\Http\Controllers\AppropriationAdjustmentController;
use App\Http\Controllers\AppropriationSourceController;
use App\Http\Controllers\AugmentationController;
use App\Http\Controllers\BoardController;
use App\Http\Controllers\CardController;
use App\Http\Controllers\ChartOfAccountController;
use App\Http\Controllers\ChecklistController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ResponsibilityCenterController;
use App\Http\Controllers\DisbursementVoucherController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\CreditorController;
use App\Http\Controllers\DocumentHistoryController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\RevisionController;
use App\Http\Controllers\FunctionProgramProjectController;
use App\Http\Controllers\FundAccountController;
use App\Http\Controllers\FundAccountItemController;
use App\Http\Controllers\ObligationRequestController;
use App\Http\Controllers\ObligationRequestItemsController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ResponsibilityCenterTypeController;
use App\Http\Controllers\ScbaaController;
use App\Http\Controllers\SignatoryController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\VoucherController;
use App\Http\Controllers\YearController;
use App\Models\AllotmentClass;
use App\Models\AllotmentReleaseOrder;
use App\Models\AppropriationAdjustment;
use App\Models\AppropriationSource;
use App\Models\Augmentation;
use App\Models\Board;
use App\Models\Card;
use App\Models\ChartOfAccount;
use App\Models\Checklist;
use App\Models\Creditor;
use App\Models\Employee;
use App\Models\FunctionProgramProject;
use App\Models\FundAccount;
use App\Models\FundAccountItem;
use App\Models\ResponsibilityCenter;
use App\Models\ResponsibilityCenterType;
use App\Models\Revision;
use App\Models\Signatory;
use App\Models\Task;
use App\Models\User;
use App\Models\Voucher;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('dark-mode-switcher', [DarkModeController::class, 'switch'])->name('dark-mode-switcher');

Route::middleware('loggedin')->group(function () {
    Route::get('login', [AuthController::class, 'loginView'])->name('login-view');
    Route::post('login', [AuthController::class, 'login'])->name('login');
    Route::get('register', [AuthController::class, 'registerView'])->name('register-view');
    Route::post('register', [AuthController::class, 'register'])->name('register');
});

Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'dashboard'])->name('dashboard');

    Route::name('medias.')->group(function () {
        Route::get('{route}/{id}/medias', [MediaController::class, 'show'])->name('show');
        Route::get('{route}/{id}/medias/attach', [MediaController::class, 'attachMediaForm'])->name('attachMediaForm');
        Route::get('{route}/{id}/medias/attachProfilePhotoForm', [MediaController::class, 'attachProfilePhotoForm'])->name('attachProfilePhotoForm');

        Route::post('{route}/{id}/document', [MediaController::class, 'attachDocumentStore'])->name('attachDocumentStore');
        Route::post('{route}/{id}/profile-photo', [MediaController::class, 'attachProfilePhotoStore'])->name('attachProfilePhotoStore');

        Route::get('{route}/{id}/medias/{document}/detach', [MediaController::class, 'detachMedia'])->name('detachMedia');
    });

    Route::name('responsibilityCenters.')->group(function () {
        Route::get('responsibility-centers', [ResponsibilityCenterController::class, 'index'])->middleware('can:viewAny,' . ResponsibilityCenter::class)->name('index');
        Route::get('responsibility-centers/create', [ResponsibilityCenterController::class, 'create'])->middleware('can:create,' . ResponsibilityCenter::class)->name('create');
        Route::get('responsibility-centers/responsibility-center-types', [ResponsibilityCenterController::class, 'getResponsibilityCenterTypes'])->middleware('can:create,' . ResponsibilityCenter::class)->name('responsibilityCenterTypes');
        Route::get('responsibility-centers/importForm', [ResponsibilityCenterController::class, 'importForm'])->middleware('can:viewAny,' . ResponsibilityCenter::class)->name('importForm');
        Route::get('responsibility-centers/{responsibilityCenter}', [ResponsibilityCenterController::class, 'show'])->middleware('can:view,responsibilityCenter')->name('show');
        Route::get('responsibility-centers/{responsibilityCenter}/edit', [ResponsibilityCenterController::class, 'edit'])->middleware('can:update,responsibilityCenter')->name('edit');

        Route::post('responsibility-centers/import', [ResponsibilityCenterController::class, 'import'])->middleware('can:viewAny,' . ResponsibilityCenter::class)->name('import');
        Route::post('responsibility-centers', [ResponsibilityCenterController::class, 'store'])->middleware('can:create,' . ResponsibilityCenter::class)->name('store');

        Route::put('responsibility-centers/{responsibilityCenter}', [ResponsibilityCenterController::class, 'update'])->middleware('can:update,responsibilityCenter')->name('update');

        Route::delete('responsibility-centers/{responsibilityCenter}', [ResponsibilityCenterController::class, 'destroy'])->middleware('can:forceDelete,responsibilityCenter')->name('destroy');
    });

    Route::name('users.')->group(function () {
        Route::get('users', [UserController::class, 'index'])->middleware('can:viewAny,' . User::class)->name('index');
        Route::get('users/create', [UserController::class, 'create'])->middleware('can:create,' . User::class)->name('create');
        Route::get('users/profile', [UserController::class, 'profile'])->middleware('can:viewAny,' . User::class)->name('profile');
        Route::get('users/{user}', [UserController::class, 'show'])->middleware('can:view,user')->name('show');
        Route::get('users/{user}/edit', [UserController::class, 'edit'])->middleware('can:update,user')->name('edit');
        Route::get('users/{user}/attach-role', [UserController::class, 'attachRole'])->middleware('can:attachRole,user')->name('attachRole');
        Route::get('users/{user}/attach-board', [UserController::class, 'attachBoard'])->middleware('can:attachBoard,user')->name('attachBoard');

        Route::post('users', [UserController::class, 'store'])->middleware('can:create,' . User::class)->name('store');
        Route::post('users/{user}/attach-role', [UserController::class, 'attachRoleStore'])->middleware('can:attachRole,user')->name('attachRoleStore');
        Route::post('users/{user}/attach-board', [UserController::class, 'attachBoardStore'])->middleware('can:attachBoard,user')->name('attachBoardStore');

        Route::put('users/{user}', [UserController::class, 'update'])->middleware('can:update,user')->name('update');
        Route::put('users/profile/update', [UserController::class, 'profileUpdate'])->middleware('can:viewAny,' . User::class)->name('profileUpdate');

        Route::delete('users/{user}', [UserController::class, 'destroy'])->middleware('can:delete,user')->name('destroy');
        Route::delete('users/{user}/roles/{role}/detach', [UserController::class, 'detachRole'])->middleware('can:update,user')->name('detachRole');
        Route::delete('users/{user}/boards/{board}/detach', [UserController::class, 'detachBoard'])->middleware('can:update,user')->name('detachBoard');
    });

    Route::name('employees.')->group(function () {
        Route::get('employees', [EmployeeController::class, 'index'])->middleware('can:viewAny,' . Employee::class)->name('index');
        Route::get('employees/export', [EmployeeController::class, 'export'])->middleware('can:viewAny,' . Employee::class)->name('export');
        Route::get('employees/importForm', [EmployeeController::class, 'importForm'])->middleware('can:viewAny,' . Employee::class)->name('importForm');
        Route::get('employees/create', [EmployeeController::class, 'create'])->middleware('can:create,' . Employee::class)->name('create');
        Route::get('employees/responsibility-centers', [EmployeeController::class, 'getResponsibilityCenters'])->middleware('can:create,' . Employee::class)->name('responsibilityCenters');
        Route::get('employees/{employee}', [EmployeeController::class, 'show'])->middleware('can:view,employee')->name('show');
        Route::get('employees/{employee}/edit', [EmployeeController::class, 'edit'])->middleware('can:update,employee')->name('edit');
        Route::post('employees/import', [EmployeeController::class, 'import'])->middleware('can:viewAny,' . Employee::class)->name('import');

        Route::post('employees', [EmployeeController::class, 'store'])->middleware('can:create,' . Employee::class)->name('store');

        Route::put('employees/{employee}', [EmployeeController::class, 'update'])->middleware('can:update,employee')->name('update');

        Route::delete('employees/{employee}', [EmployeeController::class, 'destroy'])->middleware('can:forceDelete,employee')->name('destroy');
    });

    Route::name('creditors.')->group(function () {
        Route::get('creditors', [CreditorController::class, 'index'])->middleware('can:viewAny,' . Creditor::class)->name('index');
        Route::get('creditors/export', [CreditorController::class, 'export'])->middleware('can:viewAny,' . Creditor::class)->name('export');
        Route::get('creditors/create', [CreditorController::class, 'create'])->middleware('can:create,' . Creditor::class)->name('create');
        Route::get('creditors/{creditor}', [CreditorController::class, 'show'])->middleware('can:view,creditor')->name('show');
        Route::get('creditors/{creditor}/edit', [CreditorController::class, 'edit'])->middleware('can:update,creditor')->name('edit');

        Route::post('creditors', [CreditorController::class, 'store'])->middleware('can:create,' . Creditor::class)->name('store');

        Route::put('creditors/{creditor}', [CreditorController::class, 'update'])->middleware('can:update,creditor')->name('update');

        Route::delete('creditors/{creditor}', [CreditorController::class, 'destroy'])->middleware('can:delete,creditor')->name('destroy');
    });

    Route::name('reports.')->prefix('reports')->group(function () {
        Route::get('responsibility-center-types', [ReportController::class, 'responsibilityCenterTypes'])->name('responsibilityCenterTypes');
        Route::get('responsibility-centers', [ReportController::class, 'responsiblityCenters'])->name('responsibilityCenters');
        Route::get('responsibility-centers-with-allotment-release-orders', [ReportController::class, 'getResponsibilityCentersWithAro'])->name('responsibilityCentersWithAro');
        Route::get('responsibility-centers-with-appropriation-adjustments', [ReportController::class, 'getResponsiblityCentersWithAppropriationAdjustment'])->name('responsibilityCentersWithAppropriationAdjustments');
        Route::get('responsibility-centers-with-augmentations', [ReportController::class, 'getResponsibilityCentersWithAugmentations'])->name('responsibilityCentersWithAugmentations');
        Route::get('get-appropriation-sources', [ReportController::class, 'getAppropriationSources'])->name('getAppropriationSources');
        Route::get('allotment-classes', [ReportController::class, 'allotmentClasses'])->name('allotmentClasses');
        Route::get('statement-of-allotment-releases', [ReportController::class, 'summaryOfAllotmentReleases'])->middleware('can:viewAllotmentReleasesSummary,' . Card::class)->name('summaryOfAllotmentReleases');
        Route::get('augmentations', [ReportController::class, 'augmentationReport'])->middleware('can:viewAugmentationReport,' . Card::class)->name('augmentationReport');
        Route::get('appropriation-adjustments', [ReportController::class, 'appropriationAdjustmentReport'])->middleware('can:viewAppropriationAdjustmentReport,' . Card::class)->name('appropriationAdjustmentReport');
        Route::get('appropriation-sources', [ReportController::class, 'appropriationSources'])->middleware('can:viewAppropriationSources,' . Card::class)->name('appropriationSources');
        Route::name('saaob.')->prefix('saaob')->group(function () {
            Route::get('excel', [ReportController::class, 'saaobExcelExport'])->middleware('can:printSaaob,' . Card::class)->name('excel');
            Route::get('lump-sum-excel', [ReportController::class, 'saaobLumpSumExcelExport'])->middleware('can:printSaaob,' . Card::class)->name('lumpSumExcel');
            Route::get('overview', [ReportController::class, 'saaobIndex'])->middleware('can:viewSaaobReport,' . Card::class)->name('index');
            Route::get('lump-sum-overview', [ReportController::class, 'lumpSumIndex'])->middleware('can:viewSaaobReport,' . Card::class)->name('lumpSumIndex');
        });

        Route::get('saaob', [ReportController::class, 'saaobReport'])->name('saaob');

        Route::name('scbaa.')->prefix('scbaa')->group(function () {
            Route::get('overview', [ScbaaController::class, 'index'])->middleware('can:viewScbaaReport,' . Card::class)->name('index');
        });

        Route::get('accounting', [ReportController::class, 'accounting'])->middleware('can:viewAccountingReport,' . Card::class)->name('accounting');
        Route::get('accounting/fund-accounts', [ReportController::class, 'getFundAccounts'])->middleware('can:viewAccountingReport,' . Card::class)->name('accounting.fundAccounts');

        Route::name('print.')->prefix('print')->group(function () {
            Route::get('saaob/{responsibilityCenter}', [ReportController::class, 'printSaaob'])->middleware('can:printSaaobReport,' . Card::class)->name('saaob');
            Route::get('summary-transaction', [ReportController::class, 'printSummaryTransaction'])->middleware('can:printSummaryTransactions,' . Card::class)->name('summaryTransaction');
            Route::get('accounting', [ReportController::class, 'printAccountingReport'])->middleware('can:printAccountingReport,' . Card::class)->name('accountingReport');
            Route::get('augmentation', [ReportController::class, 'printAugmentationReport'])->middleware('can:printAugmentationReport,' . Card::class)->name('augmentationReport');
            Route::get('allotment-release/{responsibilityCenter}', [ReportController::class, 'printAllotmentRelease'])->middleware('can:printAllotmentReleasesReport,' . Card::class)->name('allotmentRelease');
            Route::get('obligations/{responsibilityCenter}', [ReportController::class, 'printObligations'])->middleware('can:printObligations,' . Card::class)->name('obligations');
            Route::get('allotment-release-order/{allotmentReleaseOrder}', [ReportController::class, 'printAllotmentReleaseOrders'])->middleware('can:printAllotmentReleaseOrders,' . Card::class)->name('allotmentReleaseOrders');
            Route::get('scbaa/{scbaaRoot}', [ReportController::class, 'printScbaa'])->middleware('can:printScbaa,' . Card::class)->name('scbaa');
            Route::get('saaob-lump-sum/{responsibilityCenterType}', [ReportController::class, 'printLumpSum'])->middleware('can:printLumpSum,' . Card::class)->name('lumpSum');

            Route::get('preview/{documentHistory}', [ReportController::class, 'previewDocument'])->name('previewDocument');
        });
    });

    Route::get('obligation-request', [ObligationRequestController::class, 'index'])->name('obligationRequests.index');
    Route::get('obligation-request/public', [ObligationRequestController::class, 'public'])->name('obligationRequests.public');
    Route::get('obligation-request/create', [ObligationRequestController::class, 'create'])->name('obligationRequests.create');
    Route::get('obligation-request/{obligationRequest}', [ObligationRequestController::class, 'show'])->name('obligationRequests.show');
    Route::post('obligation-request', [ObligationRequestController::class, 'store'])->name('obligationRequests.store');
    Route::put('obligation-request/{obligationRequest}', [ObligationRequestController::class, 'update'])->name('obligationRequests.update');
    Route::get('obligation-request/{obligationRequest}/edit', [ObligationRequestController::class, 'edit'])->name('obligationRequests.edit');
    Route::delete('obligation-request/{obligationRequest}', [ObligationRequestController::class, 'destroy'])->name('obligationRequests.destroy');

    Route::get('obligation-request-items', [ObligationRequestItemsController::class, 'index'])->name('obligation_request_items.index');
    Route::get('obligation-request-items/show', [ObligationRequestItemsController::class, 'show'])->name('obligation_request_items.show');
    Route::get('obligation-request-items/create', [ObligationRequestItemsController::class, 'create'])->name('obligation_request_items.create');

    Route::name('functionProgramProjects.')->group(function () {
        Route::get('function-program-projects', [FunctionProgramProjectController::class, 'index'])->middleware('can:viewAny,' . FunctionProgramProject::class)->name('index');
        Route::get('function-program-projects/create', [FunctionProgramProjectController::class, 'create'])->middleware('can:create,' . FunctionProgramProject::class)->name('create');
        Route::get('function-program-projects/importForm', [FunctionProgramProjectController::class, 'importForm'])->middleware('can:create,' . FunctionProgramProject::class)->name('importForm');
        Route::get('function-program-projects/{functionProgramProject}/edit', [FunctionProgramProjectController::class, 'edit'])->middleware('can:update,functionProgramProject')->name('edit');
        Route::post('function-program-projects/import', [FunctionProgramProjectController::class, 'import'])->name('import')->middleware('can:viewAny,' . FunctionProgramProject::class);

        Route::post('function-program-projects', [FunctionProgramProjectController::class, 'store'])->middleware('can:create,' . FunctionProgramProject::class)->name('store');

        Route::put('function-program-projects/{functionProgramProject}', [FunctionProgramProjectController::class, 'update'])->middleware('can:update,functionProgramProject')->name('update');

        Route::delete('function-program-projects/{functionProgramProject}', [FunctionProgramProjectController::class, 'destroy'])->middleware('can:forceDelete,functionProgramProject')->name('destroy');
    });

    Route::name('boards.')->group(function () {
        Route::get('boards', [BoardController::class, 'index'])->middleware('can:viewAny,' . Board::class)->name('index');
        Route::get('boards/{board}', [BoardController::class, 'board'])->middleware('can:view,board')->name('board');
        Route::get('boards/{board}/cards/{card}/completed', [BoardController::class, 'completed'])->middleware('can:view,card')->name('completed');
    });

    Route::get('document/show', [DocumentController::class, 'show'])->name('document.show');
    Route::get('document/attach', [DocumentController::class, 'attach'])->name('document.attach');

    Route::get('years/{year}', [YearController::class, 'selectedYear'])->name('year.selectedYear');

    Route::name('cards.')->group(function () {
        Route::get('obligation-requests/public/search', [CardController::class, 'public'])->name('public');
        Route::get('cards', [CardController::class, 'index'])->middleware('can:viewAny,' . Card::class)->name('index');
        Route::get('cards/report-summary-transactions', [CardController::class, 'reportSummaryTransactions'])->middleware('can:viewSummaryTransactions,' . Card::class)->name('reportSummaryTransactions');
        Route::get('cards/payees', [CardController::class, 'getPayees'])->middleware('can:create,' . Card::class)->name('payees');
        Route::get('cards/chart-of-accounts', [CardController::class, 'getChartOfAccounts'])->middleware('can:create,' . Card::class)->name('chartOfAccounts');
        Route::get('cards/employees', [CardController::class, 'getEmployees'])->middleware('can:create,' . Card::class)->name('employees');
        Route::get('obligation-requests/public/cards/{card}', [CardController::class, 'showPublic'])->name('showPublic');
        Route::get('boards/{board}/cards/create', [CardController::class, 'create'])->middleware('can:create,' . Card::class)->name('create');
        Route::get('cards/responsibility-centers', [CardController::class, 'getResponsibilityCenters'])->middleware('can:create,' . Card::class)->name('responsibilityCenters');
        Route::get('cards/function-program-projects', [CardController::class, 'getFunctionProgramProjects'])->middleware('can:create,' . Card::class)->name('functionProgramProjects');
        Route::get('boards/{board}/tasks/{task}/cards/{card}', [CardController::class, 'show'])->middleware('can:view,card')->name('show');
        Route::get('boards/{board}/tasks/{task}/cards/{card}/trails', [CardController::class, 'trails'])->name('trails');
        Route::get('boards/{board}/tasks/{task}/cards/{card}/edit-amount', [CardController::class, 'editAmount'])->middleware('can:update,card')->name('editAmount');
        Route::get('boards/{board}/tasks/{task}/cards/{card}/approve', [CardController::class, 'approve'])->middleware('can:update,card')->name('approve');
        Route::get('boards/{board}/tasks/{task}/cards/{card}/mode-of-payments', [CardController::class, 'modeOfPayment'])->middleware('can:update,card')->name('modeOfPayment');
        Route::get('boards/{board}/tasks/{task}/cards/{card}/suspend', [CardController::class, 'suspendForm'])->middleware('can:update,card')->name('suspendForm');
        Route::get('boards/{board}/tasks/{task}/cards/{card}/cancel', [CardController::class, 'cancelForm'])->middleware('can:update,card')->name('cancelForm');
        Route::get('boards/{board}/tasks/{task}/cards/{card}/edit', [CardController::class, 'edit'])->middleware('can:update,card')->name('edit');

        // state
        Route::get('boards/{board}/tasks/{task}/cards/{card}/approved', [CardController::class, 'approved'])->middleware('can:update,card')->name('approved');
        Route::get('boards/{board}/tasks/{task}/cards/{card}/in-progress', [CardController::class, 'inProgress'])->middleware('can:update,card')->name('inProgress');
        Route::get('boards/{board}/tasks/{task}/cards/{card}/next-board', [CardController::class, 'nextBoard'])->middleware('can:update,card')->name('nextBoard');

        Route::post('boards/{board}/cards', [CardController::class, 'store'])->middleware('can:create,' . Card::class)->name('store');

        Route::put('boards/{board}/tasks/{task}/cards/{card}/update-amount', [CardController::class, 'updateAmount'])->middleware('can:update,card')->name('updateAmount');
        Route::put('boards/{board}/tasks/{task}/cards/{card}/suspend', [CardController::class, 'suspend'])->middleware('can:update,card')->name('suspend');
        Route::put('boards/{board}/tasks/{task}/cards/{card}/cancel', [CardController::class, 'cancel'])->middleware('can:update,card')->name('cancel');
    });

    Route::name('tasks.')->group(function () {
        Route::get('tasks', [TaskController::class, 'index'])->middleware('can:viewAny,' . Task::class)->name('index');
        Route::get('tasks/create', [TaskController::class, 'create'])->middleware('can:create,' . Task::class)->name('create');
        Route::get('boards/{board}/tasks/{task}/reviewers', [TaskController::class, 'reviewers'])->middleware('can:update,task')->name('reviewers');
        Route::get('boards/{board}/tasks/{task}/checklist', [TaskController::class, 'checklist'])->middleware('can:update,task')->name('checklist');
        Route::get('boards/{board}/tasks/{task}/edit', [TaskController::class, 'edit'])->middleware('can:update,task')->name('edit');

        Route::post('boards/{board}/tasks/{task}/attachUserStore', [TaskController::class, 'attachUserStore'])->middleware('can:update,task')->name('attachUserStore');
        Route::post('tasks', [TaskController::class, 'store'])->middleware('can:create,' . Task::class)->name('store');

        Route::put('boards/{board}/tasks/{task}', [TaskController::class, 'update'])->middleware('can:update,task')->name('update');

        Route::delete('tasks/{task}', [TaskController::class, 'destroy'])->middleware('can:delete,task')->name('destroy');
    });

    Route::name('checklists.')->group(function () {
        Route::get('checklists', [ChecklistController::class, 'index'])->middleware('can:viewAny,' . Checklist::class)->name('index');
        Route::get('checklists/create', [ChecklistController::class, 'createChecklist'])->middleware('can:create,' . Checklist::class)->name('createChecklist');

        Route::get('boards/{board}/tasks/{task}/checklists/attach', [ChecklistController::class, 'create'])->middleware('can:create,' . Checklist::class)->name('create');
        Route::get('boards/{board}/tasks/{task}/chart-of-accounts', [ChecklistController::class, 'chartOfAccounts'])->middleware('can:create,' . Checklist::class)->name('chartOfAccounts');
        Route::get('boards/{board}/tasks/{task}/checklists', [ChecklistController::class, 'checklists'])->middleware('can:create,' . Checklist::class)->name('checklists');
        Route::get('boards/{board}/tasks/{task}/checklists/{checklist}/edit', [ChecklistController::class, 'edit'])->middleware('can:update,checklist')->name('edit');
        Route::get('checklists/chart-of-accounts', [ChecklistController::class, 'getChartOfAccounts'])->name('getChartOfAccounts');

        Route::get('checklists/{checklist}/edit', [ChecklistController::class, 'editChecklist'])->middleware('can:update,checklist')->name('editChecklist');

        Route::post('boards/{board}/tasks/{task}/checklists', [ChecklistController::class, 'store'])->middleware('can:create,' . Checklist::class)->name('store');

        Route::post('checklists', [ChecklistController::class, 'storeChecklist'])->middleware('can:create,' . Checklist::class)->name('storeChecklist');

        Route::put('boards/{board}/tasks/{task}/checklists/{checklist}', [ChecklistController::class, 'update'])->middleware('can:update,checklist')->name('update');

        Route::put('checklists/{checklist}', [ChecklistController::class, 'updateChecklist'])->middleware('can:update,checklist')->name('updateChecklist');

        Route::delete('checklists/{checklist}', [ChecklistController::class, 'destroy'])->middleware('can:forceDelete,checklist')->name('destroy');
    });

    Route::name('cards.')->group(function () {
        Route::post('tasks/{task}/cards/{card}/move-to-task', [CardController::class, 'moveToTask'])->middleware('can:update,card')->name('moveToTask');
        Route::post('/boards/{board}/tasks/{task}/cards/{card}/comment', [CardController::class, 'addComment'])->middleware('can:update,card')->name('addComment');
        Route::get('cards/export', [CardController::class, 'export'])->middleware('can:viewAny,' . Card::class)->name('export');
    });

    Route::name('chartOfAccounts.')->group(function () {
        Route::get('chart-of-accounts', [ChartOfAccountController::class, 'index'])->middleware('can:viewAny,' . ChartOfAccount::class)->name('index');
        Route::get('chart-of-accounts/create', [ChartOfAccountController::class, 'create'])->middleware('can:create,' . ChartOfAccount::class)->name('create');
        Route::get('chart-of-accounts/parent-chart-of-accounts', [ChartOfAccountController::class, 'getParentChartOfAccounts'])->middleware('can:create,' . ChartOfAccount::class)->name('parentChartOfAccounts');
        Route::get('chart-of-accounts/allotment-classes', [ChartOfAccountController::class, 'getAllotmentClasses'])->middleware('can:create,' . ChartOfAccount::class)->name('allotmentClasses');
        Route::get('chart-of-accounts/revisions', [ChartOfAccountController::class, 'getRevisions'])->middleware('can:create,' . ChartOfAccount::class)->name('revisions');
        Route::get('chart-of-accounts/importForm', [ChartOfAccountController::class, 'importForm'])->middleware('can:create,' . ChartOfAccount::class)->name('importForm');
        Route::get('chart-of-accounts/{chartOfAccount}', [ChartOfAccountController::class, 'show'])->middleware('can:view,chartOfAccount')->name('show');
        Route::get('chart-of-accounts/{chartOfAccount}/edit', [ChartOfAccountController::class, 'edit'])->middleware('can:update,chartOfAccount')->name('edit');
        Route::post('chart-of-accounts/import', [ChartOfAccountController::class, 'import'])->middleware('can:create,' . ChartOfAccount::class)->name('import');

        Route::post('chart-of-accounts', [ChartOfAccountController::class, 'store'])->middleware('can:create,' . ChartOfAccount::class)->name('store');

        Route::put('chart-of-accounts/{chartOfAccount}', [ChartOfAccountController::class, 'update'])->middleware('can:update,chartOfAccount')->name('update');

        Route::delete('chart-of-accounts/{chartOfAccount}', [ChartOfAccountController::class, 'destroy'])->middleware('can:delete,chartOfAccount')->name('destroy');
    });

    Route::name('responsibilityCenterTypes.')->group(function () {
        Route::get('responsibility-center-types', [ResponsibilityCenterTypeController::class, 'index'])->middleware('can:viewAny,' . ResponsibilityCenterType::class)->name('index');
        Route::get('responsibility-center-types/create', [ResponsibilityCenterTypeController::class, 'create'])->middleware('can:create,' . ResponsibilityCenterType::class)->name('create');
        Route::get('responsibility-center-types/{responsibilityCenterType}', [ResponsibilityCenterTypeController::class, 'show'])->middleware('can:view,responsibilityCenterType')->name('show');
        Route::get('responsibility-center-types/{responsibilityCenterType}/edit', [ResponsibilityCenterTypeController::class, 'edit'])->middleware('can:update,responsibilityCenterType')->name('edit');

        Route::post('responsibility-center-types', [ResponsibilityCenterTypeController::class, 'store'])->middleware('can:create,' . ResponsibilityCenterType::class)->name('store');

        Route::put('responsibility-center-types/{responsibilityCenterType}', [ResponsibilityCenterTypeController::class, 'update'])->middleware('can:update,responsibilityCenterType')->name('update');

        Route::delete('responsibility-center-types/{responsibilityCenterType}', [ResponsibilityCenterTypeController::class, 'destroy'])->middleware('can:delete,responsibilityCenterType')->name('destroy');
    });

    Route::name('fundAccounts.')->group(function () {
        Route::get('fund-accounts', [FundAccountController::class, 'index'])->middleware('can:viewAny,' . FundAccount::class)->name('index');
        Route::get('fund-accounts/create', [FundAccountController::class, 'create'])->middleware('can:create,' . FundAccount::class)->name('create');
        Route::get('fund-accounts/parent-fund-accounts', [FundAccountController::class, 'getParentFundAccounts'])->middleware('can:create,' . FundAccount::class)->name('parentFundAccounts');
        Route::get('fund-accounts/{fundAccount}', [FundAccountController::class, 'show'])->middleware('can:view,fundAccount')->name('show');
        Route::get('fund-accounts/{fundAccount}/edit', [FundAccountController::class, 'edit'])->middleware('can:update,fundAccount')->name('edit');

        Route::post('fund-accounts', [FundAccountController::class, 'store'])->middleware('can:create,' . FundAccount::class)->name('store');

        Route::put('fund-accounts/{fundAccount}', [FundAccountController::class, 'update'])->middleware('can:update,fundAccount')->name('update');

        Route::delete('fund-accounts/{fundAccount}', [FundAccountController::class, 'destroy'])->middleware('can:delete,fundAccount')->name('destroy');
        Route::delete('fund-accounts/{fundAccount}/sub-fund-accounts/{subFundAccount}/detach', [FundAccountController::class, 'detachSubFundAccount'])->middleware('can:update,fundAccount')->name('detachSubFundAccount');
    });

    Route::name('fundAccountItems.')->group(function () {
        Route::get('fund-accounts/{fundAccount}/fund-account-items/create', [FundAccountItemController::class, 'create'])->middleware('can:create,' . FundAccountItem::class)->name('create');
        Route::get('fund-accounts/{fundAccount}/fund-account-items/{fundAccountItem}/edit', [FundAccountItemController::class, 'edit'])->middleware('can:update,fundAccountItem')->name('edit');
        Route::get('fund-accounts/responsibility-centers', [FundAccountItemController::class, 'getResponsibilityCenters'])->middleware('can:create,' . FundAccountItem::class)->name('responsibilityCenters');
        Route::get('fund-accounts/function-program-projects', [FundAccountItemController::class, 'getFunctionProgramProjects'])->middleware('can:create,' . FundAccountItem::class)->name('functionProgramProjects');

        Route::post('fund-accounts{fundAccount}/fund-account-items', [FundAccountItemController::class, 'store'])->middleware('can:create,' . FundAccountItem::class)->name('store');

        Route::put('fund-accounts/{fundAccount}/fund-account-items/{fundAccountItem}', [FundAccountItemController::class, 'update'])->middleware('can:update,fundAccountItem')->name('update');

        Route::delete('fund-accounts/{fundAccount}/fund-account-items/{fundAccountItem}', [FundAccountItemController::class, 'destroy'])->middleware('can:delete,fundAccountItem')->name('destroy');
    });

    // Templates
    Route::get('logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('admin-dashboard', [PageController::class, 'dashboard'])->name('admin-dashboard');
    Route::get('inbox-page', [PageController::class, 'inbox'])->name('inbox');
    Route::get('file-manager-page', [PageController::class, 'fileManager'])->name('file-manager');
    Route::get('point-of-sale-page', [PageController::class, 'pointOfSale'])->name('point-of-sale');
    Route::get('chat-page', [PageController::class, 'chat'])->name('chat');
    Route::get('post-page', [PageController::class, 'post'])->name('post');
    Route::get('crud-data-list-page', [PageController::class, 'crudDataList'])->name('crud-data-list');
    Route::get('crud-form-page', [PageController::class, 'crudForm'])->name('crud-form');
    Route::get('users-layout-1-page', [PageController::class, 'usersLayout1'])->name('users-layout-1');
    Route::get('users-layout-2-page', [PageController::class, 'usersLayout2'])->name('users-layout-2');
    Route::get('users-layout-3-page', [PageController::class, 'usersLayout3'])->name('users-layout-3');
    Route::get('profile-overview-1-page', [PageController::class, 'profileOverview1'])->name('profile-overview-1');
    Route::get('profile-overview-2-page', [PageController::class, 'profileOverview2'])->name('profile-overview-2');
    Route::get('profile-overview-3-page', [PageController::class, 'profileOverview3'])->name('profile-overview-3');
    Route::get('wizard-layout-1-page', [PageController::class, 'wizardLayout1'])->name('wizard-layout-1');
    Route::get('wizard-layout-2-page', [PageController::class, 'wizardLayout2'])->name('wizard-layout-2');
    Route::get('wizard-layout-3-page', [PageController::class, 'wizardLayout3'])->name('wizard-layout-3');
    Route::get('blog-layout-1-page', [PageController::class, 'blogLayout1'])->name('blog-layout-1');
    Route::get('blog-layout-2-page', [PageController::class, 'blogLayout2'])->name('blog-layout-2');
    Route::get('blog-layout-3-page', [PageController::class, 'blogLayout3'])->name('blog-layout-3');
    Route::get('pricing-layout-1-page', [PageController::class, 'pricingLayout1'])->name('pricing-layout-1');
    Route::get('pricing-layout-2-page', [PageController::class, 'pricingLayout2'])->name('pricing-layout-2');
    Route::get('invoice-layout-1-page', [PageController::class, 'invoiceLayout1'])->name('invoice-layout-1');
    Route::get('invoice-layout-2-page', [PageController::class, 'invoiceLayout2'])->name('invoice-layout-2');
    Route::get('faq-layout-1-page', [PageController::class, 'faqLayout1'])->name('faq-layout-1');
    Route::get('faq-layout-2-page', [PageController::class, 'faqLayout2'])->name('faq-layout-2');
    Route::get('faq-layout-3-page', [PageController::class, 'faqLayout3'])->name('faq-layout-3');
    Route::get('login-page', [PageController::class, 'login'])->name('login');
    Route::get('register-page', [PageController::class, 'register'])->name('register');
    Route::get('error-page-page', [PageController::class, 'errorPage'])->name('error-page');
    Route::get('update-profile-page', [PageController::class, 'updateProfile'])->name('update-profile');
    Route::get('change-password-page', [PageController::class, 'changePassword'])->name('change-password');
    Route::get('regular-table-page', [PageController::class, 'regularTable'])->name('regular-table');
    Route::get('tabulator-page', [PageController::class, 'tabulator'])->name('tabulator');
    Route::get('accordion-page', [PageController::class, 'accordion'])->name('accordion');
    Route::get('button-page', [PageController::class, 'button'])->name('button');
    Route::get('modal-page', [PageController::class, 'modal'])->name('modal');
    Route::get('alert-page', [PageController::class, 'alert'])->name('alert');
    Route::get('progress-bar-page', [PageController::class, 'progressBar'])->name('progress-bar');
    Route::get('tooltip-page', [PageController::class, 'tooltip'])->name('tooltip');
    Route::get('dropdown-page', [PageController::class, 'dropdown'])->name('dropdown');
    Route::get('toast-page', [PageController::class, 'toast'])->name('toast');
    Route::get('typography-page', [PageController::class, 'typography'])->name('typography');
    Route::get('icon-page', [PageController::class, 'icon'])->name('icon');
    Route::get('loading-icon-page', [PageController::class, 'loadingIcon'])->name('loading-icon');
    Route::get('regular-form-page', [PageController::class, 'regularForm'])->name('regular-form');
    Route::get('datepicker-page', [PageController::class, 'datepicker'])->name('datepicker');
    Route::get('tail-select-page', [PageController::class, 'tailSelect'])->name('tail-select');
    Route::get('file-upload-page', [PageController::class, 'fileUpload'])->name('file-upload');
    Route::get('wysiwyg-editor-page', [PageController::class, 'wysiwygEditor'])->name('wysiwyg-editor');
    Route::get('validation-page', [PageController::class, 'validation'])->name('validation');
    Route::get('chart-page', [PageController::class, 'chart'])->name('chart');
    Route::get('slider-page', [PageController::class, 'slider'])->name('slider');
    Route::get('image-zoom-page', [PageController::class, 'imageZoom'])->name('image-zoom');

    Route::name('appropriationSources.')->group(function () {
        Route::get('appropriation-sources', [AppropriationSourceController::class, 'index'])->middleware('can:viewAny,' . AppropriationSource::class)->name('index');
        Route::get('appropriation-sources/create', [AppropriationSourceController::class, 'create'])->middleware('can:create,' . AppropriationSource::class)->name('create');
        Route::get('appropriation-sources/{appropriationSource}', [AppropriationSourceController::class, 'show'])->middleware('can:view,appropriationSource')->name('show');
        Route::get('appropriation-sources/{appropriationSource}/edit', [AppropriationSourceController::class, 'edit'])->middleware('can:update,appropriationSource')->name('edit');

        Route::post('appropriation-sources', [AppropriationSourceController::class, 'store'])->middleware('can:create,' . AppropriationSource::class)->name('store');

        Route::put('appropriation-sources/{appropriationSource}', [AppropriationSourceController::class, 'update'])->middleware('can:update,appropriationSource')->name('update');

        Route::delete('appropriation-sources/{appropriationSource}', [AppropriationSourceController::class, 'destroy'])->middleware('can:delete,appropriationSource')->name('destroy');
    });

    Route::name('appropriationAdjustments.')->group(function () {
        Route::get('appropriation-adjustments', [AppropriationAdjustmentController::class, 'index'])->middleware('can:viewAny,' . AppropriationAdjustment::class)->name('index');
        Route::get('appropriation-adjustments/create', [AppropriationAdjustmentController::class, 'create'])->middleware('can:create,' . AppropriationAdjustment::class)->name('create');
        Route::get('appropriation-adjustments/appropriation-sources', [AppropriationAdjustmentController::class, 'getAppropriationSources'])->middleware('can:create,' . AppropriationAdjustment::class)->name('appropriationSources');
        Route::get('appropriation-adjustments/chart-of-accounts', [AppropriationAdjustmentController::class, 'getChartOfAccounts'])->middleware('can:create,' . AppropriationAdjustment::class)->name('chartOfAccounts');
        Route::get('appropriation-adjustments/responsibility-centers', [AppropriationAdjustmentController::class, 'getResponsibilityCenters'])->middleware('can:create,' . AppropriationAdjustment::class)->name('responsibilityCenters');
        Route::get('appropriation-adjustments/{appropriationAdjustment}', [AppropriationAdjustmentController::class, 'show'])->middleware('can:view,appropriationAdjustment')->name('show');
        Route::get('appropriation-adjustments/{appropriationAdjustment}/edit', [AppropriationAdjustmentController::class, 'edit'])->middleware('can:update,appropriationAdjustment')->name('edit');
        Route::get('appropriation-adjustments/{appropriationAdjustment}/add-fund', [AppropriationAdjustmentController::class, 'addFund'])->middleware('can:create,' . AppropriationAdjustment::class)->name('addFund');

        Route::post('appropriation-adjustments', [AppropriationAdjustmentController::class, 'store'])->middleware('can:create,' . AppropriationAdjustment::class)->name('store');

        Route::put('appropriation-adjustments/{appropriationAdjustment}', [AppropriationAdjustmentController::class, 'update'])->middleware('can:update,appropriationAdjustment')->name('update');

        Route::delete('appropriation-adjustments/{appropriationAdjustment}', [AppropriationAdjustmentController::class, 'destroy'])->middleware('can:delete,appropriationAdjustment')->name('destroy');
    });

    Route::name('allotmentReleaseOrders.')->prefix('allotment-release-orders')->group(function () {
        Route::get('', [AllotmentReleaseOrderController::class, 'index'])->middleware('can:viewAny,' . AllotmentReleaseOrder::class)->name('index');
        Route::get('create', [AllotmentReleaseOrderController::class, 'create'])->middleware('can:create,' . AllotmentReleaseOrder::class)->name('create');
        Route::get('responsibility-centers', [AllotmentReleaseOrderController::class, 'getResponsibilityCenters'])->middleware('can:create,' . AllotmentReleaseOrder::class)->name('responsibilityCenters');
        Route::get('function-program-projects', [AllotmentReleaseOrderController::class, 'getFunctionProgramProjects'])->middleware('can:create,' . AllotmentReleaseOrder::class)->name('functionProgramProjects');
        Route::get('chart-of-accounts', [AllotmentReleaseOrderController::class, 'getChartOfAccounts'])->middleware('can:create,' . AllotmentReleaseOrder::class)->name('chartOfAccounts');
        Route::get('fund-accounts', [AllotmentReleaseOrderController::class, 'getFundAccounts'])->middleware('can:create,' . AllotmentReleaseOrder::class)->name('fundAccounts');
        Route::get('{allotmentReleaseOrder}', [AllotmentReleaseOrderController::class, 'show'])->middleware('can:view,allotmentReleaseOrder')->name('show');
        Route::get('{allotmentReleaseOrder}/add-items', [AllotmentReleaseOrderController::class, 'addItem'])->middleware('can:update,allotmentReleaseOrder')->name('addItem');
        Route::get('{allotmentReleaseOrder}/edit', [AllotmentReleaseOrderController::class, 'edit'])->middleware('can:update,allotmentReleaseOrder')->name('edit');

        Route::get('{allotmentReleaseOrder}/allotment-release-order-item/{allotmentReleaseOrderItem}/edit', [AllotmentReleaseOrderController::class, 'editItem'])->middleware('can:update,allotmentReleaseOrderItem')->name('editItem');
        Route::get('{allotmentReleaseOrder}/allotment-release-order-item/{allotmentReleaseOrderItem}/transactions', [AllotmentReleaseOrderController::class, 'itemTransactions'])->middleware('can:view,allotmentReleaseOrderItem')->name('itemTransactions');

        Route::put('{allotmentReleaseOrder}/allotment-release-order-item/{allotmentReleaseOrderItem}', [AllotmentReleaseOrderController::class, 'updateItem'])->middleware('can:update,allotmentReleaseOrderItem')->name('updateItem');

        Route::delete('{allotmentReleaseOrder}', [AllotmentReleaseOrderController::class, 'destroy'])->middleware('can:delete,allotmentReleaseOrder')->name('destroy');
    });

    Route::name('augmentations.')->group(function () {
        Route::get('augmentations', [AugmentationController::class, 'index'])->middleware('can:viewAny,' . Augmentation::class)->name('index');
        Route::get('augmentations/create/{augmentationType}', [AugmentationController::class, 'create'])->middleware('can:create,' . Augmentation::class)->name('create');
        Route::get('augmentations/appropriation-sources', [AugmentationController::class, 'getAppropriationSources'])->middleware('can:create,' . Augmentation::class)->name('appropriationSources');
        Route::get('augmentations/responsibility-centers', [AugmentationController::class, 'getResponsibilityCenters'])->middleware('can:create,' . Augmentation::class)->name('responsibilityCenters');
        Route::get('augmentations/function-program-projects', [AugmentationController::class, 'getFunctionProgramProjects'])->middleware('can:create,' . Augmentation::class)->name('functionProgramProjects');
        Route::get('augmentations/chart-of-accounts', [AugmentationController::class, 'getChartOfAccounts'])->middleware('can:create,' . Augmentation::class)->name('chartOfAccounts');
        Route::get('augmentations/allotments', [AugmentationController::class, 'allotmentReleaseOrderItems'])->middleware('can:create,' . Augmentation::class)->name('allotmentReleaseOrderItems');

        Route::get('augmentations/{augmentation}', [AugmentationController::class, 'show'])->middleware('can:view,augmentation')->name('show');
        Route::get('augmentations/{augmentation}/edit', [AugmentationController::class, 'edit'])->middleware('can:update,augmentation')->name('edit');

        Route::post('augmentations', [AugmentationController::class, 'store'])->middleware('can:create,' . Augmentation::class)->name('store');

        Route::put('augmentations/{augmentation}', [AugmentationController::class, 'update'])->middleware('can:update,augmentation')->name('update');

        Route::delete('augmentations/{augmentation}', [AugmentationController::class, 'destroy'])->middleware('can:delete,augmentation')->name('destroy');
    });

    Route::name('allotmentClasses.')->group(function () {
        Route::get('allotment-classes', [AllotmentClassController::class, 'index'])->middleware('can:viewAny,' . AllotmentClass::class)->name('index');
        Route::get('allotment-classes/create', [AllotmentClassController::class, 'create'])->middleware('can:create,' . AllotmentClass::class)->name('create');
        Route::get('allotment-classes/{allotmentClass}', [AllotmentClassController::class, 'show'])->middleware('can:view,allotmentClass')->name('show');
        Route::get('allotment-classes/{allotmentClass}/edit', [AllotmentClassController::class, 'edit'])->middleware('can:update,allotmentClass')->name('edit');

        Route::post('allotment-classes', [AllotmentClassController::class, 'store'])->middleware('can:create,' . AllotmentClass::class)->name('store');

        Route::put('allotment-classes/{allotmentClass}', [AllotmentClassController::class, 'update'])->middleware('can:update,allotmentClass')->name('update');

        Route::delete('allotment-classes/{allotmentClass}', [AllotmentClassController::class, 'destroy'])->middleware('can:delete,allotmentClass')->name('destroy');
    });

    Route::name('revisions.')->group(function () {
        Route::get('revisions', [RevisionController::class, 'index'])->middleware('can:viewAny,' . Revision::class)->name('index');
        Route::get('revisions/create', [RevisionController::class, 'create'])->middleware('can:create,' . Revision::class)->name('create');
        Route::get('revisions/{revision}', [RevisionController::class, 'show'])->middleware('can:view,revision')->name('show');
        Route::get('revisions/{revision}/edit', [RevisionController::class, 'edit'])->middleware('can:update,revision')->name('edit');

        Route::post('revisions', [RevisionController::class, 'store'])->middleware('can:create,' . Revision::class)->name('store');

        Route::put('revisions/{revision}', [RevisionController::class, 'update'])->middleware('can:update,revision')->name('update');

        Route::delete('revisions/{revision}', [RevisionController::class, 'destroy'])->middleware('can:delete,revision')->name('destroy');
    });

    Route::name('vouchers.')->group(function () {
        Route::get('vouchers', [VoucherController::class, 'index'])->middleware('can:viewAny,' . Voucher::class)->name('index');
        Route::get('vouchers/create', [VoucherController::class, 'create'])->middleware('can:create,' . Voucher::class)->name('create');
        Route::get('boards/{board}/cards/{card}/attach-voucher', [VoucherController::class, 'attachVoucher'])->middleware('can:update,card')->name('attachVoucher');
        Route::get('vouchers/{voucher}', [VoucherController::class, 'show'])->middleware('can:view,voucher')->name('show');
        Route::get('vouchers/{voucher}/edit', [VoucherController::class, 'edit'])->middleware('can:update,voucher')->name('edit');

        Route::post('vouchers', [VoucherController::class, 'store'])->middleware('can:create,' . Voucher::class)->name('store');

        Route::put('vouchers/{voucher}', [VoucherController::class, 'update'])->middleware('can:update,voucher')->name('update');

        Route::delete('vouchers/{voucher}', [VoucherController::class, 'destroy'])->middleware('can:delete,voucher')->name('destroy');
    });

    Route::name('signatories.')->group(function () {
        Route::get('signatories', [SignatoryController::class, 'index'])->middleware('can:viewAny,' . Signatory::class)->name('index');
        Route::get('signatories/create', [SignatoryController::class, 'create'])->middleware('can:create,' . Signatory::class)->name('create');
        Route::get('signatories/boards', [SignatoryController::class, 'boards'])->middleware('can:create,' . Signatory::class)->name('boards');
        Route::get('signatories/positions', [SignatoryController::class, 'getPositions'])->middleware('can:create,' . Signatory::class)->name('positions');
        Route::get('signatories/{signatory}/edit', [SignatoryController::class, 'edit'])->middleware('can:update,signatory')->name('edit');

        Route::post('signatories', [SignatoryController::class, 'store'])->middleware('can:create,' . Signatory::class)->name('store');

        Route::put('signatories/{signatory}', [SignatoryController::class, 'update'])->middleware('can:update,signatory')->name('update');

        Route::delete('signatories/{signatory}', [SignatoryController::class, 'destroy'])->middleware('can:delete,signatory')->name('destroy');
    });

    Route::name('documentHistories.')->prefix('document-histories')->group(function () {
        Route::get('{reportType}', [DocumentHistoryController::class, 'index'])->name('index');
    });

    Route::name('scbaa.')->group(function () {
        Route::get('statement-of-comparison-of-budget-and-actual-amounts', [ScbaaController::class, 'index'])->name('index');
        Route::get('root-particulars', [ScbaaController::class, 'getRootParticulars'])->name('rootParticulars');
    });
});
