<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BillResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
   public function toArray($request)
{
    return [
        'id' => $this->id,
        'code' => $this->code,
        'customer' => $this->customer_name,
        'phone' => $this->customer_phone,
        'staff' => $this->staff_name,
        'total' => $this->total,
        'paid' => $this->paid,
        'status' => $this->status,
        'created_at' => $this->created_at->format('d/m/Y'),

        'items' => $this->items->map(fn ($i) => [
            'id' => $i->id,
            'product_name' => $i->product_name,
            'price' => $i->price,
            'quantity' => $i->quantity,
            'subtotal' => $i->subtotal,
        ]),
    ];
}


}
