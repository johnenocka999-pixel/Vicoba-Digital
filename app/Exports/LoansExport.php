<?php

namespace App\Exports;

use App\Models\Loan;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class LoansExport implements FromQuery, WithHeadings, WithMapping, WithStyles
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
        $query = Loan::where('group_id', $this->groupId)->with('user');
        if ($this->userId) {
            $query->where('user_id', $this->userId);
        }
        return $query;
    }

    public function headings(): array
    {
        return ['Date', 'Member', 'Amount', 'Total Payable', 'Interest Rate', 'Purpose', 'Duration (Weeks)', 'Status'];
    }

    public function map($loan): array
    {
        return [
            $loan->created_at->format('d/m/Y'),
            $loan->user?->name ?? 'N/A',
            $loan->amount,
            $loan->total_payable,
            $loan->interest_rate . '%',
            $loan->purpose,
            $loan->duration_weeks,
            ucfirst($loan->status),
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
