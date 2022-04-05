<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AllotmentReleaseOrderItemRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'present_release' => ['bail', 'required', 'numeric', function ($attribute, $value, $fail) {
                $deduction = object_get($this->allotmentReleaseOrderItem, 'prior_release', 0)
                    + object_get($this->allotmentReleaseOrderItem, 'reserved', 0) + $value;
                $balanceAppropriation = $this->allotmentReleaseOrderItem->total_appropriation - $deduction;
                if ($balanceAppropriation < 0) {
                    $fail('The present release exceeded the balance appropriation amount.');
                }
            }]
        ];
    }
}
