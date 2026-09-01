<?php

namespace App\Exports;

use App\Models\Contribution;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ContributionsExport implements FromQuery, WithHeadings, WithMapping, WithStyles
{
    protected int $groupId;
    protected ?int $userId;

    public function __construct(int $groupId, $user = null, $mine = null)
    {
        $this->groupId = $groupId;
        $this->userId = $user && (! $user->hasRole('treasurer') || $mine) ? $user->id : null;
    }

    public function query()
    {
        $query = Contribution::where('group_id', $this->groupId)->with('user');
        if ($this->userId) {
            $query->where('user_id', $this->userId);
        }
        return $query;
    }

    public function headings(): array
    {
        return ['Date', 'Member', 'Type', 'Amount', 'Status', 'Reference'];
    }

    public function map($contribution): array
    {
        return [
            $contribution->transaction_date?->format('d/m/Y') ?? $contribution->created_at->format('d/m/Y'),
            $contribution->user?->name ?? 'N/A',
            ucfirst(str_replace('_', ' ', $contribution->type)),
            $contribution->amount,
            ucfirst($contribution->status),
            $contribution->notes ?? '—',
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
