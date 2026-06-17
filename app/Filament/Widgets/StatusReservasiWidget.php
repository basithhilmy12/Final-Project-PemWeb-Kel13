<?php

namespace App\Filament\Widgets;

use App\Models\Reservasi;
use Filament\Widgets\ChartWidget;

class StatusReservasiWidget extends ChartWidget
{
    protected ?string $heading = 'Status Reservasi Bulan Ini'; 
    protected static ?int $sort = 3;
    protected ?string $maxHeight = '280px';

    protected function getType(): string
    {
        return 'doughnut';
    }

    protected function getData(): array
    {
        $statuses = ['Pending', 'Dikonfirmasi', 'Selesai', 'Batal'];
        $colors   = [
            'Pending'      => 'rgba(234, 179, 8, 0.85)',
            'Dikonfirmasi' => 'rgba(59, 130, 246, 0.85)',
            'Selesai'      => 'rgba(34, 197, 94, 0.85)',
            'Batal'        => 'rgba(239, 68, 68, 0.85)',
        ];

        $data = collect($statuses)->map(fn ($s) =>
            Reservasi::where('status', $s)
                ->whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->count()
        )->toArray();

        return [
            'datasets' => [
                [
                    'label'           => 'Reservasi',
                    'data'            => $data,
                    'backgroundColor' => array_values($colors),
                    'hoverOffset'     => 6,
                ],
            ],
            'labels' => $statuses,
        ];
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => [
                    'position' => 'bottom',
                ],
            ],
            'cutout' => '65%',
        ];
    }
}
