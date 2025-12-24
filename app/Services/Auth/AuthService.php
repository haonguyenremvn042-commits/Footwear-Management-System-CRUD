<?php

namespace App\Services\Auth;

use App\Repositories\Interfaces\UserRepositoryInterface;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthService implements AuthServiceInterface
{
    protected UserRepositoryInterface $users;

    /**
     * Inject the User Repository.
     *
     * @param UserRepositoryInterface $users Repository responsible for user data access.
     */
    public function __construct(UserRepositoryInterface $users)
    {
        $this->users = $users;
    }

    /**
     * Authenticate a user using email and password credentials.
     *
     * This method fetches a user using the email, prioritizes active accounts,
     * verifies the password hash, and logs the user in by ID.
     *
     * @param array $credentials Login details including 'email' and 'password'.
     * @return array Standardized service response:
     *               - success: bool
     *               - message: string
     *               - data: array|null (authenticated user)
     *
     * @throws \Exception When unexpected authentication errors occur.
     */
    public function login(array $credentials): array
    {
        $email = $credentials['email'] ?? null;
        $password = $credentials['password'] ?? null;

        if (! $email || ! $password) {
            return $this->response(false, 'Email and password are required.');
        }

        // Retrieve active user first, fallback to general find
        $user = $this->users->findActiveByEmail($email)
               ?? $this->users->findByEmail($email);

        if (! $user) {
            return $this->response(false, 'User not found.');
        }

        if (! Hash::check($password, $user->password)) {
            return $this->response(false, 'Invalid email or password.');
        }

        // Perform authentication using the model primary key
        Auth::loginUsingId($user->getKey());

        return $this->response(true, 'Login successful.', [
            'user' => $user
        ]);
    }

    /**
     * Log the current authenticated user out.
     *
     * @return array {
     *      suscess: bool,
     *      message: string
     *      data: ?array
     * }
     */
    public function logout(): array
    {
        Auth::logout();

        return $this->response(true, 'Logout successful.');
    }

    /**
     * Check if the authenticated user matches a required role.
     *
     * @param string $role The role to validate.
     * @return bool True if the user holds the given role, false otherwise.
     */
    public function checkRole(string $role): bool
    {
        $user = Auth::user();

        return $user && $user->role === $role;
    }

    /**
     * Build a standardized response structure for services.
     *
     * @param bool $success Operation status.
     * @param string $message Descriptive response message.
     * @param array|null $data Extra data payload.
     *
     * @return array {
     *      success: bool,
     *      message: string,
     *      data: ?array
     * }
     */
    protected function response(bool $success, string $message, array $data = null): array
    {
        return [
            'success' => $success,
            'message' => $message,
            'data'    => $data
        ];
    }
}
