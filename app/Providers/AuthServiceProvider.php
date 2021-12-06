<?php

namespace App\Providers;

use App\Models\AllotmentClass;
use App\Models\AllotmentReleaseOrder;
use App\Models\AllotmentReleaseOrderItem;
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
use App\Policies\AllotmentClassPolicy;
use App\Policies\AllotmentReleaseOrderItemPolicy;
use App\Policies\AllotmentReleaseOrderPolicy;
use App\Policies\AppropriationAdjustmentPolicy;
use App\Policies\AppropriationSourcePolicy;
use App\Policies\AugmentationPolicy;
use App\Policies\BoardPolicy;
use App\Policies\CardPolicy;
use App\Policies\ChartOfAccountPolicy;
use App\Policies\ChecklistPolicy;
use App\Policies\CreditorPolicy;
use App\Policies\EmployeePolicy;
use App\Policies\FunctionProgramProjectPolicy;
use App\Policies\FundAccountItemPolicy;
use App\Policies\FundAccountPolicy;
use App\Policies\ResponsibilityCenterPolicy;
use App\Policies\ResponsibilityCenterTypePolicy;
use App\Policies\RevisionPolicy;
use App\Policies\SignatoryPolicy;
use App\Policies\TaskPolicy;
use App\Policies\UserPolicy;
use App\Policies\VoucherPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array
     */
    protected $policies = [
        AllotmentClass::class => AllotmentClassPolicy::class,
        AllotmentReleaseOrder::class => AllotmentReleaseOrderPolicy::class,
        AllotmentReleaseOrderItem::class => AllotmentReleaseOrderItemPolicy::class,
        AppropriationAdjustment::class => AppropriationAdjustmentPolicy::class,
        AppropriationSource::class => AppropriationSourcePolicy::class,
        Augmentation::class => AugmentationPolicy::class,
        Board::class => BoardPolicy::class,
        Card::class => CardPolicy::class,
        ChartOfAccount::class => ChartOfAccountPolicy::class,
        Checklist::class => ChecklistPolicy::class,
        Creditor::class => CreditorPolicy::class,
        Employee::class => EmployeePolicy::class,
        FunctionProgramProject::class => FunctionProgramProjectPolicy::class,
        FundAccount::class => FundAccountPolicy::class,
        FundAccountItem::class => FundAccountItemPolicy::class,
        ResponsibilityCenter::class => ResponsibilityCenterPolicy::class,
        ResponsibilityCenterType::class => ResponsibilityCenterTypePolicy::class,
        Revision::class => RevisionPolicy::class,
        Signatory::class => SignatoryPolicy::class,
        Task::class => TaskPolicy::class,
        User::class => UserPolicy::class,
        Voucher::class => VoucherPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     *
     * @return void
     */
    public function boot()
    {
        $this->registerPolicies();

        // Implicitly grant "Super Admin" role all permissions
        // This works in the app by using gate-related functions like auth()->user->can() and @can()
        Gate::before(function ($user, $ability) {
            return $user->hasRole('Super Admin') ? true : null;
        });
    }
}
