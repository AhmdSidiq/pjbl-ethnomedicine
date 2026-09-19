<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;

class Jawaban extends Page
{
    protected string $view = 'filament.pages.jawaban';

    protected static ?string $navigationLabel = 'Evaluasi Soal';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-clipboard-document-list';

    protected static ?int $navigationSort = 3;

    protected static ?string $title = 'Evaluasi Soal';
}