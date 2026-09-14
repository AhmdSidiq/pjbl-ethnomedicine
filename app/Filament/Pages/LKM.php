<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;

class LKM extends Page
{
    protected string $view = 'filament.pages.l-k-m';

    protected static ?string $navigationLabel = 'LKM';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-document-text';

    protected static ?int $navigationSort = 2;

    protected static ?string $title = 'Lembar Kerja Mahasiswa';
}