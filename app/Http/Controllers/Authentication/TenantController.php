<?php

namespace App\Http\Controllers\Authentication;

use App\Http\Requests\ListTenantRequest;
use App\Http\Resources\TenantResource;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class TenantController extends Controller
{
    public function listTenants(Request $request)
    {
        $user = $request->user();

        return response()->json(TenantResource::collection($user->tenants));
    }
}
