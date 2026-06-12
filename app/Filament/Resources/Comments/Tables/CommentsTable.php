<?php

namespace App\Filament\Resources\Comments\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;
use Filament\Actions\BulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\Filter;
use Filament\Actions\DeleteAction;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class CommentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('post.title')->limit(30),
                TextColumn::make('name')->searchable()->sortable(),
                TextColumn::make('body')->searchable()->sortable(),
                ToggleColumn::make('is_visible')
                    ->label('Approuvé')->sortable(),
                TextColumn::make('created_at')->dateTime()->searchable()
                    ->sortable(),
            ])
            ->filters([
                Filter::make('is_visible')
                    ->label('Afficher Uniquement Non Approuvés')
                    ->query(fn(Builder $query): Builder => $query->where('is_visible', false))
            ])
            ->recordActions([
                // EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    // Custom Bulk Approval Action
                    BulkAction::make('approve')
                        ->label('Approuver la sélection')
                        ->icon('heroicon-o-check-circle')
                        ->color('success')
                        ->requiresConfirmation()
                        ->action(fn(Collection $records) => $records->each->update(['is_visible' => true])),

                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
