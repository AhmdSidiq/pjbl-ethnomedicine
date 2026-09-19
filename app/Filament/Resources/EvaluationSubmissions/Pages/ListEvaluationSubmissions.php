<?php

namespace App\Filament\Resources\EvaluationSubmissions\Pages;

use App\Filament\Resources\EvaluationSubmissions\EvaluationSubmissionResource;
use Filament\Resources\Pages\ListRecords;

class ListEvaluationSubmissions extends ListRecords
{
    protected static string $resource = EvaluationSubmissionResource::class;

    protected function getTableQuery(): \Illuminate\Database\Eloquent\Builder
    {
        $query = parent::getTableQuery();

        $type = request()->query('type');

        $allowedTypes = [
            'creative_thinking',
            'scientific_literacy',
        ];

        if ($type !== null && in_array($type, $allowedTypes, true)) {
            $query->where('evaluation_type', $type);
        }

        return $query;
    }

    protected function getHeaderActions(): array
    {
        return [];
    }
}