<?php

namespace App\Filament\Widgets;

use App\Models\Dokter;
use App\Models\Pasien;
use App\Models\Pembayaran;
use App\Models\Reservasi;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverviewWidget extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $totalPasien     = Pasien::count();
        $totalDokterAktif = Dokter::where('aktif', true)->count();

        $reservasiHariIni = Reservasi::whereDate('tanggal_reservasi', today())->count();
        $reservasiPending = Reservasi::where('status', 'Pending')->count();

        $pendapatanBulanIni = Pembayaran::where('status_pembayaran', 'Lunas')
            ->whereMonth('tanggal_bayar', now()->month)
            ->whereYear('tanggal_bayar', now()->year)
            ->sum('jumlah_tagihan');

        $reservasiMinggulalu = Reservasi::whereBetween('tanggal_reservasi', [
            now()->subDays(14)->startOfDay(),
            now()->subDays(8)->endOfDay(),
        ])->count();

        $reservasiMingguIni = Reservasi::whereBetween('tanggal_reservasi', [
            now()->subDays(7)->startOfDay(),
            now()->endOfDay(),
        ])->count();

        $trendReservasi = $reservasiMinggulalu > 0
            ? round((($reservasiMingguIni - $reservasiMinggulalu) / $reservasiMinggulalu) * 100, 1)
            : 0;

        return [
            Stat::make('Total Pasien Terdaftar', number_format($totalPasien))
                ->description('Semua pasien dalam sistem')
                ->descriptionIcon('heroicon-m-users')
                ->color('info')
                ->chart(
                    Pasien::selectRaw('DATE(created_at) as date, COUNT(*) as total')
                        ->where('created_at', '>=', now()->subDays(7))
                        ->groupBy('date')
                        ->orderBy('date')
                        ->pluck('total')
                        ->toArray()
                ),

            Stat::make('Dokter Aktif', $totalDokterAktif)
                ->description('Siap melayani pasien')
                ->descriptionIcon('heroicon-m-user-group')
                ->color('success'),

            Stat::make('Reservasi Hari Ini', $reservasiHariIni)
                ->description($reservasiPending . ' masih Pending')
                ->descriptionIcon('heroicon-m-calendar-days')
                ->color($reservasiPending > 0 ? 'warning' : 'success'),

            Stat::make('Pendapatan Bulan Ini', 'Rp ' . number_format($pendapatanBulanIni, 0, ',', '.'))
                ->description('Pembayaran lunas ' . now()->translatedFormat('F Y'))
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('success'),
        ];
    }
}
