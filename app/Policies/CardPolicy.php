<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Card;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class CardPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function viewAny(User $user)
    {
        if ($user->can('cards_access')) {
            return true;
        }
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Card  $card
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user, Card $card)
    {
        if ($user->can('cards_show')) {
            return true;
        }
    }

    /**
     * Determine whether the user can create models.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function create(User $user)
    {
        if ($user->can('cards_create')) {
            return true;
        }
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Card  $card
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(User $user, Card $card)
    {
        if ($user->can('cards_edit')) {
            return true;
        }
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Card  $card
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $user, Card $card)
    {
        return $user->hasRole(UserRole::SUPER_ADMIN);
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Card  $card
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restore(User $user, Card $card)
    {
        return $user->hasAnyRole([
            UserRole::SUPER_ADMIN,
            UserRole::BUDGET_ADMIN,
        ]);
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Card  $card
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function forceDelete(User $user, Card $card)
    {
        return $user->hasRole(UserRole::SUPER_ADMIN);
    }

    public function viewAccountingReport(User $user)
    {
        return $user->hasAnyRole([
            UserRole::SUPER_ADMIN,
            UserRole::ACCOUNTING_ADMIN,
            UserRole::ACCOUNTING_OFFICER,
        ]);
    }

    public function printAccountingReport(User $user)
    {
        if ($user->can('print_accounting_report')) {
            return true;
        }
    }

    public function viewSummaryTransactions(User $user)
    {
        return $user->hasAnyRole([
            UserRole::SUPER_ADMIN,
            UserRole::ACCOUNTING_ADMIN,
            UserRole::ACCOUNTING_OFFICER,
            UserRole::BUDGET_ADMIN,
            UserRole::BUDGET_OFFICER,
            UserRole::TREASURY_ADMIN,
            UserRole::TREASURY_OFFICER,
        ]);
    }

    public function printSummaryTransactions(User $user)
    {
        if ($user->can('print_summary_transactions')) {
            return true;
        }
    }

    public function viewAppropriationSources(User $user)
    {
        return $user->hasAnyRole([
            UserRole::SUPER_ADMIN,
            UserRole::BUDGET_ADMIN,
            UserRole::BUDGET_OFFICER,
        ]);
    }

    public function printAppropriationSourcesReport(User $user)
    {
        if ($user->can('print_appropriation_sources_report')) {
            return true;
        }
    }

    public function viewAllotmentReleasesSummary(User $user)
    {
        return $user->hasAnyRole([
            UserRole::SUPER_ADMIN,
            UserRole::BUDGET_ADMIN,
            UserRole::BUDGET_OFFICER,
        ]);
    }

    public function viewSaaobReport(User $user)
    {
        return $user->hasAnyRole([
            UserRole::SUPER_ADMIN,
            UserRole::BUDGET_ADMIN,
            UserRole::BUDGET_OFFICER,
        ]);
    }

    public function printSaaobReport(User $user)
    {
        if ($user->can('print_saaob_report')) {
            return true;
        }
    }

    public function viewAppropriationAdjustmentReport(User $user)
    {
        return $user->hasAnyRole([
            UserRole::SUPER_ADMIN,
            UserRole::BUDGET_ADMIN,
            UserRole::BUDGET_OFFICER,
        ]);
    }

    public function viewAugmentationReport(User $user)
    {
        return $user->hasAnyRole([
            UserRole::SUPER_ADMIN,
            UserRole::BUDGET_ADMIN,
            UserRole::BUDGET_OFFICER,
        ]);
    }

    public function printAugmentationReport(User $user)
    {
        if ($user->can('print_augmentation_report')) {
            return true;
        }
    }

    public function printAllotmentReleasesReport(User $user)
    {
        if ($user->can('print_allotment_releases_report')) {
            return true;
        }
    }

    public function printAppropriationAdjustmentsReport(User $user)
    {
        if ($user->can('print_appropriation_adjustments_report')) {
            return true;
        }
    }

    public function printObligations(User $user)
    {
        if ($user->can('print_obligations')) {
            return true;
        }
    }

    public function printAllotmentReleaseOrders(User $user)
    {
        if ($user->can('print_allotment_release_orders')) {
            return true;
        }
    }

    public function exportSummaryTransactions(User $user)
    {
        if ($user->can('export_summary_transactions')) {
            return true;
        }
    }

    public function exportAccountingReport(User $user)
    {
        if ($user->can('export_accounting_report')) {
            return true;
        }
    }
}
