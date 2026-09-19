<?php

namespace App\Filament\Resources\EvaluationSubmissions\Tables;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class EvaluationSubmissionsTable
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

                TextColumn::make('evaluation_type')
                    ->label('Evaluasi')
                    ->formatStateUsing(
                        fn ($state) => match ($state) {
                            'creative_thinking' =>
                                'Keterampilan Berpikir Kreatif',

                            'scientific_literacy' =>
                                'Kemampuan Literasi Sains',

                            default => $state,
                        }
                    )
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label('Dikumpulkan')
                    ->dateTime('d M Y, H:i')
                    ->sortable(),

                TextColumn::make('file_url')
                    ->label('Jawaban')
                    ->formatStateUsing(
                        fn () => 'Lihat Jawaban'
                    )
                    ->url(
                        fn ($record) => $record->file_url
                    )
                    ->openUrlInNewTab()
                    ->color('primary'),

            ])

            ->filters([])

            ->recordActions([]);
    }
}