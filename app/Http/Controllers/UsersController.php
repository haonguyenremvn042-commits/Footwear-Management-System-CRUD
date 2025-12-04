<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\User\UserServiceInterface;

class UsersController extends Controller
{
    protected UserServiceInterface $userService;

    public function __construct(UserServiceInterface $userService)
    {
        $this->userService = $userService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->keyword;
        $users = $this->userService->getAll($search);

        return view('admin.user.index', ['users' => $users]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.user.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required',
            'email'    => 'required|email|unique:users',
            'password' => 'required|min:6',
            'role'     => 'required',
        ]);

        $this->userService->create($request->all());

        return redirect()->route('users.index')
                         ->with('success', 'User created!');
    }

    public function edit($id)
    {
        $user = $this->userService->findById($id);

        return view('admin.user.edit', ['user' => $user]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name'  => 'required',
            'email' => "required|email|unique:users,email,$id",
            'role'  => 'required',
        ]);

        $this->userService->update($id, $request->all());

        return redirect()->route('users.index')
                         ->with('success', 'User updated!');
    }

    public function destroy($id)
    {
        $this->userService->delete($id);

        return redirect()->route('users.index')
                         ->with('success', 'User deleted!');
    }
}
