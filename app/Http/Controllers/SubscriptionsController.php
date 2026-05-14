<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Subscriptions;
use Validator;

class SubscriptionsController extends Controller
{
    public function getSubscriptions (Request $Request) {
        $UsersController = new UsersController();
        $UsersController->validateAllData($Request, [
            'api_access_key' => 'required',
        ]);
        $posts = $Request->all();
        if (env('APP_API_ACCESS_KEY') !== $posts['api_access_key']) {
            return response()->json('Invalid API Access Key', 422);
        }
        $Subscriptions = Subscriptions::all();
        $data = [
            'status'=>200,
            'Subscriptions'=>$Subscriptions
        ];
        return response()->json($data, 200);
    }

    public function getSubscription (Request $Request, int $userId) {
        $UsersController = new UsersController();
        $UsersController->validateAllData($Request, [
            'api_access_key' => 'required',
        ]);
        $posts = $Request->all();
        if (env('APP_API_ACCESS_KEY') !== $posts['api_access_key']) {
            return response()->json('Invalid API Access Key', 422);
        }
        $Subscription = Subscriptions::find($userId);
        if(!$Subscription){
            $data = [
                'status'=>422,
                'message'=>'Stream App not found'
            ];
            return response()->json($data, 422);
        }
        $data = [
            'status'=>200,
            'users'=>$Subscription
        ];
        return response()->json($data, 200);
    }

    public function saveSubscription (Request $Request) {
        $valid = Validator::make($Request->all(),
            [
                'userId'=>'required',
                'streamAppId'=>'required',
                'activeSubscription'=>'required',
                'activeAccount'=>'required',
            ]
        );
        if ($valid->fails()){
            $data = [
                'status'=>422,
                'users'=>$valid->messages()
            ];
            return response()->json($data, 422);
        }
        $Subscription = new Subscriptions;
        $Subscription->userId = $Request->userId;
        $Subscription->streamAppId = $Request->streamAppId;
        $Subscription->activeAccount = $Request->activeAccount;
        $Subscription->activeSubscription = $Request->activeSubscription;
        $Subscription->save();
        $data = [
            'status'=>200,
            'message'=>'Stream App saved successfully'
        ];
        return response()->json($data, 200);
    }

    public function editSubscription (Request $Request, int $userId) {
        $valid = Validator::make($Request->all(),
            [
                'userId'=>'required',
                'streamAppId'=>'required',
            ]
        );
        if($valid->fails()){
            $data = [
                'status'=>422,
                'users'=>$valid->messages()
            ];
            return response()->json($data, 422);
        }
        $Subscription = Subscriptions::find($userId);
        if(!$Subscription){
            $data = [
                'status'=>422,
                'message'=>'Stream App not found'
            ];
            return response()->json($data, 422);
        }
        $Subscription->userId = $Request->userId;
        $Subscription->streamAppId = $Request->streamAppId;
        $Subscription->activeAccount = $Request->activeAccount;
        $Subscription->activeAccountActiveDate = $Request->activeAccountActiveDate;
        $Subscription->activeSubscription = $Request->activeSubscription;
        $Subscription->activeSubscriptionActiveDate = $Request->activeSubscriptionActiveDate;
        $Subscription->save();
        $data = [
            'status'=>200,
            'message'=>'Stream App edit saved successfully'
        ];
        return response()->json($data, 200);
    }

    public function deleteSubscription (Request $Request, int $userId) {
        $UsersController = new UsersController();
        $UsersController->validateAllData($Request, [
            'api_access_key' => 'required',
        ]);
        $posts = $Request->all();
        if (env('APP_API_ACCESS_KEY') !== $posts['api_access_key']) {
            return response()->json('Invalid API Access Key', 422);
        }
        $Subscription = Subscriptions::find($userId);
        if(!$Subscription){
            $data = [
                'status'=>422,
                'message'=>'Stream App not found'
            ];
            return response()->json($data, 422);
        }
        $Subscription->delete();
        $data = [
            'status'=>200,
            'message'=>'Stream App deleted successfully'
        ];
        return response()->json($data, 200);
    }
}
