<?php

namespace App\Exports;

use App\Models\LoanRepayment;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class RepaymentsExport implements FromQuery, WithHeadings, WithMapping, WithStyles
{
    protected int $groupId;
    protected ?int $userId;

    public function __construct(int $groupId, $mine = null)
    {
        $this->groupId = $groupId;
        $this->userId = $mine ? auth()->id() : null;
    }

    public function query()
    {
        $query = LoanRepayment::whereHas('loan', fn ($q) => $q->where('group_id', $this->groupId))
            ->with('loan.user');
        if ($this->userId) {
            $query->whereHas('loan', fn ($q) => $q->where('user_id', $this->userId));
        }
        return $query;
    }

    public function headings(): array
    {
        return ['Date', 'Loan ID', 'Member', 'Amount', 'Recorded By', 'Notes'];
    }

    public function map($repayment): array
    {
        return [
            $repayment->payment_date?->format('d/m/Y') ?? 'N/A',
            $repayment->loan_id,
            $repayment->loan?->user?->name ?? 'Unknown',
            $repayment->amount,
            $repayment->recordedBy?->name ?? 'N/A',
            $repayment->notes ?? '—',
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
