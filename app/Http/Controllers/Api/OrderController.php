<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Razorpay\Api\Api;
use Razorpay\Api\Errors\SignatureVerificationError;

class OrderController extends Controller
{
    // public function createOrder(Request $request)
    // {
    //     $userId = $request->user_id;
    //     $paymentType = $request->payment_type ?? 'ONLINE';
    //     $addressMode = $request->address_mode ?? 'existing';

    //     DB::beginTransaction();

    //     try {

    //         /* ------------------ STOCK CHECK ------------------ */
    //         foreach ($request->cart as $item) {
    //             $variant = DB::table('product_variants')
    //                 ->where('id', $item['variant_id'])
    //                 ->lockForUpdate()
    //                 ->first();

    //             if (!$variant || $variant->quantity < $item['qty']) {
    //                 throw new \Exception('Product out of stock');
    //             }
    //         }

    //         /* ------------------ ADDRESS ------------------ */
    //         if ($addressMode === 'existing' && $request->selected_address_id) {

    //             $address = DB::table('user_addresses')
    //                 ->where('id', $request->selected_address_id)
    //                 ->where('user_id', $userId)
    //                 ->first();

    //             if (!$address) {
    //                 throw new \Exception('Invalid address selected');
    //             }

    //             $addressId = $address->id;
    //         } else {

    //             //  Check if this is FIRST address of user
    //             $addressCount = DB::table('user_addresses')
    //                 ->where('user_id', $userId)
    //                 ->count();

    //             $addressData = [
    //                 'user_id' => $userId,
    //                 'first_name' => $request->first_name,
    //                 'last_name' => $request->last_name,
    //                 'street' => $request->street,
    //                 'city' => $request->city,
    //                 'state' => $request->state,
    //                 'zip' => $request->zip,
    //                 'country' => $request->country,
    //                 'phone' => $request->phone,
    //                 'is_default' => $addressCount === 0 ? 1 : 0, // FIRST ADDRESS DEFAULT
    //             ];

    //             $existingAddress = DB::table('user_addresses')
    //                 ->where('user_id', $userId)
    //                 ->where($addressData)
    //                 ->first();

    //             if ($existingAddress) {
    //                 $address = $existingAddress;
    //                 $addressId = $existingAddress->id;
    //             } else {
    //                 $addressId = DB::table('user_addresses')->insertGetId($addressData);
    //                 $address = (object) $addressData;
    //             }
    //         }

    //         /* ------------------ ORDER ------------------ */
    //         $orderStatus = $paymentType === 'COD' ? 'pending' : 'initiated';

    //         $orderId = DB::table('orders')->insertGetId([
    //             'user_id' => $userId,
    //             'address_id' => $addressId,
    //             'shipping_address_json' => json_encode($address), // ✅ SNAPSHOT
    //             'subtotal' => $request->subtotal,
    //             'tax' => $request->tax,
    //             'total' => $request->total,
    //             'status' => $orderStatus,
    //             'payment_method' => $paymentType,
    //         ]);

    //         /* ------------------ ORDER ITEMS ------------------ */
    //         foreach ($request->cart as $item) {
    //             DB::table('order_items')->insert([
    //                 'order_id' => $orderId,
    //                 'product_id' => $item['product_id'],
    //                 'variant_id' => $item['variant_id'],
    //                 'price' => $item['price'],
    //                 'qty' => $item['qty'],
    //             ]);
    //         }

    //         /* ------------------ COD ------------------ */
    //         if ($paymentType === 'COD') {

    //             foreach ($request->cart as $item) {
    //                 DB::table('product_variants')
    //                     ->where('id', $item['variant_id'])
    //                     ->decrement('quantity', $item['qty']);
    //             }

    //             DB::table('carts')->where('user_id', $userId)->delete();
    //             DB::commit();

    //             return response()->json([
    //                 'success' => true,
    //                 'message' => 'Order placed successfully with COD',
    //                 'order_id' => $orderId,
    //             ]);
    //         }

    //         /* ------------------ ONLINE ------------------ */
    //         $api = new Api(env('RAZORPAY_KEY'), env('RAZORPAY_SECRET'));

    //         $razorpayOrder = $api->order->create([
    //             'receipt' => 'order_' . $orderId,
    //             'amount' => (int) round($request->total * 100),
    //             'currency' => 'INR',
    //         ]);

    //         DB::table('orders')->where('id', $orderId)->update([
    //             'razorpay_order_id' => $razorpayOrder['id'],
    //         ]);

    //         DB::commit();

    //         return response()->json([
    //             'key' => env('RAZORPAY_KEY'),
    //             'amount' => (int) round($request->total * 100),
    //             'razorpay_order_id' => $razorpayOrder['id'],
    //         ]);
    //     } catch (\Exception $e) {
    //         DB::rollBack();
    //         return response()->json([
    //             'success' => false,
    //             'message' => $e->getMessage(),
    //         ], 500);
    //     }
    // }


    // public function verifyPayment(Request $request)
    // {
    //     $api = new Api(env('RAZORPAY_KEY'), env('RAZORPAY_SECRET'));

