<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use DomainException;

class AuthService
{
    public function register(array $data): array
    {
        $data['password'] = Hash::make($data['password']);
        $user = User::create($data);
        $token = $user->createToken('api')->plainTextToken;
        return compact('user', 'token');
    }

    public function login(string $email, string $password): array
    {
        $user = User::where('email', $email)->first();
        if (!$user || !Hash::check($password, $user->password)) {
            throw new \DomainException('Invalid credentials');
        }
        $token = $user->createToken('api')->plainTextToken;
        return compact('user', 'token');
    }
}
