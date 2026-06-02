<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StreamApps;
use Validator;
use App\Http\Controllers\UsersController;
use Illuminate\Support\Facades\DB;

class StreamAppsController extends Controller
{
    public function getStreamApps (Request $Request) {
        $UsersController = new UsersController();
        $UsersController->validateAllData($Request, [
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
        $StreamApps = DB::table('streamapps')
        ->distinct()
        ->select(
            'id',
            'name',
            'url',
            'isActive'
        )
        ->where('isActive', '=', true)
        ->get();
        if (!$StreamApps) {
            $data = [
                'status' => 422,
                'message' => 'Stream app info not found'
            ];
            return response()->json($data, 422);
        }
        return response()->json($StreamApps, 200);
    }

    public function getStreamApp (Request $Request, int $userId) {
        $UsersController = new UsersController();
        $UsersController->validateAllData($Request, [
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
        $streamApp = StreamApps::find($userId);
        if(!$streamApp){
            $data = [
                'status'=>422,
                'message'=>'Stream App not found'
            ];
            return response()->json($data, 422);
        }
        return response()->json($streamApp, 200);
    }

    public function saveStreamApp (Request $Request) {
        $UsersController = new UsersController();
        $UsersController->validateAllData($Request, [
            'api_access_key' => 'required',
            'name' => 'required',
            'url' => 'required',
        ]);
        $posts = $Request->all();
        if (config('app.APP_API_ACCESS_KEY') !== $posts['api_access_key']) {
            return response()->json('Invalid API Access Key', 422);
        }
        $streamApp = new StreamApps;
        $streamApp->name = $posts['name'];
        $streamApp->url = $posts['url'];
        $streamApp->isActive = true;
        if($streamApp->save()){
            return response()->json('Stream App saved successfully', 200);
        };
        return response()->json('There was an issue saveing a new Stream App', 400);
    }

    public function editStreamApp (Request $Request, int $userId) {
        $valid = Validator::make($Request->all(),
            [
                'name'=>'required',
                'url'=>'required',
            ]
        );
        if($valid->fails()){
            $data = [
                'status'=>422,
                'users'=>$valid->messages()
            ];
            return response()->json($data, 422);
        }
        $streamApp = StreamApps::find($userId);
        if(!$streamApp){
            $data = [
                'status'=>422,
                'message'=>'Stream App not found'
            ];
            return response()->json($data, 422);
        }
        $streamApp->name = $Request->name;
        $streamApp->url = $Request->url;
        $streamApp->save();
        $data = [
            'status'=>200,
            'message'=>'Stream App edit saved successfully'
        ];
        return response()->json($data, 200);
    }

    public function deleteStreamApp (Request $Request, int $userId) {
        $UsersController = new UsersController();
        $UsersController->validateAllData($Request, [
            'api_access_key' => 'required',
        ]);
        $posts = $Request->all();
        if (env('APP_API_ACCESS_KEY') !== $posts['api_access_key']) {
            return response()->json('Invalid API Access Key', 422);
        }
        $StreamApp = StreamApps::find($userId);
        if(!$StreamApp){
            $data = [
                'status'=>422,
                'message'=>'Stream App not found'
            ];
            return response()->json($data, 422);
        }
        $StreamApp->delete();
        $data = [
            'status'=>200,
            'message'=>'Stream App deleted successfully'
        ];
        return response()->json($data, 200);
    }
}
