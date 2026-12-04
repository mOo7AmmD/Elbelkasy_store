<?php

namespace App\Http\Controllers;

use App\apiResponse;
use App\Http\Resources\OrderResource;
use App\Models\Order;
use App\Models\Orders;
use Illuminate\Http\Request;
use App\Services\CheckoutService;
use Illuminate\Support\Facades\Validator;

class OrdersController extends Controller
{
    use apiResponse;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user_id=auth('api')->id();
        $query=Order::where("user_id",$user_id)->get();
        if($query->isEmpty()){
            return $this->apiResponse(
                null,
                "there is no Orders in DB",
                500
            );
        }
        return response()->json([
            "data"=>OrderResource::collection($query),
            "message"=>"orders is here",
            "status"=>200
        ],200);
    }

    /**
     * Store a newly created resource in storage.
     */
  public function checkout(
        Request $request,
        CheckoutService $service
    ) {

        $validate = Validator::make($request->all(), [
            'address_id' => 'required|integer|exists:addresses,id',
        ]);

        if ($validate->fails()) {
            return $this->apiResponse(
                $validate->errors(),
                'validation errors',
                422
            );
        }

        try {

            $order = $service->checkout(
                auth('api')->user(),
                $request->address_id
            );

            return $this->apiResponse(
                new OrderResource($order),
                'order created successfully',
                201
            );

        } catch (\Exception $e) {

            return $this->apiResponse(
                null,
                $e->getMessage(),
                422
            );
        }
    }
    /**
     * Display the specified resource.
     */
    public function show(string $OrderNumper)
    {
    $order = Order::where("user_id", auth('api')->id())
    ->where("order_number", $OrderNumper)
    ->with([
        'orderItem:id,order_id,product_id,product_name,price,quantity,subtotal',
        'orderItem.product:id,name,slug,price,discount_price,sku'
    ])
    ->first();
        if(! $order){
            return $this->apiResponse(
                null,
                "order not found",
                404
            );
        }
        return response()->json([
            "data"=>new OrderResource($order),
            "message"=>"data is here",
            "status"=>200
        ],200);
    }

    /**
     * Update the specified resource in storage.
     */

    public function cancele(string $order_number){
        $order=Order::where("order_number",$order_number)
        ->where("user_id",auth('api')->id())
        ->whereIn("status",[
            'pending',
            'confirmed',
            'processing',
        ])
        ->first();
        if(! $order){
            return $this->apiResponse(
                null,
                "the order has been deleverd alredy",
                404
            );
        }
        $procec=$order->update(["status"=>'cancelled']);
        return $this->apiResponse(
            null,
            "order canceld",
            200
        );
    }

    public function UpdateOrder(string $order_number, Request $request)
    {
        if(auth('api')->user()->role != "admin"){
            return $this->apiResponse(
                null,
                "u are not allowed to be here",
                403
            );
        }
        $order = Order::where("order_number", $order_number)->first();

        if (!$order) {
            return $this->apiResponse(
                null,
                "order not found",
                404
            );
        }

        $validate = Validator::make($request->all(), [
            "status" => "required|in:pending,confirmed,processing,shipped,delivered,cancelled"
        ]);

        if ($validate->fails()) {
            return $this->apiResponse(
                $validate->errors(),
                "validation errors",
                422
            );
        }

        $validated = $validate->validated();

        $currentStatus = $order->status;
        $newStatus = $validated["status"];

        $allowedTransitions = [
            "pending" => [
                "confirmed",
                "cancelled",
            ],

            "confirmed" => [
                "processing",
                "cancelled",
            ],

            "processing" => [
                "shipped",
            ],

            "shipped" => [
                "delivered",
            ],

            "delivered" => [],

            "cancelled" => [],
        ];

        if (!in_array($newStatus, $allowedTransitions[$currentStatus])) {
            return $this->apiResponse(
                null,
                "cannot change order status from {$currentStatus} to {$newStatus}",
                422
            );
        }

        $order->update([
            "status" => $newStatus
        ]);

        return $this->apiResponse(
            new OrderResource($order),
            "order status updated successfully",
            200
        );
    }
}
