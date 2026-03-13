<?php

namespace App\Settings;

use Spatie\LaravelSettings\Settings;

class GeneralSettings extends Settings
{
    public string $site_name;

    public string $support_email;

    public string $company_address;

    public bool $maintenance_mode;

    public static function group(): string
    {
        return 'general';
    }
}
