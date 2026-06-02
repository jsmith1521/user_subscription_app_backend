<?php

namespace App\Http\Controllers;

use App\Models\Users;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules\Password;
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
            throw new \Illuminate\Validation\ValidationException($valid);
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
            config('app.cipher'),
            config('app.encryption_key'),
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
            config('app.cipher'),
            config('app.encryption_key'),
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
        $ciphering = config('app.cipher');
        $iv_length = openssl_cipher_iv_length($ciphering);
        return random_bytes($iv_length);
    }

    public function getUsers (request $Request) {
        $this->validateAllData($Request, [
            'api_access_key' => 'required',
        ]);
        $posts = $Request->all();
        if (config('app.APP_API_ACCESS_KEY') !== $posts['api_access_key']) {
            $data = [
                'status' => 422,
                'message' => 'Invalid API Access Key',
            ];
            return response()->json($data);
        }
        $users = Users::all();
        return response()->json($users, 200);
    }

    public function getUser (Request $Request, int $userId) {
        $this->validateAllData($Request, [
            'api_access_key' => 'required',
        ]);
        $posts = $Request->all();
        if (config('app.APP_API_ACCESS_KEY') !== $posts['api_access_key']) {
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
            'first_name' => 'required',
            'last_name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => ['required', 'confirmed', Password::min(8)->mixedCase()->numbers()->symbols()->uncompromised(3)],
            'password_confirmation' => 'required',
            'api_access_key' => 'required',
        ]);
        $posts = $Request->all();
        if(config('app.APP_API_ACCESS_KEY') !== $posts['api_access_key']){
            return response()->json('Invalid API Access Key', 422);
        }
        $password = $this->encryptData($posts['password'], $iv);
        $user = new Users;
        $user->firstName = $posts['first_name'];
        $user->middleName = $posts['middle_name'];
        $user->lastName = $posts['last_name'];
        $user->dob = $posts['dob'];
        $user->gender = $posts['gender'];
        $user->email = $posts['email'];
        $user->password = $password;
        $user->save();
        return response()->json('user saved successfully', 200);
    }

    public function editUser (Request $Request, int $userId) {
        $this->validateAllData($Request,
            [
                'firstName'=>'required',
                'lastName'=>'required',
            ]
        );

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

    public function deleteUser (Request $Request) {
        $this->validateAllData($Request, [
            'api_access_key' => 'required',
            'userId' => 'required',
        ]);
        $posts = $Request->all();
        if (config('app.APP_API_ACCESS_KEY') !== $posts['api_access_key']) {
            return response()->json('Invalid API Access Key', 422);
        }
        $user = Users::find($posts['userId']);
        if(!$user){
            return response()->json('user not found', 422);
        }
        $results = $user->delete();
        if($results){
            return response()->json('user deleted successfully', 200);
        }
        return response()->json('there was an issue deleting the user', 422);
    }

    public function login (Request $Request) {
        $this->validateAllData($Request, [
            'email' => 'required|email',
            'password' => 'required',
        ]);
        $user = Users::where('email', $Request->email)->first();
        if(!$user){
            return response()->json('user not found', 422);
        }
        $decryptedPassword = $this->decryptData($user->password, $this->getIV());
        if($decryptedPassword !== $Request->password){
            $data = [
                'status'=>422,
                'message'=>'invalid password'
            ];
            return response()->json($data, 422);
        }
        return response()->json($user, 200);
    }

    public function getUsersWithAddressesAndSubscriptions (Request $Request) {
        $this->validateAllData($Request, [
            'api_access_key' => 'required',
        ]);
        $posts = $Request->all();
        if (config('app.APP_API_ACCESS_KEY') !== $posts['api_access_key']) {
            $data = [
                'status' => 422,
                'message' => 'Invalid API Access Key',
            ];
            return response()->json($data, 422);
        }

        $users = DB::table('users as u')
            ->leftJoin('useraddresses as ua', 'ua.userId', '=', 'u.id')
            ->leftJoin('usersubscriptions as us', 'us.userId', '=', 'u.id')
            ->leftJoin('streamapps as sa', 'sa.id', '=', 'us.streamAppId')
            ->distinct()
            ->select('u.id', 'u.firstName', 'u.middleName', 'u.lastName', 'u.dob', 'u.gender', 'u.email', 'u.created_at',
            'ua.streetAddress', 'ua.streetAddress2', 'ua.city', 'ua.state', 'ua.zipcode', 
            'us.streamAppId', 'us.activeSubscription', 'us.activeSubscriptionActiveDate', 
            'sa.name as streamAppName', 'sa.url', 'sa.isActive'
            )
            ->get();

        if (!$users) {
            $data = [
                'status' => 422,
                'message' => 'User info for bar chart not found'
            ];
            return response()->json($data, 422);
        }

        return response()->json($users, 200);
    }

    public function getUserWithAddressesAndSubscriptions(Request $Request, int $userId)
    {
        // $this->validateAllData($Request, [
        //     'api_access_key' => 'required',
        // ]);
        // $posts = $Request->all();
        // if (config('app.APP_API_ACCESS_KEY') !== $posts['api_access_key']) {
        //     return response()->json('Invalid API Access Key', 422);
        // }

        $users = DB::table('users as u')
            ->leftJoin('useraddresses as ua', 'ua.userId', '=', 'u.id')
            ->leftJoin('usersubscriptions as us', 'us.userId', '=', 'u.id')
            ->leftJoin('streamapps as sa', 'sa.id', '=', 'us.streamAppId')
            ->distinct()
            ->select(
                'u.id',
                'u.firstName',
                'u.middleName',
                'u.lastName',
                'u.dob',
                'u.gender',
                'u.email',
                'u.created_at',
                'ua.streetAddress',
                'ua.streetAddress2',
                'ua.city',
                'ua.state',
                'ua.zipcode',
                'us.streamAppId',
                'us.activeSubscription',
                'us.activeSubscriptionActiveDate',
                'sa.name as streamAppName',
                'sa.url',
                'sa.isActive'
            )
            ->where('u.id', '=', $userId)
            ->get();

        if (!$users) {
            return response()->json('User info not found', 422);
        }
        return response()->json($users, 200);
    }
}
