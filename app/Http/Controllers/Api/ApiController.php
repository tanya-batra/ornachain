<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ApiController extends Controller
{
    public function register(Request $request)
    {
        $request = $request->all();

        $validator = Validator::make(
            $request,
            [
                'name' => 'required',
                'email' => 'required|unique:users,email,',
                'password' => 'required|min:6',
            ],
            [
                "name.required" => "Name is required",
                "email.required" => "Email is required",
                "email.unique" => "Email is alerady taken",
                "password.min" => "password  must be 6 digit",
                "password.required" => "Password is required",
            ]
        );

        $response = array();

        if ($validator->fails()) {
            $response = [
                'status' => false,
                'message' => $validator->errors()->first(),
            ];
        } else {
            DB::beginTransaction();
            try {
                $user = new User();
                $user->name = $request['name'];
                $user->email = $request['email'];
                $user->password = Hash::make($request['password']);
                if (!empty($request['image'])) {
                    $image_64 = $request['image']; //your base64 encoded data

                    $extension = explode('/', explode(':', substr($image_64, 0, strpos($image_64, ';')))[1])[1]; // .jpg .png .pdf

                    $replace = substr($image_64, 0, strpos($image_64, ',') + 1);

                    // find substring fro replace here eg: data:image/png;base64,

                    $image = str_replace($replace, '', $image_64);

                    $image = str_replace(' ', '+', $image);

                    $imageName = "website/user/" . Str::random(10) . '.' . $extension;

                    Storage::disk('public')->put($imageName, base64_decode($image));
                    $user->image = $imageName;
                }


                if ($user->save()) {
                    DB::commit();
                    $response = [
                        'status' => true,
                        'message' => 'Registration Successful',
                    ];
                } else {
                    DB::rollback();
                    $response = [
                        'status' => false,
                        'message' => 'Registration Unsuccessful',
                    ];
                }
            } catch (\Throwable $e) {
                DB::rollback();
                return response()->json([
                    'status' => false,
                    'error' => $e->getMessage(),
                    'line' => $e->getLine()
                ]);
            }
        }
        return response()->json($response);
    }

    public function login(Request $request)
    {
        $request = $request->all();

        $validator = Validator::make(
            $request,
            [
                'email' => 'required',
                'password' => 'required',
            ],
            [
                "email.required" => "Email is required",
                "password.required" => "Password is required",
            ]
        );

        $response = array();

        if ($validator->fails()) {
            $response = [
                'status' => false,
                'message' => $validator->errors()->first(),
            ];
        } else {
            $user = User::where('email', $request['email'])->first();

            if (!$user || !Hash::check($request['password'], $user->password)) {
                $response = [
                    'status' => false,
                    'message' => 'Invalid Credentials',
                ];
            } else {
                $response = [
                    'status' => true,
                    'message' => 'Login Successful',
                    'user' => [
                        'id' => $user->id,
                        'name' => $user->name,
                        'email' => $user->email,
                        'image' => url('/images/' . $user->image), // full URL here
                    ],
                ];
            }
        }
        return response()->json($response);
    }


    public function user_data(Request $request)
    {
        $requestData = $request->all();

        $validator = Validator::make(
            $requestData,
            [
                'user_id' => 'required',
            ],
            [
                'user_id.required' => 'User id is required',
            ]
        );

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => $validator->errors()->first(),
            ]);
        }

        try {
            $user = User::where('id', $requestData['user_id'])->first();

            return response()->json([
                'status' => true,
                'data'   => $user,
            ]);
        } catch (\Throwable $e) {

            return response()->json([
                'status' => false,
                'error'  => $e->getMessage(),
                'line'   => $e->getLine(),
            ]);
        }
    }


    public function update(Request $request)
    {
        $requestData = $request->all();

        $validator = Validator::make(
            $requestData,
            [
                'user_id' => 'required|exists:users,id',
                'name'    => 'required',
                'password' => 'nullable|min:6',
            ],
            [
                "user_id.required" => "User id is required",
                "user_id.exists"   => "User not found",
                "name.required"    => "Name is required",
                "password.min"     => "Password must be 6 digit",
            ]
        );

        $response = [];

        if ($validator->fails()) {

            $response = [
                'status' => false,
                'message' => $validator->errors()->first(),
            ];
        } else {

            DB::beginTransaction();

            try {

                $user = User::find($requestData['user_id']);

                $user->name  = $requestData['name'];

                if ($request->current_password && $request->password) {
                    if (!Hash::check($request->current_password, $user->password)) {
                        return response()->json([
                            'success' => false,
                            'message' => 'Current password incorrect'
                        ]);
                    }

                    $user->password = Hash::make($request->password);
                }

                // Image update (BASE64)
                if (!empty($request['image'])) {
                    $image_64 = $request['image']; //your base64 encoded data

                    $extension = explode('/', explode(':', substr($image_64, 0, strpos($image_64, ';')))[1])[1]; // .jpg .png .pdf

                    $replace = substr($image_64, 0, strpos($image_64, ',') + 1);

                    // find substring fro replace here eg: data:image/png;base64,

                    $image = str_replace($replace, '', $image_64);

                    $image = str_replace(' ', '+', $image);

                    $imageName = "website/user/" . Str::random(10) . '.' . $extension;

                    Storage::disk('public')->put($imageName, base64_decode($image));
                    $user->image = $imageName;
                }

                if ($user->save()) {
                    DB::commit();
                    $response = [
                        'status' => true,
                        'message' => 'Profile Updated Successfully',
                        'user' => [
                            'id' => $user->id,
                            'name' => $user->name,
                            'email' => $user->email,
                            'image' => url('/images/' . $user->image), // full URL here
                        ],
                    ];
                } else {
                    DB::rollback();
                    $response = [
                        'status' => false,
                        'message' => 'Profile Update Failed',
                    ];
                }
            } catch (\Throwable $e) {

                DB::rollback();
                return response()->json([
                    'status' => false,
                    'error' => $e->getMessage(),
                    'line'  => $e->getLine()
                ]);
            }
        }

        return response()->json($response);
    }
}
