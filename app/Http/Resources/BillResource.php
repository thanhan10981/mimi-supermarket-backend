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
    public function toArray($request): array
{
    return [
        'id' => $this->id,
        'code' => $this->code,
        'customer' => $this->customer_name,
        'phone' => $this->customer_phone,
        'service' => $this->service_name,
        'staff' => $this->staff_name,
        'total' => (int) $this->total,
        'paid' => (int) $this->paid,
        'status' => $this->status,
        'created_at' => $this->created_at?->format('d/m/Y'),
        'created_at_iso' => $this->created_at?->toISOString(),
    ];
}

}
