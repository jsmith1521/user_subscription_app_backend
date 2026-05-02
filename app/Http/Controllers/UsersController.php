<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Users;
use Validator;

class UsersController extends Controller
{
    public function getUsers () {
        $users = Users::all();
        $data = [
            'status'=>200,
            'users'=>$users
        ];
        return response()->json($data, 200);
    }

    public function getUser (int $userId) {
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
        $valid = Validator::make($Request->all(),
            [
                'firstName'=>'required',
                'lastName'=>'required',
                'email'=>'required|email|unique:users',
                'password'=>'required|confirmed',
            ]
        );
        if ($valid->fails()){
            $data = [
                'status'=>422,
                'users'=>$valid->messages()
            ];
            return response()->json($data, 422);
        }
        $user = new Users;
        $user->firstName = $Request->firstName;
        $user->middleName = $Request->middleName;
        $user->lastName = $Request->lastName;
        $user->dob = $Request->dob;
        $user->gender = $Request->gender;
        $user->email = $Request->email;
        $user->password = $Request->password;
        $user->save();
        $data = [
            'status'=>200,
            'message'=>'user saved successfully'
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

    public function deleteUser (int $userId) {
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
}
