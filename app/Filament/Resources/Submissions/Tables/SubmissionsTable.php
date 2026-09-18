<?php

namespace App\Filament\Resources\Submissions\Tables;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class SubmissionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([

                TextColumn::make('user.name')
                    ->label('Mahasiswa')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('user.email')
                    ->label('Email')
                    ->searchable(),

                TextColumn::make('lkm_part')
                    ->label('LKM')
                    ->formatStateUsing(
                        fn ($state) => 'LKM ' . str_pad($state, 2, '0', STR_PAD_LEFT)
                    )
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label('Dikumpulkan')
                    ->dateTime('d M Y, H:i')
                    ->sortable(),

                TextColumn::make('file_url')
                    ->label('Jawaban')
                    ->formatStateUsing(fn () => 'Lihat Jawaban')
                    ->url(fn ($record) => $record->file_url)
                    ->openUrlInNewTab()
                    ->color('primary'),

            ])

            ->filters([
                SelectFilter::make('lkm_part')
                    ->label('LKM')
                    ->options([
                        1 => 'LKM 01',
                        2 => 'LKM 02',
                        3 => 'LKM 03',
                        4 => 'LKM 04',
                        5 => 'LKM 05',
                        6 => 'LKM 06',
                        7 => 'LKM 07',
                    ]),
            ])

            ->recordActions([]);
    }
}