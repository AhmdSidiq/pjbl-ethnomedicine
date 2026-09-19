<?php

namespace App\Filament\Resources\EvaluationSubmissions\Pages;

use App\Filament\Resources\EvaluationSubmissions\EvaluationSubmissionResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditEvaluationSubmission extends EditRecord
{
    protected static string $resource = EvaluationSubmissionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
