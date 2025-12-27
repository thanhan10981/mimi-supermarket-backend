<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;


class ProductController extends Controller
{
    // Danh sách + tìm kiếm + filter
    public function index(Request $request)
    {
        $query = Product::with([
            'category:id,code,name,type',
            'supplier:id,name,phone,email',
            'primaryImage:id,product_id,path,is_primary'
        ]);

        // Search keyword
        if ($request->filled('keyword')) {
            $keyword = $request->keyword;
            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                  ->orWhere('code', 'like', "%{$keyword}%");
            });
        }

        // Filter status theo FE
        // IN_STOCK / OUT_OF_STOCK / LOW_STOCK
        if ($request->filled('status')) {
            if ($request->status === 'OUT_OF_STOCK') {
                $query->where('stock', '<=', 0);
            } elseif ($request->status === 'IN_STOCK') {
                $query->where('stock', '>', 0);
            } elseif ($request->status === 'LOW_STOCK') {
                // tuỳ bạn định nghĩa, ví dụ <= 5
                $query->whereBetween('stock', [1, 5]);
            }
        }

        // Filter category
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Filter supplier
        if ($request->filled('supplier_id')) {
            $query->where('supplier_id', $request->supplier_id);
        }

        // Filter price range
        if ($request->filled('min_price')) {
            $query->where('price', '>=', (float)$request->min_price);
        }
        if ($request->filled('max_price')) {
            $query->where('price', '<=', (float)$request->max_price);
        }

        // Filter created_at range (FE dùng RangePicker)
        if ($request->filled('created_from')) {
            $query->whereDate('created_at', '>=', $request->created_from);
        }
        if ($request->filled('created_to')) {
            $query->whereDate('created_at', '<=', $request->created_to);
        }

        return response()->json(
            $query->orderBy('created_at', 'desc')->paginate($request->per_page)
        );
    }

public function checkAndReserve(Request $request)
{
    $request->validate([
        'items' => 'required|array|min:1',
        'items.*.product_id' => 'required|integer|exists:products,id',
        'items.*.quantity' => 'required|integer|min:1',
    ]);

    try {
        DB::transaction(function () use ($request) {
            foreach ($request->items as $item) {
                $product = Product::lockForUpdate()->find($item['product_id']);

                if ($product->stock < $item['quantity']) {
                    throw new \Exception(
                        "Sản phẩm {$product->name} chỉ còn {$product->stock}"
                    );
                }

                $product->decrement('stock', $item['quantity']);
            }
        });

        return response()->json([
            'message' => 'OK'
        ], 200);

    } catch (\Exception $e) {
        return response()->json([
            'errors' => [
                'stock' => [$e->getMessage()]
            ]
        ], 422);
    }
}
    // Tạo sản phẩm
    public function store(Request $request)
{
  $data = $request->validate([
    'code' => 'nullable|string',
    'name' => 'required',
    'category_id' => 'nullable|exists:categories,id',
    'supplier_id' => 'nullable|exists:suppliers,id',
    'price' => 'required|numeric|min:0',
    'cost_price' => 'required|numeric|min:0',
    'stock' => 'required|integer|min:0',
    'expired_at' => 'nullable|date',
  ]);

  for ($i=0; $i<3; $i++) {
    if (empty($data['code'])) $data['code'] = $this->generateNextCode();

    try {
      $product = Product::create($data);
      return response()->json($product->load('category:id,code,name,type','supplier:id,name','primaryImage:id,product_id,path,is_primary'), 201);
    } catch (QueryException $e) {
      // 1062 = duplicate key
      if (($e->errorInfo[1] ?? null) == 1062) {
        $data['code'] = null; // reset để generate lại vòng sau
        continue;
      }
      throw $e;
    }
  }

  return response()->json(['message' => 'Không thể tạo mã hàng, thử lại'], 409);
}


    // Chi tiết
    public function show($id)
    {
        return response()->json(
            Product::with([
                'category:id,code,name,type',
                'supplier:id,name,phone,email,address',
                'images:id,product_id,path,is_primary'
            ])->findOrFail($id)
        );
    }

    // Cập nhật
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $data = $request->validate([
            'name' => 'required',

            // ✅ đổi category_code -> category_id
            'category_id' => 'nullable|exists:categories,id',

            // ✅ thêm supplier_id
            'supplier_id' => 'nullable|exists:suppliers,id',

            'price' => 'numeric|min:0',
            'cost_price' => 'numeric|min:0',
            'stock' => 'integer|min:0',
            'expired_at' => 'nullable|date',
        ]);

        $product->update($data);

        return response()->json(
            $product->load('category:id,code,name,type', 'supplier:id,name', 'primaryImage:id,product_id,path,is_primary')
        );
    }

    // Xóa
    public function destroy($id)
    {
        Product::findOrFail($id)->delete();

        return response()->json([
            'message' => 'Deleted successfully'
        ]);
    }

    // lấy mã hàng kế tiếp
    public function nextCode()
    {
        return response()->json([
            'code' => $this->generateNextCode()
        ]);
    }

    private function generateNextCode(): string
    {
        $maxNumber = Product::withTrashed()
            ->selectRaw("MAX(CAST(SUBSTRING(code, 3) AS UNSIGNED)) as max_num")
            ->where('code', 'like', 'SP%')
            ->value('max_num');

        $next = ((int) $maxNumber) + 1;

        return 'SP' . str_pad((string) $next, 3, '0', STR_PAD_LEFT);
    }



}
