<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DokterResource\Pages;
use App\Models\Dokter;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Tables;
use Filament\Tables\Table;

class DokterResource extends Resource
{
    protected static ?string $model = Dokter::class;
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-user-group';
    protected static ?string $navigationLabel = 'Data Dokter';
    protected static ?string $modelLabel = 'Dokter';
    protected static ?string $pluralModelLabel = 'Daftar Dokter';
    protected static ?int $navigationSort = 2;

    public static function canAccess(): bool
    {
        return auth()->user()?->hasAnyRole(['Admin Klinik', 'Petugas Pendaftaran']) ?? false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Informasi Dokter')
                ->schema([
                    Forms\Components\TextInput::make('nama_dokter')
                        ->required()
                        ->maxLength(255),

                    Forms\Components\TextInput::make('gelar')
                        ->maxLength(100),

                    Forms\Components\TextInput::make('spesialisasi')
                        ->required()
                        ->maxLength(255),

                    Forms\Components\TextInput::make('telepon')
                        ->tel()
                        ->maxLength(15),

                    Forms\Components\Toggle::make('aktif')
                        ->default(true),
                ])
                ->columns(2),

            Section::make('Foto & Bio')
                ->schema([
                    Forms\Components\FileUpload::make('foto_dokter')
                        ->image()
                        ->disk('public')
                        ->directory('foto-dokter')
                        ->visibility('public')
                        ->columnSpanFull(),

                    Forms\Components\Textarea::make('bio')
                        ->rows(4)
                        ->columnSpanFull(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('foto_dokter')
                    ->disk('public')
                    ->visibility('public')
                    ->circular(),

                Tables\Columns\TextColumn::make('nama_dokter')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('gelar'),

                Tables\Columns\TextColumn::make('spesialisasi')
                    ->badge()
                    ->color('info'),

                Tables\Columns\TextColumn::make('telepon'),

                Tables\Columns\IconColumn::make('aktif')
                    ->boolean(),

                Tables\Columns\TextColumn::make('reservasi_count')
                    ->counts('reservasi')
                    ->badge()
                    ->color('success'),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime('d/m/Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('aktif'),

                Tables\Filters\SelectFilter::make('spesialisasi')
                    ->options(fn () => Dokter::pluck('spesialisasi', 'spesialisasi')->unique()->toArray()),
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
            'index'  => Pages\ListDokter::route('/'),
            'create' => Pages\CreateDokter::route('/create'),
            'edit'   => Pages\EditDokter::route('/{record}/edit'),
        ];
    }
}