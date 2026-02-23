<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Resources\User\UserResource;
use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Permission\PermissionRegistrar;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::all();

        return UserResource::collection($users->load('roles'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        //  return ['user' => $user->load('roles.permissions')];
         return new UserResource($user->load(['roles', 'organizations']));

    }


    public function getAllRoles(User $user)
    {
        $roles = DB::table('model_has_roles')
            ->join('roles','roles.id','=','model_has_roles.role_id')
            ->join('organizations','organizations.id','=','model_has_roles.organization_id')
            ->where('model_id',$user->id)
            ->where('model_type',User::class)
            ->select(
                'organizations.id as organization_id',
                'organizations.name as organization_name',
                'roles.name as role'
            )
            ->get()
            ->groupBy('organization_id');

        return $roles;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        $user->delete();

        return response(status:204);
    }
}
