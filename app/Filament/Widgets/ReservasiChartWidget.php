<?php

namespace App\Filament\Widgets;

use App\Models\Reservasi;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Carbon;

class ReservasiChartWidget extends ChartWidget
{
    protected ?string $heading = 'Grafik Reservasi 14 Hari Terakhir'; 
    protected static ?int $sort = 2; 
    protected ?string $maxHeight = '280px';

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getData(): array
    {
        $days   = collect();
        $labels = [];
        $data   = [];

        for ($i = 13; $i >= 0; $i--) {
            $date     = Carbon::today()->subDays($i);
            $label    = $date->locale('id')->isoFormat('D MMM');
            $count    = Reservasi::whereDate('tanggal_reservasi', $date)->count();

            $labels[] = $label;
            $data[]   = $count;
        }

        return [
            'datasets' => [
                [
                    'label'           => 'Jumlah Reservasi',
                    'data'            => $data,
                    'backgroundColor' => 'rgba(59, 130, 246, 0.7)',
                    'borderColor'     => 'rgba(59, 130, 246, 1)',
                    'borderWidth'     => 1,
                    'borderRadius'    => 4,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => [
                    'display' => false,
                ],
            ],
            'scales' => [
                'y' => [
                    'beginAtZero' => true,
                    'ticks'       => ['stepSize' => 1],
                ],
            ],
        ];
    }
}
