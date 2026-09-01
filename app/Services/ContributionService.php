<?php

namespace App\Services;

use App\Events\ContributionCreated;
use App\Models\Contribution;
use App\Repositories\ContributionRepository;
use Illuminate\Support\Facades\DB;

class ContributionService
{
    public function __construct(
        protected ContributionRepository $contributionRepository,
        protected ?NotificationService $notificationService = null,
    ) {}

    public function recordContribution(int $groupId, int $userId, float $amount, string $type, ?string $notes = null, ?string $transactionDate = null): Contribution
    {
        $contribution = DB::transaction(function () use ($groupId, $userId, $amount, $type, $notes, $transactionDate) {
            return $this->contributionRepository->create([
                'group_id' => $groupId,
                'user_id' => $userId,
                'amount' => $amount,
                'type' => $type,
                'status' => 'confirmed',
                'transaction_date' => $transactionDate ?? now(),
                'notes' => $notes,
            ]);
        });

        if ($this->notificationService) {
            $this->notificationService->notifyUser(
                $userId,
                __('messages.contribution_recorded'),
                __('messages.notification_contribution', ['amount' => number_format($amount), 'type' => __("messages.{$type}")]),
                'success',
                'Contribution',
                $contribution->id,
            );

            if ($type === 'weekly') {
                $contributor = \App\Models\User::find($userId);
                $this->notificationService->notifyGroup(
                    $groupId,
                    __('messages.notif_contribution_weekly_group'),
                    __('messages.notif_contribution_weekly_group_msg', ['name' => $contributor->name ?? __('messages.unknown'), 'amount' => number_format($amount)]),
                    'success',
                    'Contribution',
                    $contribution->id,
                    'contribution',
                    $userId
                );
            }
        }

        event(new ContributionCreated($contribution));

        return $contribution;
    }

    public function getGroupContributions(int $groupId)
    {
        return $this->contributionRepository->getByGroup($groupId);
    }

    public function getUserContributions(int $userId)
    {
        return $this->contributionRepository->getByUser($userId);
    }
}
