<?php

namespace App\Filament\Purchasing\Resources;

use App\Enums\PbnStatus;
use App\Filament\Purchasing\Resources\PermintaanBarangNasionalResource\Pages;
use App\Models\PermintaanBarangNasional;
use Filament\Forms\Form;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Infolist;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PermintaanBarangNasionalResource extends Resource
{
    protected static ?string $model = PermintaanBarangNasional::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';

    protected static ?string $navigationGroup = 'Operasional PBN';

    protected static ?string $navigationLabel = 'Daftar PBN';

    protected static ?string $modelLabel = 'Permintaan Barang Nasional';

    protected static ?string $pluralModelLabel = 'Permintaan Barang Nasional';

    public static function form(Form $form): Form
    {
        return $form->schema([]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn($query) => $query->with(['outlet', 'requester', 'approver'])->withCount('items'))
            ->defaultSort('tanggal_permintaan', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('nomor_pbn')
                    ->label('Nomor PBN')
                    ->searchable()
                    ->sortable()
                    ->weight('semibold'),
                Tables\Columns\TextColumn::make('tanggal_permintaan')
                    ->label('Tanggal')
                    ->date('d M Y')
                    ->sortable(),
                Tables\Columns\TextColumn::make('outlet.name')
                    ->label('Outlet')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('items_count')
                    ->label('Jml Item')
                    ->alignCenter(),
                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge(),
                Tables\Columns\TextColumn::make('approver.name')
                    ->label('Disetujui Oleh')
                    ->placeholder('-'),
                Tables\Columns\TextColumn::make('approved_at')
                    ->label('Tgl Disetujui')
                    ->dateTime('d M Y H:i')
                    ->placeholder('-'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options(PbnStatus::class),
                Tables\Filters\SelectFilter::make('outlet_id')
                    ->label('Outlet')
                    ->relationship('outlet', 'name')
                    ->visible(fn() => auth()->user()?->isManagerial() ?? false),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
            ]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Section::make('Informasi PBN')
                    ->columns(3)
                    ->schema([
                        TextEntry::make('nomor_pbn')->label('Nomor PBN'),
                        TextEntry::make('outlet.name')->label('Outlet'),
                        TextEntry::make('status')->label('Status')->badge(),
                        TextEntry::make('tanggal_permintaan')->label('Tanggal Permintaan')->date('d M Y'),
                        TextEntry::make('requester.name')->label('Diajukan Oleh'),
                        TextEntry::make('approver.name')->label('Disetujui Oleh')->placeholder('-'),
                        TextEntry::make('catatan')->label('Catatan')->columnSpanFull()->placeholder('-'),
                    ]),
                Section::make('Detail Item Permintaan')
                    ->schema([
                        RepeatableEntry::make('items')
                            ->label('')
                            ->columns(5)
                            ->schema([
                                TextEntry::make('product.name')->label('Produk'),
                                TextEntry::make('qty_requested')->label('Qty Diminta'),
                                TextEntry::make('qty_approved')->label('Qty Disetujui')->placeholder('-'),
                                TextEntry::make('harga_satuan')->label('Harga Satuan')->money('IDR'),
                                TextEntry::make('subtotal')->label('Subtotal')->money('IDR'),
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
            'index' => Pages\ListPermintaanBarangNasionals::route('/'),
            'laporan-pbn' => Pages\LaporanPbnPage::route('/laporan-pbn'),
            'view' => Pages\ViewPermintaanBarangNasional::route('/{record}'),

        ];
    }
}
