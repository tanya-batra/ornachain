<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AddressController extends Controller
{
    public function getUserAddresses(Request $request)
    {
        $userId = $request->user_id;

        if (!$userId) {
            return response()->json(['error' => 'User ID is required'], 400);
        }

        $addresses = DB::table('user_addresses')
            ->where('user_id', $request->user_id)
            ->where('is_active', 1)
            ->orderByDesc('is_default')
            ->get();


        return response()->json($addresses);
    }

    public function saveUserAddress(Request $request)
    {
        $userId = $request->user_id;

        DB::beginTransaction();

        try {

            // 🔹 If default selected → reset previous
            if ($request->is_default == 1) {
                DB::table('user_addresses')
                    ->where('user_id', $userId)
                    ->update(['is_default' => 0]);
            }

            $data = [
                'user_id' => $userId,
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'street' => $request->street,
                'city' => $request->city,
                'state' => $request->state,
                'zip' => $request->zip,
                'country' => $request->country,
                'phone' => $request->phone,
                'is_default' => $request->is_default ?? 0,
                'updated_at' => now(),
            ];

            if ($request->id) {
                // 🔹 UPDATE
                DB::table('user_addresses')
                    ->where('id', $request->id)
                    ->where('user_id', $userId)
                    ->update($data);

                $addressId = $request->id;
            } else {
                // 🔹 INSERT
                $data['created_at'] = now();

                // first address auto default
                $count = DB::table('user_addresses')
                    ->where('user_id', $userId)
                    ->count();

                if ($count === 0) {
                    $data['is_default'] = 1;
                }

                $addressId = DB::table('user_addresses')->insertGetId($data);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'address_id' => $addressId,
                'message' => 'Address saved successfully',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }
    public function deleteAddress(Request $request)
    {
        $addressId = $request->id;
        $userId = $request->user_id;

        // 🔹 Check address belongs to user
        $address = DB::table('user_addresses')
            ->where('id', $addressId)
            ->where('user_id', $userId)
            ->first();

        if (!$address) {
            return response()->json([
                'success' => false,
                'message' => 'Address not found'
            ], 404);
        }

        // 🔹 Check if used in any order
        $usedInOrder = DB::table('orders')
            ->where('address_id', $addressId)
            ->exists();

        if ($usedInOrder) {
            // Soft delete
            DB::table('user_addresses')
                ->where('id', $addressId)
                ->update(['is_active' => 0]);

            return response()->json([
                'success' => true,
                'message' => 'Address archived (used in orders)'
            ]);
        }

        // 🔹 Not used → safe soft delete anyway
        DB::table('user_addresses')
            ->where('id', $addressId)
            ->update(['is_active' => 0]);

        return response()->json([
            'success' => true,
            'message' => 'Address deleted successfully'
        ]);
    }
}
