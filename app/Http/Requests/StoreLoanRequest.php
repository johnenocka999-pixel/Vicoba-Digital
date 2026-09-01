<?php

namespace App\Http\Requests;

use App\Models\GroupMember;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;

class StoreLoanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'group_id'        => 'required|exists:groups,id',
            'amount'          => 'required|numeric|min:1000',
            'purpose'         => 'required|string|max:500',
            'duration_weeks'  => 'nullable|integer|min:1|max:52',
            'guarantor_ids'   => 'required|array|min:1',
            'guarantor_ids.*' => 'exists:users,id',
        ];
    }

    public function messages(): array
    {
        return [
            'guarantor_ids.required' => __('messages.guarantors_required'),
            'guarantor_ids.min' => __('messages.guarantors_required'),
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $amount = $this->input('amount');
            $groupId = $this->input('group_id');
            $user = $this->user();

            if ($amount && $groupId && $user) {
                $maxLoan = $user->getMaxLoanAmount($groupId);
                if ($amount > $maxLoan) {
                    $validator->errors()->add('amount', __('messages.loan_exceeds_limit', ['max' => number_format($maxLoan)]));
                }
            }

            if ($groupId && $user) {
                $membership = GroupMember::where('group_id', $groupId)
                    ->where('user_id', $user->id)
                    ->where('status', 'active')
                    ->first();

                if ($membership && $membership->activated_at) {
                    $activatedAt = Carbon::parse($membership->activated_at);
                    $eligibleAt = $activatedAt->copy()->addWeeks(4);
                    if (now()->lessThan($eligibleAt)) {
                        $weeksRemaining = (int) now()->diffInWeeks($eligibleAt, false);
                        if ($weeksRemaining <= 0) {
                            $weeksRemaining = 1;
                        }
                        $validator->errors()->add('amount', __('messages.loan_not_eligible_yet', ['weeks' => $weeksRemaining]));
                    }
                } else {
                    $validator->errors()->add('amount', __('messages.loan_membership_not_active'));
                }
            }

            $guarantorIds = $this->input('guarantor_ids', []);
            if (in_array($user->id, $guarantorIds)) {
                $validator->errors()->add('guarantor_ids', __('messages.guarantor_self_not_allowed'));
            }

            if ($groupId && !empty($guarantorIds)) {
                $activeMembers = GroupMember::where('group_id', $groupId)
                    ->where('status', 'active')
                    ->whereIn('user_id', $guarantorIds)
                    ->pluck('user_id')->toArray();
                foreach ($guarantorIds as $gid) {
                    if (!in_array($gid, $activeMembers)) {
                        $validator->errors()->add('guarantor_ids', __('messages.guarantor_not_active', ['id' => $gid]));
                    }
                }
            }
        });
    }
}
