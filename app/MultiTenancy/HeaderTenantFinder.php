<?php

namespace App\MultiTenancy;

use Spatie\Multitenancy\TenantFinder\TenantFinder;
use Illuminate\Http\Request;
use Spatie\Multitenancy\Contracts\IsTenant;


class HeaderTenantFinder extends TenantFinder
{
    public function findForRequest(Request $request): ?IsTenant
    {
        $hederValue = $request->header('X-Tenant-ID');

        if (! $hederValue) {
            return null;
        }

        $tenant = app(IsTenant::class)::where('uuid', $hederValue)->first();

        if (! $tenant) {
            return null;
        }

        return $tenant;

    }
}
