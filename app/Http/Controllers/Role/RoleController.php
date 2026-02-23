<?php

namespace App\Http\Controllers\Role;

use App\Http\Controllers\Controller;
use App\Http\Requests\Role\StoreRoleRequest;
use App\Http\Requests\Role\UpdateRoleRequest;
use App\Http\Resources\Role\RoleResource;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\DB;

class RoleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $roles = Role::all();

        return RoleResource::collection($roles->load('permissions'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRoleRequest $request)
    {
        $role = Role::create([
        'name' => $request->name,
        'guard_name' => $request->guard_name ?? config('auth.defaults.guard'),
    ]);

        $permissions = $request->validated('permissions');

        if (!empty($permissions)){
            $role->syncPermissions($permissions);
        }

        return new RoleResource($role->load('permissions'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Role $role)
    {
        return new RoleResource($role->load('permissions'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRoleRequest $request, Role $role)
    {
        $role ->update($request->validated());

        $permissions = $request->validated('permissions');

        if (!empty($permissions)){
            $role->syncPermissions($permissions);
        }

        return new RoleResource($role);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Role $role)
    {
        DB::transaction(function () use ($role) {
            $role->permissions()->detach();
            $role->delete();
        });

        return response(status:204);
    }
}
