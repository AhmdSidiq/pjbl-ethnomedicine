<?php

namespace App\Filament\Resources\EvaluationSubmissions;

use App\Filament\Resources\EvaluationSubmissions\Pages\ListEvaluationSubmissions;
use App\Filament\Resources\EvaluationSubmissions\Tables\EvaluationSubmissionsTable;
use App\Models\EvaluationSubmission;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class EvaluationSubmissionResource extends Resource
{
    protected static ?string $model = EvaluationSubmission::class;

    protected static bool $shouldRegisterNavigation = false;

    protected static string|BackedEnum|null $navigationIcon =
        Heroicon::OutlinedDocumentText;

    protected static ?string $navigationLabel = 'Jawaban Evaluasi';

    protected static ?string $modelLabel = 'Jawaban Evaluasi';

    protected static ?string $pluralModelLabel = 'Jawaban Evaluasi';

    public static function form(Schema $schema): Schema
    {
        return $schema;
    }

    public static function table(Table $table): Table
    {
        return EvaluationSubmissionsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListEvaluationSubmissions::route('/'),
        ];
    }
}