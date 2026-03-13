<?php

namespace App\Plugins\KuzaAdminPlugin\Filament\Resources\UserResource\Pages;

use App\Plugins\KuzaAdminPlugin\Filament\Resources\UserResource;
use Filament\Resources\Pages\CreateRecord;

class CreateUser extends CreateRecord
{
    protected static string $resource = UserResource::class;
}