    //     try {
    //         $api->utility->verifyPaymentSignature([
    //             'razorpay_order_id' => $request->razorpay_order_id,
    //             'razorpay_payment_id' => $request->razorpay_payment_id,
    //             'razorpay_signature' => $request->razorpay_signature,
    //         ]);
    //     } catch (SignatureVerificationError $e) {
    //         return response()->json(['success' => false], 400);
    //     }

    //     DB::beginTransaction();

    //     try {

    //         $order = DB::table('orders')
    //             ->where('razorpay_order_id', $request->razorpay_order_id)
    //             ->first();

    //         DB::table('orders')
    //             ->where('id', $order->id)
    //             ->update([
    //                 'razorpay_payment_id' => $request->razorpay_payment_id,
    //                 'status' => 'paid',
    //             ]);

    //         $orderItems = DB::table('order_items')
    //             ->where('order_id', $order->id)
    //             ->get();

    //         // 🔻 Reduce stock AFTER payment success
    //         foreach ($orderItems as $item) {
    //             DB::table('product_variants')
    //                 ->where('id', $item->variant_id)
    //                 ->decrement('quantity', $item->qty);
    //         }

    //         DB::table('carts')->where('user_id', $order->user_id)->delete();

    //         DB::commit();

    //         return response()->json(['success' => true]);
    //     } catch (\Exception $e) {
    //         DB::rollBack();
    //         return response()->json(['success' => false], 500);
    //     }
    // }



