<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Repositories\Interfaces\UserRepositoryInterface;

class UsersController extends Controller
{
    protected $userRepo;

    public function __construct(UserRepositoryInterface $userRepo)
    {
        $this->userRepo = $userRepo;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->keyword;
        $users = $this->userRepo->getAll($search);
        return view('admin.user.index', compact('users', 'search'));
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

        $this->userRepo->create($request->all());
        return redirect()->route('users.index')->with('success', 'User created!');
    }

    public function edit($id)
    {
        $user = $this->userRepo->findById($id);
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name'  => 'required',
            'email' => "required|email|unique:users,email,$id",
            'role'  => 'required',
        ]);

        $this->userRepo->update($id, $request->all());
        return redirect()->route('users.index')->with('success', 'User updated!');
    }

    public function destroy($id)
    {
        $this->userRepo->delete($id);
        return redirect()->route('users.index')->with('success', 'User deleted!');
    }
}
