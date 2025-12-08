<?php

namespace App\Services\Auth;

interface AuthServiceInterface
{
    /**
     * Authenticate a user using the given credentials.
     *
     * @param array $credentials An associative array containing email and password.
     * @return array A response array containing success status, message, and optional user data.
     */
    public function login(array $credentials): array;

    /**
     * Log out the currently authenticated user.
     *
     * @return array A response array confirming the logout action.
     */
    public function logout(): array;

    /**
     * Check if the authenticated user has the specified role.
     *
     * @param string $role The role to verify (e.g., 'admin', 'staff').
     * @return bool True if the user has the required role, otherwise false.
     */
    public function checkRole(string $role): bool;
}
