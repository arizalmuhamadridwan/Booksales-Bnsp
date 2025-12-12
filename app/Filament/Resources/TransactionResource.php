<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TransactionResource\Pages;
use App\Filament\Resources\TransactionResource\RelationManagers;
use App\Models\Transaction;
use Filament\Forms;
use Filament\Forms\Components\Select;
use Filament\Forms\Form;
use Filament\Notifications\Collection;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use App\Models\Purchase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\HtmlString;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class TransactionResource extends Resource
{
    protected static ?string $model = Transaction::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Select::make('buku_id')
                ->required()
                ->relationship('buku', 'nama_buku'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('buku.nama_buku')
                ->searchable(),
                TextColumn::make('buku.kode_buku')
                ->label('Kode')
                ->searchable(),
                TextColumn::make('buku.harga_buku')
                ->label('Harga')
                ->searchable(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\Action::make('beli')
                    ->label('Beli')
                    ->icon('heroicon-o-shopping-cart')
                    ->requiresConfirmation()
                    ->modalHeading('Konfirmasi Pembelian')
                    ->action(function ($record) {
                        $user = Auth::user();
                        Purchase::create([
                            'user_id' => $user->id,
                            'buku_id' => $record->buku->id,
                            'harga' => $record->buku->harga_buku,
                        ]);
                        
                        \Filament\Notifications\Notification::make()
                            ->title('Berhasil membeli buku!')
                            ->body("Buku {$record->buku->nama_buku} telah masuk ke daftar pembelian Anda.")
                            ->success()
                            ->send();
                    }),

                    Tables\Actions\Action::make('detail')
                        ->label('Detail')
                        ->icon('heroicon-o-eye')
                        ->modalHeading('Detail Buku')
                        ->modalSubmitAction(false)
                        ->modalWidth('lg')
                        ->modalContent(function ($record) {
                            return new HtmlString("
                                <div class='space-y-3 p-4'>
                                    <div><b>Nama Buku:</b> {$record->buku->nama_buku}</div>
                                    <div><b>Kode Buku:</b> {$record->buku->kode_buku}</div>
                                    <div><b>Harga Buku:</b> Rp" . number_format($record->buku->harga_buku, 0, ',', '.') . "</div>
                                    <div><b>Tanggal Transaksi:</b> {$record->created_at->format('d M Y H:i')}</div>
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
            'index' => Pages\ListTransactions::route('/'),
            'create' => Pages\CreateTransaction::route('/create'),
            'edit' => Pages\EditTransaction::route('/{record}/edit'),
        ];
    }

}
