<?php

namespace App\Observers;

use App\Models\Product;
use App\Models\InventoryLog;

class ProductObserver
{
    public function created(Product $product)
    {
        if ($product->stock > 0) {
            InventoryLog::create([
                'product_id' => $product->id,
                'type' => 'import',
                'quantity' => $product->stock,
                'note' => 'Nhập hàng (tạo sản phẩm)',
            ]);
        }
    }

    public function updated(Product $product)
    {
        if (!$product->isDirty('stock')) return;

        $old = $product->getOriginal('stock');
        $new = $product->stock;
        $diff = $new - $old;

        if ($diff === 0) return;

        InventoryLog::create([
            'product_id' => $product->id,
            'type' => 'adjust',
            'quantity' => $diff,
            'note' => $diff > 0
                ? 'Nhập thêm hàng (cập nhật)'
                : 'Giảm tồn kho (cập nhật)',
        ]);
    }
}
