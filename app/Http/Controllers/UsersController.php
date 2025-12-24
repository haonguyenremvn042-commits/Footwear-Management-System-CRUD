<?php

namespace App\Http\Controllers;

// use App\Http\Requests\CreateUserRequest;
use Illuminate\Http\Request;
use App\Services\User\UserServiceInterface;
use App\Http\Requests\UpdateUserRequest;
use App\Http\Requests\CreateUserRequest;
use App\Models\User;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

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
     * Display a listing of the resource.
     *
     * Retrieves a filtered or full list of records based on
     * request parameters such as keyword or category.
     *
     * @param  Request  $request  The incoming HTTP request containing filter data.
     * @return \Illuminate\View\View  The view displaying the list of resources.
     */
    public function index(Request $request): View
    {
        $searchKeyword = $request->keyword;
        $selectedRole = $request->role;

        $paginatedUsers = $this->userService->getAll($searchKeyword, $selectedRole);

        // Get distinct roles for filter dropdown
        $availableRoles = User::query()->select('role')->distinct()->pluck('role')->filter()->toArray();

        return view('admin.user.index', [
            'roles'         => $availableRoles,
            'users'         => $paginatedUsers,
            'selectedRole'  => $selectedRole,
        ]);
    }

    /**
     * Show the form for creating a new user.
     *
     * @return \Illuminate\View\View the view containing the creation form
     */
    public function create(): View
    {
        return view('admin.user.create');
    }

    /**
     * Store a newly created user in storage.
     *
     * Validates the incoming request data, then delegates the
     * user creation logic to the service layer.
     *
     * @param CreateUserRequest $request
     * @return \Illuminate\Http\RedirectResponse Redirects to the user list with a success message.
     */
    public function store(CreateUserRequest $request): RedirectResponse
    {
        $this->userService->create($request->validated());

        return redirect()->route('admin.users.index')
                         ->with('success', 'User created!');
    }

    /**
     * Show the form for editing the specified user.
     *
     * Fetches the user by ID through the service layer.
     *
     * @param int $userId
     * @return \Illuminate\View\View the view containing the edit form populated with user data.
     */
    public function edit(int $userId): View
    {
        $editingUser = $this->userService->findById($userId);

        return view('admin.user.edit', ['user' => $editingUser]);
    }

    /**
     * Update the specified user in storage.
     *
     * Validates the request and delegates update logic to the service layer.
     * Ensures the email is unique except for the current user.
     *
     * @param UpdateUserRequest $request
     * @param int $userId
     * @return \Illuminate\Http\RedirectResponse Redirects to the user list with a success message.
     */
    public function update(UpdateUserRequest $request, int $userId): RedirectResponse
    {
        $this->userService->update($userId, $request->validated());

        return redirect()->route('admin.users.index')
                         ->with('success', 'User updated!');
    }

    /**
     * Remove the specified user from storage.
     *
     * Delegates the deletion logic to the service layer.
     *
     * @param int $userId
     * @return \Illuminate\Http\RedirectResponse Redirects back to the user list with a success message.
     */
    public function destroy(int $userId): RedirectResponse
    {
        $this->userService->delete($userId);

        return redirect()->route('admin.users.index')
                         ->with('success', 'User deleted!');
    }
}
