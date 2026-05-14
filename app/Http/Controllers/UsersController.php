<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Users;
use Validator;

class UsersController extends Controller
{
    /**
     * Summary of validateAllData
     * @param Request $Request
     * @param array $rules
     * @return \Illuminate\Http\JsonResponse
     */ 
    public function validateAllData(Request $Request, array $rules)
    {
        $valid = Validator::make(
            $Request->all(),
            rules: $rules
        );
        if ($valid->fails()) {
            $data = [
                'status' => 422,
                'message' => $valid->messages(),
            ];
            return response()->json($data, 422);;
        }
        return response()->json(true);
    }

    /**
     * Summary of encryptData
     * @param mixed $data
     * @param mixed $iv
     * @return bool|string
     */
    private function encryptData($data, $iv)
    {
        $encryptedData = openssl_encrypt(
            $data,
            env('APP_CIPHERING'),
            env('APP_ENCRYPTION_KEY'),
            0,
            $iv
        );
        return $encryptedData;
    }

    /**
     * Summary of decryptData
     * @param mixed $data
     * @param mixed $iv
     * @return bool|string
     */
    private function decryptData($data, $iv)
    {
        return openssl_decrypt(
            base64_decode($data),
            env('APP_CIPHERING'),
            env('APP_ENCRYPTION_KEY'),
            0,
            base64_decode($iv)
        );
    }

    /**
     * Summary of getIV
     * @return string
     */
    private function getIV()
    {
        $ciphering = env('APP_CIPHERING');
        $iv_length = openssl_cipher_iv_length($ciphering);
        return random_bytes($iv_length);
    }

    public function getUsers (request $Request) {
        $this->validateAllData($Request, [
            'api_access_key' => 'required',
        ]);
        $posts = $Request->all();
        if (env('APP_API_ACCESS_KEY') !== $posts['api_access_key']) {
            $data = [
                'status' => 422,
                'message' => 'Invalid API Access Key',
            ];
            return response()->json($data, 422);
        }
        $users = Users::all();
        return response()->json($users, 200);
    }

    public function getUser (Request $Request, int $userId) {
        $this->validateAllData($Request, [
            'api_access_key' => 'required',
        ]);
        $posts = $Request->all();
        if (env('APP_API_ACCESS_KEY') !== $posts['api_access_key']) {
            $data = [
                'status' => 422,
                'message' => 'Invalid API Access Key',
            ];
            return response()->json($data, 422);
        }
        $user = Users::find($userId);
        if(!$user){
            $data = [
                'status'=>422,
                'message'=>'user not found'
            ];
            return response()->json($data, 422);
        }
        $data = [
            'status'=>200,
            'users'=>$user
        ];
        return response()->json($data, 200);
    }

    public function saveUser (Request $Request) {
        
        $iv = $this->getIV();
        $this->validateAllData($Request, [
            'firstName' => 'required',
            'lastName' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|confirmed|min:8',
            'api_access_key' => 'required',
        ]);
        $posts = $Request->all();
        if(env('APP_API_ACCESS_KEY') !== $posts['api_access_key']){
             $data = [
                'status' => 422,
                'message' => 'Invalid API Access Key',
            ];
            return response()->json($data, 422);
        }
        $password = $this->encryptData($posts['password'], $iv);
        $user = new Users;
        $user->firstName = $posts['firstName'];
        $user->lastName = $posts['lastName'];
        $user->email = $posts['email'];
        $user->password = $password;
        $user->save();
        $data = [
            'status'=>200,
            'message'=>'user saved successfully',
            '$posts'=>$posts
        ];
        return response()->json($data, 200);
    }

    public function editUser (Request $Request, int $userId) {
        $valid = Validator::make($Request->all(),
            [
                'firstName'=>'required',
                'lastName'=>'required',
            ]
        );
        if($valid->fails()){
            $data = [
                'status'=>422,
                'users'=>$valid->messages()
            ];
            return response()->json($data, 422);
        }
        $user = Users::find($userId);
        if(!$user){
            $data = [
                'status'=>422,
                'message'=>'user not found'
            ];
            return response()->json($data, 422);
        }
        $user->firstName = $Request->firstName;
        $user->middleName = $Request->middleName;
        $user->lastName = $Request->lastName;
        $user->dob = $Request->dob;
        $user->gender = $Request->gender;
        $user->email = $Request->email;
        $user->password = $Request->password;
        $user->update(['id' => $user->id]);
        $data = [
            'status'=>200,
            'message'=>'user edit saved successfully'
        ];
        return response()->json($data, 200);
    }

    public function deleteUser (Request $Request, int $userId) {
        $this->validateAllData($Request, [
            'api_access_key' => 'required',
        ]);
        $posts = $Request->all();
        if (env('APP_API_ACCESS_KEY') !== $posts['api_access_key']) {
            $data = [
                'status' => 422,
                'message' => 'Invalid API Access Key',
            ];
            return response()->json($data, 422);
        }
        $user = Users::find($userId);
        if(!$user){
            $data = [
                'status'=>422,
                'message'=>'user not found'
            ];
            return response()->json($data, 422);
        }
        $user->delete();
        $data = [
            'status'=>200,
            'message'=>'user deleted successfully'
        ];
        return response()->json($data, 200);
    }

    public function login (Request $Request) {
        $this->validateAllData($Request, [
            'email' => 'required|email',
            'password' => 'required',
        ]);
        $user = Users::where('email', $Request->email)->first();
        if(!$user){
            $data = [
                'status'=>422,
                'message'=>'user not found'
            ];
            return response()->json($data, 422);
        }
        $decryptedPassword = $this->decryptData($user->password, $this->getIV());
        if($decryptedPassword !== $Request->password){
            $data = [
                'status'=>422,
                'message'=>'invalid password'
            ];
            return response()->json($data, 422);
        }
        $data = [
            'status'=>200,
            'message'=>'login successful'
        ];
        return response()->json($data, 200);
    }

    public function getUsersWithAddressesAndSubscriptions (Request $Request) {
        $this->validateAllData($Request, [
            'api_access_key' => 'required',
        ]);
        $posts = $Request->all();
        if (env('APP_API_ACCESS_KEY') !== $posts['api_access_key']) {
            $data = [
                'status' => 422,
                'message' => 'Invalid API Access Key',
            ];
            return response()->json($data, 422);
        }
        $users = Users::leftJoin('useraddresses', 'useraddresses.userId', '=', 'users.id')
            ->leftJoin('usersubscriptions', 'usersubscriptions.userId', '=', 'users.id')
            ->get();
        return response()->json($users, 200);
    }
}
