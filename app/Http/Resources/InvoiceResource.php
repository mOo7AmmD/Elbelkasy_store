<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class InvoiceResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'=> $this->id,
            'number'   => $this->number,
            'order_id' => $this->order_id,
            'status'   => $this->status,
            'customer' => [
                'name'    => $this->customer_name,
                'phone'   => $this->customer_phone,
                'email'   => $this->customer_email,
                'address' => $this->customer_address,
            ],
            'issued_at'  => $this->issued_at?->toDateString(),
            'due_at'     => $this->due_at?->toDateString(),
            'subtotal'   => $this->subtotal,
            'discount'   => $this->discount,
            'tax_rate'   => $this->tax_rate,
            'tax_amount' => $this->tax_amount,
            'shipping'   => $this->shipping,
            'total'      => $this->total,
            'notes'      => $this->notes,
            'items'      => InvoiceItemResource::collection($this->whenLoaded('items')),
            'pdf_url'      => url("/api/invoices/{$this->id}/pdf"),
            'download_url' => url("/api/invoices/{$this->id}/download"),
            'created_at' => $this->created_at,
        ];
    }
}
