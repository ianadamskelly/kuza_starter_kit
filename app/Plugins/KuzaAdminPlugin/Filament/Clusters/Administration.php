<?php

namespace App\Plugins\KuzaAdminPlugin\Filament\Clusters;

use Filament\Clusters\Cluster;
use Filament\Pages\Enums\SubNavigationPosition;

class Administration extends Cluster
{
    // This icon will appear in the main left sidebar
    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-briefcase';
    
    // The label for the sidebar
    protected static ?string $navigationLabel = 'Admin';
    
    // Controls the order in the sidebar (lower numbers appear higher up)
    protected static ?int $navigationSort = 1;

    protected static ?SubNavigationPosition $subNavigationPosition = SubNavigationPosition::Top;
}
