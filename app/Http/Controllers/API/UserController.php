<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Services\ResponseService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(Request $request)
    {
        try {
            $perPage = $request->per_page ?? "15";
            $user = User::latest()->paginate($perPage);
            $usersData = new UserResource($user);
            return ResponseService::success("Users  List !", $usersData);
        } catch (\Exception $e) {
           return  ResponseService::logError("Failed to get User Lists", $request->all(), $e, 500);
        }
    }

    
}
