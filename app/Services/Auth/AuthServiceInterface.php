<?php
namespace App\Services\Auth;
interface AuthServiceInterface
{
    public function login(array $credentials): array;

    public function logout(): array;

    public function checkRole(string $role): bool;
}