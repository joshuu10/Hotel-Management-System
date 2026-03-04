<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', User::class);
        
        $query = User::query();
        
        if ($request->user()->property_id) {
            $query->where('property_id', $request->user()->property_id);
        }
        
        return UserResource::collection($query->with('roles')->paginate(20));
    }

    public function store(Request $request)
    {
        $this->authorize('create', User::class);
        
        $data = $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:8',
            'phone' => 'nullable|string',
            'department' => 'nullable|string',
            'property_id' => 'nullable|exists:properties,id',
        ]);
        
        $data['password'] = Hash::make($data['password']);
        $data['property_id'] = $data['property_id'] ?? $request->user()->property_id;
        
        $user = User::create($data);
        
        if ($request->has('roles')) {
            $user->assignRole($request->roles);
        }
        
        return new UserResource($user->load('roles'));
    }

    public function show(User $user)
    {
        $this->authorize('view', $user);
        return new UserResource($user->load('roles'));
    }

    public function update(Request $request, User $user)
    {
        $this->authorize('update', $user);
        
        $data = $request->validate([
            'name' => 'sometimes|string',
            'email' => 'sometimes|email|unique:users,email,' . $user->id,
            'password' => 'sometimes|string|min:8',
            'phone' => 'nullable|string',
            'department' => 'nullable|string',
            'is_active' => 'sometimes|boolean',
        ]);
        
        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }
        
        $user->update($data);
        
        return new UserResource($user->load('roles'));
    }

    public function destroy(User $user)
    {
        $this->authorize('delete', $user);
        $user->delete();
        return response()->noContent();
    }

    public function assignRoles(Request $request, User $user)
    {
        $this->authorize('update', $user);
        
        $request->validate([
            'roles' => 'required|array',
            'roles.*' => 'string|exists:roles,name',
        ]);
        
        $user->syncRoles($request->roles);
        
        return new UserResource($user->load('roles'));
    }
}
