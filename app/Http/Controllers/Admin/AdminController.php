<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AssignPermissionsRequest;
use App\Http\Requests\Admin\AssignRolesRequest;
use Illuminate\Http\Request;
use Spatie\Permission\PermissionRegistrar;
use App\Models\User;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class AdminController extends Controller
{
    public function assignRoles(AssignRolesRequest $request)
    {
        $validated = $request->validated();

        $user = User::findOrFail($validated['user_id']);
        $organizationId = $validated['organization_id'];
        $roles = Role::whereIn('id', $validated['roles'])->get();

        app(PermissionRegistrar::class)->setPermissionsTeamId($organizationId);
        
        $user->syncRoles($roles, $organizationId); 

        return response()->json([
            'message' => 'Roles assigned successfully.',
            'user_id' => $user->id,
            'organization_id' => $organizationId,
            'roles' => $roles->pluck('name'),
        ], 200);
    }


    public function assignPermissions(AssignPermissionsRequest $request){
        $validated = $request->validated();

        $user = User::findOrFail($validated['user_id']);
        $organizationId = $validated['organization_id'];
        $permissions = Permission::whereIn('id', $validated['permissions'])->get();

        app(PermissionRegistrar::class)->setPermissionsTeamId($organizationId);


        $user->syncPermissions($permissions, $organizationId); 

        return response()->json([
            'message' => 'Permissions assigned successfully.',
            'user_id' => $user->id,
            'organization_id' => $organizationId,
            'permissions' => $permissions->pluck('name'),
        ], 200);
    }
}
