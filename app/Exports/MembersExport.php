<?php

namespace App\Exports;

use App\Models\Contribution;
use App\Models\GroupMember;
use App\Models\Loan;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Eloquent\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class MembersExport implements FromCollection, WithHeadings, WithMapping, WithStyles, ShouldQueue
{
    protected int $groupId;

    protected array $memberStats = [];

    public function __construct(int $groupId)
    {
        $this->groupId = $groupId;
    }

    public function collection(): Collection
    {
        $members = GroupMember::where('group_id', $this->groupId)
            ->where('status', 'active')
            ->with('user')
            ->get();

        foreach ($members as $gm) {
            $userId = $gm->user_id;
            $this->memberStats[$userId] = [
                'contributions' => Contribution::where('user_id', $userId)
                    ->where('group_id', $this->groupId)
                    ->where('status', 'confirmed')
                    ->sum('amount'),
                'loan_count' => Loan::where('user_id', $userId)
                    ->where('group_id', $this->groupId)
                    ->count(),
                'active_loan_balance' => Loan::where('user_id', $userId)
                    ->where('group_id', $this->groupId)
                    ->whereIn('status', ['active', 'approved'])
                    ->sum('total_payable'),
            ];
        }

        return $members;
    }

    public function headings(): array
    {
        return ['Name', 'Email', 'Phone', 'Total Contributions', 'Loans Count', 'Active Loan Balance'];
    }

    public function map($groupMember): array
    {
        $user = $groupMember->user;
        $stats = $this->memberStats[$user->id] ?? ['contributions' => 0, 'loan_count' => 0, 'active_loan_balance' => 0];

        return [
            $user->name ?? 'N/A',
            $user->email ?? 'N/A',
            $user->phone ?? 'N/A',
            $stats['contributions'],
            $stats['loan_count'],
            $stats['active_loan_balance'],
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font' => ['bold' => true],
                'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => 'F1F5F9']],
            ],
        ];
    }
}
