<?php

namespace App\Services;

class OrderService
{
    public function generateOrderNo($serviceId)
    {
        return 'ORD-' . str_pad($serviceId, 6, '0', STR_PAD_LEFT);
    }
}
