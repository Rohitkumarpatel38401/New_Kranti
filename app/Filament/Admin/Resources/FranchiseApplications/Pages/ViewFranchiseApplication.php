<?php

namespace App\Filament\Admin\Resources\FranchiseApplications\Pages;

use App\Filament\Admin\Resources\FranchiseApplications\FranchiseApplicationResource;
use Filament\Resources\Pages\ViewRecord;
use Filament\Support\Enums\Width;

class ViewFranchiseApplication extends ViewRecord
{
    protected static string $resource = FranchiseApplicationResource::class;

    public function getMaxContentWidth(): Width
    {
        return Width::Full;
    }
}
