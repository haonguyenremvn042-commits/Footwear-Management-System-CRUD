<?php

namespace App\Http\Controllers;

use App\Services\Auth\AuthServiceInterface;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    protected AuthServiceInterface $authService;

    /**
     * Inject the authentication service.
     *
     * @param AuthServiceInterface $authService Service handling authentication logic.
     */
    public function __construct(AuthServiceInterface $authService)
    {
        $this->authService = $authService;
    }

    /**
     * Display the login form.
     *
     * @return \Illuminate\View\View The login form view.
     */
    public function showLoginForm()
    {
        return view('admin.auth.login');
    }

    /**
     * Process the login request and redirect based on authentication result.
     *
     * @param Request $request The HTTP request containing login credentials.
     * @return \Illuminate\Http\RedirectResponse Redirects to dashboard on success, or back with error on failure.
     *
     * @throws \Illuminate\Validation\ValidationException If credentials validation fails.
     */
    public function login(Request $request)
    {
        // Validate input
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|min:3',
        ]);

        // Call service
        $response = $this->authService->login($request->only('email', 'password'));

        // Login failed
        if (! $response['success']) {
            return back()->with('error', $response['message'])->withInput();
        }

        $user = $response['data']['user'];

        // Route based on role
        if ($user->role === 'admin' || $user->role === 'staff') {
            return redirect()->route('admin.dashboard');
        }

        // Unknown or restricted role
        return back()->with('error', 'Your account does not have permission to access this system.');
    }

    /**
     * Log the user out and redirect to the login page.
     *
     * @param Request $request The HTTP request object.
     * @return \Illuminate\Http\RedirectResponse Redirects back to login after logout.
     */
    public function logout(Request $request)
    {
        $this->authService->logout();

        // Reset session
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
