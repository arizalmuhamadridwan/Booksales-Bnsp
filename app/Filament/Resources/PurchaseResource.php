<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PurchaseResource\Pages;
use App\Models\Purchase;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Support\HtmlString;

class PurchaseResource extends Resource
{
    protected static ?string $model = Purchase::class;

    protected static ?string $navigationIcon = 'heroicon-o-receipt-percent';
    protected static ?string $navigationLabel = 'Pembelian Buku';
    protected static ?string $navigationGroup = 'Transaksi';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('user_id')
                    ->label('Nama User')
                    ->relationship('user', 'name')
                    ->required(),

                Forms\Components\Select::make('buku_id')
                    ->label('Nama Buku')
                    ->relationship('buku', 'nama_buku')
                    ->required(),

                Forms\Components\TextInput::make('harga')
                    ->numeric()
                    ->label('Harga Buku')
                    ->required(),

                Forms\Components\DateTimePicker::make('tanggal_beli')
                    ->label('Tanggal Pembelian')
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.name')
                    ->label('Nama User')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('buku.nama_buku')
                    ->label('Nama Buku')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('harga')
                    ->label('Harga')
                    ->money('IDR', true),

                TextColumn::make('tanggal_beli')
                    ->label('Tanggal Beli')
                    ->dateTime('d M Y, H:i')
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
                Tables\Actions\Action::make('bayar')
                    ->label('Bayar')
                    ->icon('heroicon-o-banknotes')
                    ->color('success')
                    ->modalHeading('Pembayaran Buku')
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel('Bayar')
                    ->modalWidth('lg')
                    ->modalContent(function ($record) {
                        return new HtmlString("
                            <div class='space-y-3 p-4'>
                                <div><b>Nama Buku:</b> {$record->buku->nama_buku}</div>
                                <div><b>Kode Buku:</b> {$record->buku->kode_buku}</div>
                                <div><b>Harga Buku:</b> Rp" . number_format($record->buku->harga_buku, 0, ',', '.') . "</div>
                                <div><b>Tanggal Transaksi:</b> {$record->created_at->format('d M Y H:i')}</div>
                                <div class='pt-4 border-t'>
                                    <b>Status Pembayaran:</b>
                                    <span class='text-yellow-600 font-semibold'>Menunggu Pembayaran</span>
                                </div>
                            </div>
                        ");
                    }),

            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPurchases::route('/'),
            'edit' => Pages\EditPurchases::route('/{record}/edit'),
        ];
    }
}
