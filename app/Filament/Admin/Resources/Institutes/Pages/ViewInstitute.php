<?php

namespace App\Filament\Admin\Resources\Institutes\Pages;

use App\Filament\Admin\Resources\Institutes\InstituteResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;
use Filament\Support\Enums\Width;

class ViewInstitute extends ViewRecord
{
    protected static string $resource = InstituteResource::class;

    public function getMaxContentWidth(): Width
    {
        return Width::Full;
    }

    protected function getHeaderActions(): array
    {
        return [EditAction::make()];
    }
}
