<?php

namespace App\Filament\Purchasing\Resources;

use App\Filament\Purchasing\Resources\MitraProductResource\Pages;
use App\Models\MitraProduct;
use Filament\Forms\Form;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Infolist;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class MitraProductResource extends Resource
{
    protected static ?string $model = MitraProduct::class;

    protected static ?string $navigationIcon = 'heroicon-o-shopping-bag';

    protected static ?string $navigationGroup = 'Master Mitra';

    protected static ?string $navigationLabel = 'Produk Mitra';

    protected static ?string $modelLabel = 'Produk Mitra';

    protected static ?string $pluralModelLabel = 'Produk Mitra';

    public static function form(Form $form): Form
    {
        return $form->schema([]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn ($query) => $query->with('mitra'))
            ->columns([
                Tables\Columns\TextColumn::make('mitra.name')
                    ->label('Mitra')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('sku')
                    ->label('SKU')
                    ->searchable()
                    ->weight('semibold'),
                Tables\Columns\TextColumn::make('name')
                    ->label('Nama Produk')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('harga_modal')
                    ->label('Harga Modal')
                    ->money('IDR')
                    ->sortable(),
                Tables\Columns\TextColumn::make('harga_jual')
                    ->label('Harga Jual')
                    ->money('IDR')
                    ->sortable(),
                Tables\Columns\IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('mitra_id')
                    ->label('Mitra')
                    ->relationship('mitra', 'name'),
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Status Aktif'),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
            ]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Section::make('Detail Produk Mitra')
                    ->columns(3)
                    ->schema([
                        TextEntry::make('mitra.name')->label('Mitra'),
                        TextEntry::make('sku')->label('SKU'),
                        TextEntry::make('name')->label('Nama Produk'),
                        TextEntry::make('harga_modal')->label('Harga Modal')->money('IDR'),
                        TextEntry::make('harga_jual')->label('Harga Jual Viera')->money('IDR'),
                        TextEntry::make('unit')->label('Satuan'),
                    ]),
                Section::make('Riwayat Perubahan Harga Modal')
                    ->schema([
                        RepeatableEntry::make('hargaModalHistories')
                            ->label('')
                            ->columns(5)
                            ->schema([
                                TextEntry::make('changed_at')->label('Tanggal')->dateTime('d M Y H:i'),
                                TextEntry::make('harga_modal_lama')->label('Harga Lama')->money('IDR'),
                                TextEntry::make('harga_modal_baru')->label('Harga Baru')->money('IDR'),
                                TextEntry::make('changedBy.name')->label('Disetujui Oleh')->placeholder('-'),
                                TextEntry::make('catatan')->label('Catatan')->placeholder('-'),
                            ]),
                    ]),
            ]);
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListMitraProducts::route('/'),
            'view' => Pages\ViewMitraProduct::route('/{record}'),
        ];
    }
}
