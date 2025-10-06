<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRequest;
use App\Models\Department;
use App\Models\User;
use App\Services\PermissionService\PermissionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    private $user;
    private $data;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user_query = User::query();

        // Exclude users with the "Administrator" role
        $user_query->whereDoesntHave('roles', function ($query) {
            $query->where('name', 'Administrator');
        });

        // Search filters
        if (request()->name) {
            $user_query->where('name', 'LIKE', '%' . request()->name . '%');
        }
        if (request()->phone) {
            $user_query->where('phone', 'LIKE', '%' . request()->phone . '%');
        }
        if (request()->status === '1' || request()->status === '0') {
            $user_query->where('status', request()->status);
        }

        // Get users with pagination
        $users = $user_query->latest()->with('roles', 'department')->paginate(25)->withQueryString();

        return view('user.index', compact('users'))->with($this->data);
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $roles = Role::where('name', '!=', 'Administrator')->get();
        $departments = Department::select('id','name')->get();
        return view('user.create', compact('roles', 'departments'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(UserRequest $request)
    {
        // dd($request->all());
        $request->validated();
        DB::transaction(function () use ($request) {
            $user_data = $this->getUserData($request);
            $user = User::create($user_data);
            if ($request->role) {
                $user->assignRole($request->role);
            }
            $this->user = $user;
        });

        if ($this->user) {
            return redirect()->back()->withSuccess('User create successfully');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id, PermissionService $permissionService)
    {
        $data = [];
        $data['user'] = User::query()
            ->with('roles:id,name')
            ->findOrFail($id);
        $data['assigned_permission_area_groups'] = $permissionService->availablePermissionAreaGroupsByUser($data['user']);
        $data['assigned_partial_permission_groups'] = $permissionService->availablePartialPermissionGroupsByUser($data['user']);
        return view('user.show')->with($data);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $user = User::findOrFail($id);
        $roles = Role::where('name', '!=', 'Administrator')->get();
        $departments = Department::select('id', 'name')->get();

        return view('user.edit', compact('user', 'roles', 'departments'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UserRequest $request, string $id)
    {
        $request->validated();
        DB::transaction(function () use ($request, $id) {
            $user = User::findOrFail($id);
            $user_data = $this->getUserData($request, 'update');

            $user->update($user_data);

            if ($request->role) {
                $user->assignRole($request->role);
            }
            $this->user = $user;
        });
        if ($this->user) {
            return redirect()->route('user.index')->withSuccess('User updated successfully');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        DB::transaction(function () use ($id) {
            $user = User::find($id);
            $user->delete();
        });
        return redirect()->back()->withSuccess('User deleted Successfully.');
    }

    /**
     * get member data
     * @param $request
     * @return array
     */
    public function getUserData($request, $from = 'create'): array
    {
        $primary_data = [
            'name' => $request->name,
            'phone' => $request->phone,
            'employee_id_no' => $request->employee_id_no,
            'designation' => $request->designation,
            'department_id' => $request->department_id,
            'email' => $request->email,
            'status' => true,
            'email_verified_at' => now(),
        ];



        $create_date = [
            'password' => Hash::make($request->password),
        ];
        if ($from === 'update') {
            if ($request->password != Null) {
                $primary_data['password'] = Hash::make($request->password);
            }
            $primary_data['status'] = $request->status;
            return $primary_data;
        } else {
            return array_merge($primary_data, $create_date);
        }
    }
}
