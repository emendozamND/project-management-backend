<?php

namespace App\Http\Controllers\API;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Registration API
    public function register(Request $request){
         $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255',
                'email' => 'required|string|email|unique:users',
                'password' => 'required|string| min:8',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'message' => $validator->errors()
                ], 400);
            }
             $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

            $token = $user->createToken('auth_token')->plainTextToken;
            return response()->json([
                'message' => 'User registered successfully',
                'user' => $user,
                'token' => $token
            ],201);


    }
    //Login API
    public function login(Request $request){
        $validator = Validator::make($request->all(), [
                'email' => 'required|string|email',
                'password' => 'required|string',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'message' => $validator->errors()
                ], 400);
            }
            $user = User::where('email', $request->email)->first();
            if(!$user || !Hash::Check($request->password, $user->password)){
                return  response()->json([
                    'message' => "invalid login Credentials"

                ], 401);
            }

            $token = $user->createToken('auth_token')->plainTextToken;


            return response()->json([
                'message' => 'Login Successfull',
                'user' => $user,
                'token' => $token
            , 200]);
    }
    //Logout API
    public function logout(Request $request){
        //revoke the token that was used to  authenticate the request
        $request->user()->currentAccesstoken()->delete();
        return response()->json([
        'message' =>'Logged out Successfully'
        ], 200);


    }
}
