<?php

namespace App\Filament\Resources\Submissions\Pages;

use App\Filament\Resources\Submissions\SubmissionResource;
use Filament\Resources\Pages\ListRecords;

class ListSubmissions extends ListRecords
{
    protected static string $resource = SubmissionResource::class;

    protected function getTableQuery(): \Illuminate\Database\Eloquent\Builder
    {
        $query = parent::getTableQuery();

        $lkm = request()->query('lkm');

        if ($lkm !== null && in_array((int) $lkm, range(1, 7), true)) {
            $query->where('lkm_part', (int) $lkm);
        }

        return $query;
    }

    protected function getHeaderActions(): array
    {
        return [];
    }
}