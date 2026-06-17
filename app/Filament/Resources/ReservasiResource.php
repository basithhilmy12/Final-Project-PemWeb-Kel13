<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ReservasiResource\Pages;
use App\Models\Reservasi;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Tables;
use Filament\Tables\Table;

class ReservasiResource extends Resource
{
    protected static ?string $model = Reservasi::class;
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-calendar-days';
    protected static ?string $navigationLabel = 'Data Reservasi';
    protected static ?string $modelLabel = 'Reservasi';
    protected static ?string $pluralModelLabel = 'Daftar Reservasi';
    protected static ?int $navigationSort = 4;

    public static function canAccess(): bool
    {
        return auth()->user()?->hasAnyRole(['Admin Klinik', 'Petugas Pendaftaran']) ?? false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Data Reservasi')
                ->schema([

                    Forms\Components\Select::make('pasien_id')
                        ->label('Pasien')
                        ->relationship('pasien', 'nama_lengkap')
                        ->searchable()
                        ->preload()
                        ->required(),

                    Forms\Components\Select::make('dokter_id')
                        ->label('Dokter')
                        ->relationship('dokter', 'nama_dokter')
                        ->getOptionLabelFromRecordUsing(fn ($record) => 
                            trim(($record->gelar ?? '') . ' ' . $record->nama_dokter . ' (' . $record->spesialisasi . ')')
                        )
                        ->searchable()
                        ->preload()
                        ->required()
                        ->live(),

                    Forms\Components\DatePicker::make('tanggal_reservasi')
                        ->label('Tanggal Reservasi')
                        ->required()
                        ->minDate(now())
                        ->live(),

                    Forms\Components\Select::make('jam_reservasi')
                        ->label('Jam Reservasi')
                        ->options(function ($get) {

                            $dokterId = $get('dokter_id');
                            $tanggal = $get('tanggal_reservasi');

                            if (!$dokterId || !$tanggal) {
                                return [];
                            }

                            $hari = \Carbon\Carbon::parse($tanggal)->translatedFormat('l');

                            $jadwal = \App\Models\JadwalDokter::where('dokter_id', $dokterId)
                                ->where('hari', $hari)
                                ->first();

                            if (!$jadwal) {
                                return [];
                            }

                            $jamMulai = \Carbon\Carbon::parse($jadwal->jam_mulai);
                            $jamSelesai = \Carbon\Carbon::parse($jadwal->jam_selesai);

                            $jamList = [];

                            while ($jamMulai < $jamSelesai) {
                                $jam = $jamMulai->format('H:i');
                                $jamList[$jam] = $jam;
                                $jamMulai->addMinutes(30);
                            }

                            // 🔥 FILTER JAM YANG SUDAH DIPAKAI
                            $jamTerpakai = \App\Models\Reservasi::where('dokter_id', $dokterId)
                                ->whereDate('tanggal_reservasi', $tanggal)
                                ->pluck('jam_reservasi')
                                ->toArray();

                            return collect($jamList)
                                ->reject(fn ($jam) => in_array($jam, $jamTerpakai))
                                ->toArray();
                        })
                        ->required()
                        ->searchable()
                        ->disabled(fn ($get) => !$get('dokter_id') || !$get('tanggal_reservasi')),

                    Forms\Components\Select::make('jenis_layanan')
                        ->label('Jenis Layanan')
                        ->options([
                            'BPJS' => 'BPJS',
                            'Non-BPJS' => 'Non-BPJS',
                        ])
                        ->required()
                        ->live(),

                    Forms\Components\TextInput::make('nomor_bpjs_rujukan')
                        ->label('Nomor BPJS / Rujukan')
                        ->visible(fn ($get) => $get('jenis_layanan') === 'BPJS')
                        ->required(fn ($get) => $get('jenis_layanan') === 'BPJS')
                        ->maxLength(30),

                    Forms\Components\Select::make('status')
                        ->label('Status')
                        ->options([
                            'Pending'      => 'Pending',
                            'Dikonfirmasi' => 'Dikonfirmasi',
                            'Selesai'      => 'Selesai',
                            'Batal'        => 'Batal',
                        ])
                        ->required()
                        ->default('Pending'),

                    Forms\Components\Textarea::make('keluhan')
                        ->label('Keluhan / Catatan Pasien')
                        ->rows(3)
                        ->columnSpanFull(),

                    Forms\Components\Textarea::make('catatan_petugas')
                        ->label('Catatan Petugas')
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
                    ->label('#')
                    ->sortable(),

                Tables\Columns\TextColumn::make('pasien.nama_lengkap')
                    ->label('Pasien')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('dokter.nama_dokter')
                    ->label('Dokter')
                    ->formatStateUsing(fn ($state, $record) =>
                        trim(($record->dokter->gelar ?? '') . ' ' . $record->dokter->nama_dokter)
                    )
                    ->searchable(),

                Tables\Columns\TextColumn::make('tanggal_reservasi')
                    ->label('Tanggal')
                    ->date('d/m/Y')
                    ->sortable(),

                Tables\Columns\TextColumn::make('jam_reservasi')
                    ->label('Jam')
                    ->time('H:i'),

                Tables\Columns\TextColumn::make('jenis_layanan')
                    ->badge()
                    ->color(fn ($state) => match ($state) {
                        'BPJS' => 'success',
                        'Non-BPJS' => 'warning',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn ($state) => match ($state) {
                        'Pending'      => 'warning',
                        'Dikonfirmasi' => 'info',
                        'Selesai'      => 'success',
                        'Batal'        => 'danger',
                        default        => 'gray',
                    }),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('tanggal_reservasi', 'desc')

            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'Pending'      => 'Pending',
                        'Dikonfirmasi' => 'Dikonfirmasi',
                        'Selesai'      => 'Selesai',
                        'Batal'        => 'Batal',
                    ]),

                Tables\Filters\SelectFilter::make('jenis_layanan')
                    ->options([
                        'BPJS' => 'BPJS',
                        'Non-BPJS' => 'Non-BPJS',
                    ]),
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
            'index'  => Pages\ListReservasi::route('/'),
            'create' => Pages\CreateReservasi::route('/create'),
            'edit'   => Pages\EditReservasi::route('/{record}/edit'),
        ];
    }
}