<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Addresses;
use Validator;

class AddressesController extends Controller
{
    public function getAddresses()
    {
        $Addresses = Addresses::join('users', 'users.id', '=', 'useraddresses.userId')->get();
        $data = [
            'status' => 200,
            'Addresses' => $Addresses
        ];
        return response()->json($data, 200);
    }

    public function getAddress(int $userId)
    {
        $Address = Addresses::join('users', 'users.id', '=', 'useraddresses.userId')
            ->where('users.id', '=', $userId)
            ->get();
        if (!$Address) {
            $data = [
                'status' => 422,
                'message' => 'Address not found'
            ];
            return response()->json($data, 422);
        }
        $data = [
            'status' => 200,
            'user' => $Address
        ];
        return response()->json($data, 200);
    }

    public function saveAddress(Request $Request)
    {
        $valid = Validator::make(
            $Request->all(),
            [
                'userId' => 'required',
                'streetAddress' => 'required',
                'city' => 'required',
                'state' => 'required',
                'zipcode' => 'required',
            ]
        );
        if ($valid->fails()) {
            $data = [
                'status' => 422,
                'users' => $valid->messages()
            ];
            return response()->json($data, 422);
        }
        $Address = new Addresses;
        $Address->userId = $Request->userId;
        $Address->streetAddress = $Request->streetAddress;
        $Address->streetAddress2 = $Request->streetAddress2;
        $Address->city = $Request->city;
        $Address->state = $Request->state;
        $Address->zipcode = $Request->zipcode;
        $Address->save();
        $data = [
            'status' => 200,
            'message' => 'Address saved successfully'
        ];
        return response()->json($data, 200);
    }

    public function editAddress(Request $Request, int $userId)
    {
        $valid = Validator::make(
            $Request->all(),
            [
                'userId' => 'required',
                'streetAddress' => 'required',
                'city' => 'required',
                'state' => 'required',
                'zipcode' => 'required',
            ]
        );
        if ($valid->fails()) {
            $data = [
                'status' => 422,
                'users' => $valid->messages()
            ];
            return response()->json($data, 422);
        }
        $Address = Addresses::find($userId);
        if (!$Address) {
            $data = [
                'status' => 422,
                'message' => 'Address not found'
            ];
            return response()->json($data, 422);
        }
        $Address->userId = $Request->userId;
        $Address->streetAddress = $Request->streetAddress;
        $Address->streetAddress2 = $Request->streetAddress2;
        $Address->city = $Request->city;
        $Address->state = $Request->state;
        $Address->zipcode = $Request->zipcode;
        $Address->save();
        $data = [
            'status' => 200,
            'message' => 'Address edit saved successfully'
        ];
        return response()->json($data, 200);
    }

    public function deleteAddress(int $userId)
    {
        $Address = Addresses::find($userId);
        if (!$Address) {
            $data = [
                'status' => 422,
                'message' => 'Address not found'
            ];
            return response()->json($data, 422);
        }
        $Address->delete();
        $data = [
            'status' => 200,
            'message' => 'Address deleted successfully'
        ];
        return response()->json($data, 200);
    }
}
