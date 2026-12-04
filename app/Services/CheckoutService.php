<?php

namespace App\Services;

use App\Models\Address;
use App\Models\Cart_items;
use App\Models\Order;
use App\Models\OrderItems;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class CheckoutService
{
    public function checkout($user, $addressId)
    {
        return DB::transaction(function () use ($user, $addressId) {

            // 1. Get Address
            $address = $this->getAddress($user, $addressId);

            if (!$address) {
                throw new \Exception('Address not found');
            }

            // 2. Get Cart
            $cart = $this->getCart($user);

            if ($cart->isEmpty()) {
                throw new \Exception('Cart is empty');
            }

            // 3. Validate stock + lock products
            $products = $this->validateStock($cart);

            // 4. Calculate total
            $total = 0;

            foreach ($cart as $cartItem) {

                $product = $products[$cartItem->product_id];

                $price = $product->discount_price ?? $product->price;

                $subtotal = $price * $cartItem->quantity;

                $total += $subtotal;
            }

            // 5. Create Order
            $order = Order::create([
                'user_id' => $user->id,
                'order_number' => 'ORD-' . now()->format('YmdHis') . '-' . uniqid(),
                'status' => 'pending',
                'address_id' => $address->id,
                'payment_status' => 'pending',
                'total' => $total,
                'payment_method' => 'cash',
                'shipping_address' => [
                    'name' => $address->name,
                    'phone' => $address->phone,
                    'city' => $address->city,
                    'area' => $address->area,
                    'street' => $address->street,
                    'building' => $address->building,
                    'floor' => $address->floor,
                    'apartment' => $address->apartment,
                ],
            ]);

            // 6. Create Order Items + decrease stock
            foreach ($cart as $cartItem) {

                $product = $products[$cartItem->product_id];

                $price = $product->discount_price ?? $product->price;

                $subtotal = $price * $cartItem->quantity;

                OrderItems::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'price' => $price,
                    'quantity' => $cartItem->quantity,
                    'subtotal' => $subtotal,
                ]);

                // decrease stock
                $product->decrement(
                    'stock',
                    $cartItem->quantity
                );
            }

            // 7. Delete cart
            Cart_items::where('user_id', $user->id)->delete();

            return $order;
        });
    }


    private function getAddress($user, $addressId)
    {
        return Address::where('user_id', $user->id)
            ->where('id', $addressId)
            ->first();
    }


    private function getCart($user)
    {
        return Cart_items::where('user_id', $user->id)
            ->with('product')
            ->get();
    }


    private function validateStock($cart)
    {
        $products = [];

        foreach ($cart as $cartItem) {

            // إعادة جلب المنتج مع lock
            $product = Product::where('id', $cartItem->product_id)
                ->lockForUpdate()
                ->first();

            if (!$product) {
                throw new \Exception(
                    "Product {$cartItem->product_id} not found"
                );
            }

            if ($product->stock < $cartItem->quantity) {
                throw new \Exception(
                    "Not enough stock for product try again latter : {$product->name}"
                );
            }

            $products[$product->id] = $product;
        }

        return $products;
    }
}
