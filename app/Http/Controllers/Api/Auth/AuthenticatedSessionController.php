<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use App\Models\User;
use App\Traits\ApiResponser;

class AuthenticatedSessionController extends Controller
{
    use ApiResponser;

    /**
     * Register (Sign Up)
     */
    public function register(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'email', 'max:255', 'unique:users,email'],
                'password' => ['required', 'confirmed', 'min:6'],
            ]);

            $user = User::create($validated);

            Auth::login($user, true);

            return $this->success($user, 'User registered successfully', 201);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return $this->validationError($e->errors());
        } catch (\Exception $e) {
            return $this->error('Registration failed', 500);
        }
    }

    /**
     * Login
     */
    public function login(Request $request)
    {
        try {
            $validated = $request->validate([
                'email' => ['required', 'email'],
                'password' => ['required'],
            ]);

            if (!Auth::attempt($validated)) {
                return $this->unauthorized('Invalid credentials');
            }

            $request->session()->regenerate();

            return $this->success(Auth::user(), 'Login successful');

        } catch (\Illuminate\Validation\ValidationException $e) {
            return $this->validationError($e->errors());
        } catch (\Exception $e) {
            return $this->error($e . 'Login failed', 500);
        }
    }

    /**
     * Get authenticated user
     */
    public function user(Request $request)
    {
        try {
            return $this->success($request->user(), 'User fetched successfully');
        } catch (\Exception $e) {
            return $this->error('Failed to fetch user', 500);
        }
    }

    /**
     * Logout
     */
    public function logout(Request $request)
    {
        try {
            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return $this->success(null, 'Logged out successfully');

        } catch (\Exception $e) {
            return $this->error('Logout failed', 500);
        }
    }

    /**
     * Send password reset link
     */
    public function forgotPassword(Request $request)
    {
        try {
            $validated = $request->validate([
                'email' => ['required', 'email'],
            ]);

            $status = Password::sendResetLink($validated);

            if ($status === Password::RESET_LINK_SENT) {
                return $this->success(null, __($status));
            }

            return $this->error(__($status), 400);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return $this->validationError($e->errors());
        } catch (\Exception $e) {
            return $this->error('Failed to send reset link', 500);
        }
    }

    /**
     * Reset password
     */
    public function resetPassword(Request $request)
    {
        try {
            $validated = $request->validate([
                'token' => ['required'],
                'email' => ['required', 'email'],
                'password' => ['required', 'confirmed', 'min:6'],
            ]);

            $status = Password::reset(
                $validated,
                function ($user) use ($request) {
                    $user->update([
                        'password' => Hash::make($request->password),
                    ]);
                }
            );

            if ($status === Password::PASSWORD_RESET) {
                return $this->success(null, 'Password reset successful');
            }

            return $this->error(__($status), 400);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return $this->validationError($e->errors());
        } catch (\Exception $e) {
            return $this->error('Password reset failed', 500);
        }
    }
}