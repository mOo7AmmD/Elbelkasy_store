<?php
namespace App\Services;

class CheckoutService
{
    public function checkout($user, $addressId)
    {
        // 1. Get Address
        // 2. Get Cart
        // 3. Validate Cart
        // 4. Calculate total
        // 5. Create Order
        // 6. Create Order Items
        // 7. Update stock
        // 8. Clear Cart

        // return $order;
    }

    private function getAddress($user, $addressId)
    {
        
    }

    private function getCart($user)
    {
    }

    private function validateStock($cart)
    {
    }

    private function calculateTotal($cart)
    {
    }

    private function createOrder($user, $address, $total)
    {
    }

    private function createOrderItems($order, $cart)
    {
    }

    private function clearCart($cart)
    {
    }
}
