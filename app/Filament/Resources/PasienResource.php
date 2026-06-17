<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PasienResource\Pages;
use App\Models\Pasien;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;

class PasienResource extends Resource
{
    protected static ?string $model = Pasien::class;
    
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-users';
    
    protected static ?string $navigationLabel = 'Data Pasien';
    protected static ?string $modelLabel = 'Pasien';
    protected static ?string $pluralModelLabel = 'Daftar Pasien';
    protected static ?int $navigationSort = 3;

    public static function canAccess(): bool
    {
        return auth()->user()?->hasAnyRole(['Admin Klinik', 'Petugas Pendaftaran']) ?? false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            // Perbaikan: Menggunakan komponen Section dari namespace Schema yang diwajibkan vendor Anda
            \Filament\Schemas\Components\Section::make('Biodata Pasien')
                ->schema([

                    Forms\Components\Hidden::make('user_id')
                        ->default(auth()->id()),


                    Forms\Components\TextInput::make('nama_lengkap')
                        ->label('Nama Lengkap')
                        ->required()
                        ->maxLength(255),

                    Forms\Components\Select::make('jenis_kelamin')
                        ->label('Jenis Kelamin')
                        ->options(['Laki-laki' => 'Laki-laki', 'Perempuan' => 'Perempuan'])
                        ->required(),

                    Forms\Components\DatePicker::make('tanggal_lahir')
                        ->label('Tanggal Lahir')
                        ->required()
                        ->maxDate(now()),

                    Forms\Components\TextInput::make('nik')
                        ->label('NIK')
                        ->length(16)
                        ->unique(ignoreRecord: true)
                        ->regex('/^[0-9]+$/')
                        ->validationMessages([
                            'regex' => 'NIK harus berupa angka penuh 16 digit.',
                        ]),

                    Forms\Components\TextInput::make('nomor_bpjs')
                        ->label('Nomor BPJS')
                        ->maxLength(20),

                    Forms\Components\Select::make('golongan_darah')
                        ->label('Golongan Darah')
                        ->options(['A' => 'A', 'B' => 'B', 'AB' => 'AB', 'O' => 'O']),

                    Forms\Components\TextInput::make('telepon')
                        ->label('No. Telepon')
                        ->tel()
                        ->maxLength(15),

                    Forms\Components\Textarea::make('alamat')
                        ->label('Alamat')
                        ->rows(3)
                        ->columnSpanFull(),
                ])->columns(2),

    
            \Filament\Schemas\Components\Section::make('Foto Profil')
                ->schema([
                    Forms\Components\FileUpload::make('foto_profil')
                        ->label('Foto Profil')
                        ->image()
                        ->disk('public')
                        ->directory('foto-pasien')
                        ->visibility('public')
                        ->columnSpanFull(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('foto_profil')
                    ->disk('public')
                    ->visibility('public'),

                Tables\Columns\TextColumn::make('nama_lengkap')
                    ->label('Nama Lengkap')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('nik')
                    ->label('NIK')
                    ->searchable(),

                Tables\Columns\TextColumn::make('jenis_kelamin')
                    ->label('J/K')
                    ->badge()
                    ->color(fn (string $state): string => $state === 'Laki-laki' ? 'info' : 'pink'),

                Tables\Columns\TextColumn::make('tanggal_lahir')
                    ->label('Tgl. Lahir')
                    ->date('d/m/Y')
                    ->sortable(),

                Tables\Columns\TextColumn::make('nomor_bpjs')
                    ->label('No. BPJS')
                    ->searchable()
                    ->placeholder('—'),

                Tables\Columns\TextColumn::make('telepon')
                    ->label('Telepon')
                    ->searchable(),

                Tables\Columns\TextColumn::make('reservasi_count')
                    ->label('Reservasi')
                    ->counts('reservasi')
                    ->badge()
                    ->color('warning'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('jenis_kelamin')
                    ->label('Jenis Kelamin')
                    ->options(['Laki-laki' => 'Laki-laki', 'Perempuan' => 'Perempuan']),
            ])
            ->actions([
                // Perbaikan: Menggunakan global action tanpa prefiks Tables\ agar aksi View & CRUD lancar
                \Filament\Actions\ViewAction::make(),
                \Filament\Actions\EditAction::make(),
                \Filament\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                // Perbaikan: Menggunakan global bulk action namespace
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
            'index'  => Pages\ListPasien::route('/'),
            'create' => Pages\CreatePasien::route('/create'),
            'edit'   => Pages\EditPasien::route('/{record}/edit'),
        ];
    }
}