<?php

namespace App\Http\Controllers\API\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use App\Services\ResponseService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(RegisterRequest $request)
    {
        try {
            $validated = $request->validated();
            $validated['user_id'] = uniqid("UID_");
            if(isset($validated['password']) && !empty($validated['password'])){
                $validated['password'] = Hash::make($validated['password']);
             }
            $user = User::create($validated);
           return  ResponseService::success("User created successfully!!",$user,201);
        } catch (\Exception $e) {
           return  ResponseService::logError("Failed to get User Lists", $request->all(), $e, 500);
        }
    }

    public function login(LoginRequest $request)
    {
        try {
            $credentials = $request->validate(['email' => 'required|email|exists:users,email', "password" => 'required']);
            if (!$token = Auth::attempt($credentials)) {
                return ResponseService::error("Invalid Credentials!!", "", 401);
            }

            $user = Auth::user();
            return  ResponseService::success("Login Success !!", [
                "user" => $user,
                'access_token' => $token,
                'token_type' => 'Bearer',
                'expires_in' => auth()->factory()->getTTL() * 60
            ]);
        } catch (\Exception $e) {
            return  ResponseService::logError("Login Failed !", $request->all(), $e, 500);
        }
    }

    public function refresh()
    {
        try {
            $user = Auth::user();
            $newToken = Auth::refresh();
            return ResponseService::success("Token Refreshed Successfully!!", [
                "user" => $user,
                "access_token" => $newToken,
                "token_type" => "Bearer",
                "expires_in" => auth()->factory()->getTTL() * 60
            ]);
        } catch (\Exception $e) {
            return ResponseService::logError("Failed Refresh Token!!", "", $e, 500);
        }
    }

    public function logout()
    {
        try {
            Auth::logout();
            return ResponseService::success("Logout Success !", "");
        } catch (\Exception $e) {
            return ResponseService::logError("Failed Logout!!", "", $e, 500);
        }
    }
}
