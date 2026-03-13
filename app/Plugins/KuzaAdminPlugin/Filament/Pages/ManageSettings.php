<?php

namespace App\Plugins\KuzaAdminPlugin\Filament\Pages;

use App\Settings\GeneralSettings;
use BackedEnum;
use Filament\Forms;
use Filament\Pages\SettingsPage;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ManageSettings extends SettingsPage
{
    protected static \BackedEnum | string | null $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static ?int $navigationSort = 10;

    protected static string $settings = GeneralSettings::class;

    public function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Section::make('Site Configuration')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('site_name')
                            ->required(),
                        Forms\Components\TextInput::make('support_email')
                            ->email()
                            ->required(),
                        Forms\Components\TextInput::make('company_address')
                            ->required()
                            ->columnSpanFull(),
                        Forms\Components\Toggle::make('maintenance_mode')
                            ->label('Maintenance Mode')
                            ->helperText('When enabled, the site will be in maintenance mode.')
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
