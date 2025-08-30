<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use App\Models\User;
use App\Models\Customer;


class UserController extends Controller
{
    public function resetPassword(Request $request)
        {
            $request->validate([
            'email' => 'required|email',
            ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return response()->json([
                'message' => 'Email not found',
            ], 404);
            }


        return response()->json([
            'message' => 'Password reset simulated successfully',
            'email' => $request->email,
        ], 200);
        }


    public function updateProfile(Request $request)
        {
            $request->validate([
                'email' => 'required|email',
                'name' => 'required|string|max:255',
                'phone' => 'required|string|max:20',
            ]);

            $user = User::where('email', $request->email)->first();

            if (!$user) {
                return response()->json([
                    'message' => 'User not found'
                ], 404);
            }

            $user->update([
                'name' => $request->name,
                'phone' => $request->phone,
            ]);

            return response()->json([
                'message' => 'Profile updated successfully',
                'user' => $user
            ], 200);
        }



    public function activateAll()
    {
        Customer::query()->update(['is_active' => 1]);

        return response()->json([
            'message' => 'All customers activated',
            'data' => Customer::where('is_active', 1)->get()
        ], 200);
    }

    public function deactivateAll()
    {
        Customer::query()->update(['is_active' => 0]);

        return response()->json([
            'message' => 'All customers deactivated',
            'data' => Customer::where('is_active', 0)->get()
        ], 200);
    }

}
