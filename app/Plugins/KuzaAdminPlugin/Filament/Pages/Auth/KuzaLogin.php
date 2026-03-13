<?php

namespace App\Plugins\KuzaAdminPlugin\Filament\Pages\Auth;

use Filament\Auth\Pages\Login as BaseLogin;
use Filament\Schemas\Components\Component;

class KuzaLogin extends BaseLogin
{
    protected static string $layout = 'filament-panels::components.layout.base';

    // This points to the new blade file we are about to create
    protected string $view = 'filament.pages.auth.kuza-login';

    public function getEmailFormComponent(): Component
    {
        return parent::getEmailFormComponent()
            ->label('Username')
            ->prefixIcon('heroicon-m-user');
    }

    public function getPasswordFormComponent(): Component
    {
        return parent::getPasswordFormComponent()
            ->prefixIcon('heroicon-m-key');
    }
}
