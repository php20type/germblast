<?php

namespace App\Services;

class InvoiceService
{
    public function generateInvoiceNo($invoiceId)
    {
        return 'INV-' . str_pad($invoiceId, 6, '0', STR_PAD_LEFT);
    }

}
