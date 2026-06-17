<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PembayaranResource\Pages;
use App\Models\Pembayaran;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Tables;
use Filament\Tables\Table;

class PembayaranResource extends Resource
{
    protected static ?string $model = Pembayaran::class;
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-banknotes';
    protected static ?string $navigationLabel = 'Data Pembayaran';
    protected static ?string $modelLabel = 'Pembayaran';
    protected static ?string $pluralModelLabel = 'Daftar Pembayaran';
    protected static ?int $navigationSort = 5;

    public static function canAccess(): bool
    {
        return auth()->user()?->hasAnyRole(['Admin Klinik', 'Petugas Keuangan']) ?? false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Detail Pembayaran')
                ->schema([

                    Forms\Components\Select::make('reservasi_id')
                        ->relationship('reservasi', 'id')
                        ->getOptionLabelFromRecordUsing(fn ($r) =>
                            '#' . $r->id . ' - ' .
                            ($r->pasien->nama_lengkap ?? '-') . ' / ' .
                            ($r->dokter->nama_dokter ?? '-') . ' (' .
                            ($r->tanggal_reservasi
                                ? date('d/m/Y', strtotime($r->tanggal_reservasi))
                                : '-') . ')'
                        )
                        ->searchable()
                        ->required(),

                    Forms\Components\TextInput::make('jumlah_tagihan')
                        ->numeric()
                        ->prefix('Rp')
                        ->required(),

                    Forms\Components\Select::make('metode_pembayaran')
                        ->options([
                            'Tunai'         => 'Tunai',
                            'Transfer Bank' => 'Transfer Bank',
                            'BPJS'          => 'BPJS',
                            'E-Wallet'      => 'E-Wallet',
                        ])
                        ->required(),

                    Forms\Components\Select::make('status_pembayaran')
                        ->options([
                            'Belum Lunas' => 'Belum Lunas',
                            'Lunas'       => 'Lunas',
                        ])
                        ->default('Belum Lunas')
                        ->required(),

                    Forms\Components\DateTimePicker::make('tanggal_bayar'),

                    Forms\Components\FileUpload::make('bukti_pembayaran')
                        ->image()
                        ->disk('public')
                        ->directory('bukti-pembayaran')
                        ->columnSpanFull(),

                    Forms\Components\Textarea::make('keterangan')
                        ->rows(3)
                        ->columnSpanFull(),

                ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->sortable(),

                Tables\Columns\TextColumn::make('reservasi.pasien.nama_lengkap')
                    ->label('Pasien')
                    ->searchable(),

                Tables\Columns\TextColumn::make('reservasi.dokter.nama_dokter')
                    ->label('Dokter'),

                Tables\Columns\TextColumn::make('reservasi.tanggal_reservasi')
                    ->label('Tgl. Reservasi')
                    ->date('d/m/Y'),

                Tables\Columns\TextColumn::make('jumlah_tagihan')
                    ->formatStateUsing(fn ($state) => 'Rp ' . number_format($state, 0, ',', '.'))
                    ->sortable(),

                Tables\Columns\TextColumn::make('metode_pembayaran')
                    ->badge()
                    ->color('info'),

                Tables\Columns\TextColumn::make('status_pembayaran')
                    ->badge()
                    ->color(fn ($state) => match ($state) {
                        'Lunas'       => 'success',
                        'Belum Lunas' => 'danger',
                        default       => 'gray',
                    }),

                Tables\Columns\TextColumn::make('tanggal_bayar')
                    ->dateTime('d/m/Y H:i')
                    ->placeholder('-'),
            ])
            ->actions([
                \Filament\Actions\ViewAction::make(),
                \Filament\Actions\EditAction::make(),
                \Filament\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                \Filament\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListPembayaran::route('/'),
            'create' => Pages\CreatePembayaran::route('/create'),
            'edit'   => Pages\EditPembayaran::route('/{record}/edit'),
        ];
    }
}