<?php

namespace App\Services\Auth;

use App\Repositories\Interfaces\UserRepositoryInterface;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthService implements AuthServiceInterface
{
    protected $users;

    public function __construct(UserRepositoryInterface $users)
    {
        $this->users = $users;
    }

    public function login(array $credentials): array
    {
        $email = $credentials['email'] ?? null;
        $password = $credentials['password'] ?? null;

        if (! $email || ! $password) {
            return ['success'=>false,'message'=>'Email & password required','data'=>null];
        }

        $user = $this->users->findActiveByEmail($email) ?? $this->users->findByEmail($email);

        if (! $user) {
            return ['success'=>false,'message'=>'User not found','data'=>null];
        }

        if (! Hash::check($password, $user->password)) {
            return ['success'=>false,'message'=>'Invalid credentials','data'=>null];
        }

        Auth::loginUsingId($user->user_id);

        return ['success'=>true,'message'=>'Login success','data'=>['user'=>$user]];
    }

    public function logout(): array
    {
        Auth::logout();
        return ['success'=>true,'message'=>'Logout success','data'=>null];
    }

    public function checkRole(string $role): bool
    {
        $user = Auth::user();
        return $user && $user->role === $role;
    }
}
