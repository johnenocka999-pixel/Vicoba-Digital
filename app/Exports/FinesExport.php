<?php

namespace App\Exports;

use App\Models\Fine;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class FinesExport implements FromQuery, WithHeadings, WithMapping, WithStyles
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
        $query = Fine::where('group_id', $this->groupId)->with('user');
        if ($this->userId) {
            $query->where('user_id', $this->userId);
        }
        return $query;
    }

    public function headings(): array
    {
        return ['Date', 'Member', 'Type', 'Amount', 'Reason', 'Status', 'Paid At'];
    }

    public function map($fine): array
    {
        return [
            $fine->created_at->format('d/m/Y'),
            $fine->user?->name ?? 'N/A',
            ucfirst(str_replace('_', ' ', $fine->type)),
            $fine->amount,
            $fine->reason ?? '—',
            ucfirst($fine->status),
            $fine->paid_at?->format('d/m/Y') ?? '—',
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
