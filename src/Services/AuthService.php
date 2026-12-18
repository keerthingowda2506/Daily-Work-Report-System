<?php

namespace App\Services;

use App\Repositories\UserRepository;

class AuthService
{
    private UserRepository $userRepository;

    public function __construct()
    {
        $this->userRepository = new UserRepository();
    }

    // Register a new employee
    public function register(array $data): array
    {
        $username = trim($data['username'] ?? '');
        $displayName = trim($data['display_name'] ?? '');
        $email = trim($data['email'] ?? '');
        $password = $data['password'] ?? '';

        if (
            $username === '' ||
            $displayName === '' ||
            $email === '' ||
            $password === ''
        ) {
            return [
                'success' => false,
                'message' => 'Please fill in all required fields.'
            ];
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return [
                'success' => false,
                'message' => 'Please enter a valid email address.'
            ];
        }

        if (strlen($password) < 8) {
            return [
                'success' => false,
                'message' => 'Password must contain at least 8 characters.'
            ];
        }

        if ($this->userRepository->findByUsername($username)) {
            return [
                'success' => false,
                'message' => 'This username is already taken.'
            ];
        }

        if ($this->userRepository->findByEmail($email)) {
            return [
                'success' => false,
                'message' => 'An account with this email already exists.'
            ];
        }

        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        $userData = [
            'username' => $username,
            'display_name' => $displayName,
            'email' => $email,
            'password_hash' => $passwordHash
        ];

        $created = $this->userRepository->create($userData);

        if (!$created) {
            return [
                'success' => false,
                'message' => 'Registration failed. Please try again.'
            ];
        }

        return [
            'success' => true,
            'message' => 'Registration successful! Your account is awaiting admin approval.'
        ];
    }

    // Authenticate an existing user
    public function login(string $email, string $password): array
    {
        $user = $this->userRepository->findByEmail(trim($email));

        if (!$user || !password_verify($password, $user['password_hash'])) {
            return [
                'success' => false,
                'message' => 'Invalid email address or password.'
            ];
        }

        // Only approved accounts can log in.
        if (($user['status'] ?? '') !== 'approved') {
            return [
                'success' => false,
                'message' => 'Your account is not approved. Please contact the administrator.'
            ];
        }

        // Only employee and admin roles are accepted.
        if (!in_array($user['role'] ?? '', ['employee', 'admin'], true)) {
            return [
                'success' => false,
                'message' => 'Your account role is not authorized.'
            ];
        }

        return [
            'success' => true,
            'message' => 'Login successful.',
            'user' => $user
        ];
    }
}