    public function createOrder(Request $request)
    {


        $userId = $request->user_id;
        $paymentType = $request->payment_type ?? 'ONLINE';
        $addressMode = $request->address_mode ?? 'existing';

        DB::beginTransaction();

        try {

            /* ------------------ STOCK CHECK ------------------ */
            foreach ($request->cart as $item) {
                $variant = DB::table('product_variants')
                    ->where('id', $item['variant_id'])
                    ->lockForUpdate()
                    ->first();

                if (!$variant || $variant->quantity < $item['qty']) {
                    throw new \Exception('Product out of stock');
                }
            }

            /* ------------------ ADDRESS ------------------ */
            if ($addressMode === 'existing' && $request->selected_address_id) {

                $address = DB::table('user_addresses')
                    ->where('id', $request->selected_address_id)
                    ->where('user_id', $userId)
                    ->first();

                if (!$address) {
                    throw new \Exception('Invalid address selected');
                }

                $addressId = $address->id;
            } else {
                $addressCount = DB::table('user_addresses')
                    ->where('user_id', $userId)
                    ->count();

                $addressData = [
                    'user_id' => $userId,
                    'first_name' => $request->first_name,
                    'last_name' => $request->last_name,
                    'street' => $request->street,
                    'city' => $request->city,
                    'state' => $request->state,
                    'zip' => $request->zip,
                    'country' => $request->country,
                    'phone' => $request->phone,
                    'is_default' => $addressCount === 0 ? 1 : 0,
                ];

                $existingAddress = DB::table('user_addresses')
                    ->where('user_id', $userId)
                    ->where($addressData)
                    ->first();

                if ($existingAddress) {
                    $address = $existingAddress;
                    $addressId = $existingAddress->id;
                } else {
                    $addressId = DB::table('user_addresses')->insertGetId($addressData);
                    $address = (object) $addressData;
                }
            }

            /* ------------------ ORDER ------------------ */
            $orderStatus = $paymentType === 'COD' ? 'pending' : 'initiated';


            $orderId = DB::table('orders')->insertGetId([
                'user_id' => $userId,
                'address_id' => $addressId,
                'shipping_address_json' => json_encode($address),
                'subtotal' => $request->subtotal,
                'tax' => $request->tax,
                'cod_extra' =>  $request->cod_extra,
                'total' => $request->totalWithCOD,
                'status' => $orderStatus,
                'payment_method' => $paymentType,
            ]);

            /* ------------------ ORDER ITEMS ------------------ */
            foreach ($request->cart as $item) {
                DB::table('order_items')->insert([
                    'order_id' => $orderId,
                    'product_id' => $item['product_id'],
                    'variant_id' => $item['variant_id'],
                    'price' => $item['price'],
                    'qty' => $item['qty'],
                ]);
            }

            /* ------------------ ORDER STATUS LOG ------------------ */
            DB::table('order_status_logs')->insert([
                'order_id' => $orderId,
                'status' => 'placed',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            /* ------------------ COD ------------------ */
            if ($paymentType === 'COD') {

                foreach ($request->cart as $item) {
                    DB::table('product_variants')
                        ->where('id', $item['variant_id'])
                        ->decrement('quantity', $item['qty']);
                }

                DB::table('carts')->where('user_id', $userId)->delete();
                DB::commit();

                return response()->json([
                    'success' => true,
                    'message' => 'Order placed successfully with COD',
                    'order_id' => $orderId,
                ]);
            }

            /* ------------------ ONLINE PAYMENT ------------------ */
            $api = new Api(env('RAZORPAY_KEY'), env('RAZORPAY_SECRET'));

            $razorpayOrder = $api->order->create([
                'receipt' => 'order_' . $orderId,
                'amount' => (int) round($request->totalWithCOD * 100),
                'currency' => 'INR',
            ]);

            DB::table('orders')->where('id', $orderId)->update([
                'razorpay_order_id' => $razorpayOrder['id'],
            ]);

            DB::commit();

            return response()->json([
                'key' => env('RAZORPAY_KEY'),
                'amount' => (int) round($request->totalWithCOD * 100),
                'razorpay_order_id' => $razorpayOrder['id'],
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function verifyPayment(Request $request)
    {
        $api = new Api(env('RAZORPAY_KEY'), env('RAZORPAY_SECRET'));

        try {
            $api->utility->verifyPaymentSignature([
                'razorpay_order_id' => $request->razorpay_order_id,
                'razorpay_payment_id' => $request->razorpay_payment_id,
                'razorpay_signature' => $request->razorpay_signature,
            ]);
        } catch (SignatureVerificationError $e) {
            return response()->json(['success' => false], 400);
        }

        DB::beginTransaction();

        try {
            $order = DB::table('orders')
                ->where('razorpay_order_id', $request->razorpay_order_id)
                ->first();

            // Update order as paid
            DB::table('orders')
                ->where('id', $order->id)
                ->update([
                    'razorpay_payment_id' => $request->razorpay_payment_id,
                    'status' => 'paid',
                ]);

            $orderItems = DB::table('order_items')
                ->where('order_id', $order->id)
                ->get();

            // Reduce stock
            foreach ($orderItems as $item) {
                DB::table('product_variants')
                    ->where('id', $item->variant_id)
                    ->decrement('quantity', $item->qty);
            }

            // Clear cart
            DB::table('carts')->where('user_id', $order->user_id)->delete();

            // Add order status log
            DB::table('order_status_logs')->insert([
                'order_id' => $order->id,
                'status' => 'paid',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::commit();

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false], 500);
        }
    }



    public function userOrderCount(Request $request)
    {
        $userId = $request->user_id;

        // User
        $user = DB::table('users')
            ->where('id', $userId)
            ->first();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User not found'
            ], 404);
        }

        // Orders count
        $orderCount = DB::table('orders')
            ->where('user_id', $userId)
            ->count();

        // Default Address (latest OR first)
        $address = DB::table('user_addresses')
            ->where('user_id', $userId)
            ->where('is_default', 1) // latest address
            ->first();

        return response()->json([
            'success' => true,
            'user' => [
                'id' => $user->id,
                'name' => $user->name ?? ($user->first_name ?? 'User'),
                'email' => $user->email ?? null,
            ],
            'total_orders' => $orderCount,
            'default_address' => $address,
        ]);
    }

    public function userOrders(Request $request)
    {
        $userId = $request->user_id;

        $orders = DB::table('orders')
            ->where('user_id', $userId)
            ->orderBy('id', 'desc')
            ->get()
            ->map(function ($order) {
                return [
                    'id' => $order->id,
                    'order_no' => '#' . $order->id,
                    'date' => date('M d, Y', strtotime($order->created_at)),
                    'payment_status' => $order->status === 'paid' ? 'Paid' : 'Pending',
                    'fulfillment' => $order->status === 'delivered'
                        ? 'Delivered'
                        : 'Unfulfilled',
                    'total' => $order->total,
                ];
            });

        return response()->json([
            'success' => true,
            'orders' => $orders
        ]);
    }


    public function orderDetails(Request $request)
    {
        $orderId = $request->order_id;

        $order = Order::with('address')->find($orderId);

        if (!$order) {
            return response()->json([
                'status' => false,
                'message' => 'Order not found',
                'data' => null
            ], 404);
        }

        $items = OrderItem::with([
            'product.category',
            'product.subcategory',
            'product.subsubcategory',
            'product.images',
            'variant.size',
            'variant.color'
        ])
            ->where('order_id', $orderId)
            ->get()
            ->map(function ($item) {

                $product = $item->product;
                $variant = $item->variant;

                return [
                    'order_item_id' => $item->id,
                    'qty' => $item->qty,
                    'price' => $item->price,

                    'product' => [
                        'id' => $product->id,
                        'name' => $product->name ?? null,
                        'description' => $product->description ?? null,
                        'title' => $product->title ?? null,

                        'category_name' => optional($product->category)->name,
                        'sub_category_name' => optional($product->subcategory)->name,
                        'sub_sub_category_name' => optional($product->subsubcategory)->name,
                        'product_images' => url($item->product->image),
                        'cod_extra' => $item->cod_extra,



                        'variant' => [
                            'id' => $variant->id,
                            'size_id' => $variant->size_id,
                            'size_name' => optional($variant->size)->name,
                            'color_id' => $variant->color_id,
                            'color_name' => optional($variant->color)->name,
                            'user_price' => $variant->user_price,
                            'vendor_price' => $variant->vendor_price,
                            'discount_price' => $variant->discount_price,
                            'quantity' => $variant->quantity
                        ]
                    ]
                ];
            });

        return response()->json([
            'status' => true,
            'message' => 'Order details fetched successfully',
            'data' => [
                'order' => $order,
                'items' => $items
            ]
        ]);
    }
}
