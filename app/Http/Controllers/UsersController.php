<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\User\UserServiceInterface;

class UsersController extends Controller
{
    /**
     * The user service instance responsible for handling
     * business logic related to user management.
     */
    protected UserServiceInterface $userService;

    /**
     * Inject the UserServiceInterface into the controller.
     *
     * @param UserServiceInterface $userService
     */
    public function __construct(UserServiceInterface $userService)
    {
        $this->userService = $userService;
    }

    /**
     * Display a listing of users.
     *
     * Retrieves the search keyword from the request and fetches
     * a filtered list of users through the service layer.
     *
     * @param Request $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        $search = $request->keyword;
        $role = $request->role;
        $users = $this->userService->getAll($search, $role);

        // Lấy danh sách role duy nhất để filter
        $roles = \App\Models\User::query()->select('role')->distinct()->pluck('role')->filter()->toArray();

        return view('admin.user.index', [
            'users' => $users,
            'roles' => $roles,
            'selectedRole' => $role,
        ]);
    }

    /**
     * Show the form for creating a new user.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('admin.user.create');
    }

    /**
     * Store a newly created user in storage.
     *
     * Validates the incoming request data, then delegates the
     * user creation logic to the service layer.
     *
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required',
            'email'    => 'required|email|unique:users',
            'password' => 'required|min:6',
            'role'     => 'required',
        ]);

        $this->userService->create($request->all());

        return redirect()->route('admin.users.index')
                         ->with('success', 'User created!');
    }

    /**
     * Show the form for editing the specified user.
     *
     * Fetches the user by ID through the service layer.
     *
     * @param int $id
     * @return \Illuminate\View\View
     */
    public function edit($id)
    {
        $user = $this->userService->findById($id);

        return view('admin.user.edit', ['user' => $user]);
    }

    /**
     * Update the specified user in storage.
     *
     * Validates the request and delegates update logic to the service layer.
     * Ensures the email is unique except for the current user.
     *
     * @param Request $request
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name'  => 'required',
            'email' => "required|email|unique:users,email,$id",
            'role'  => 'required',
        ]);

        $this->userService->update($id, $request->all());

        return redirect()->route('admin.users.index')
                         ->with('success', 'User updated!');
    }

    /**
     * Remove the specified user from storage.
     *
     * Delegates the deletion logic to the service layer.
     *
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy($id)
    {
        $this->userService->delete($id);

        return redirect()->route('admin.users.index')
                         ->with('success', 'User deleted!');
    }
}
