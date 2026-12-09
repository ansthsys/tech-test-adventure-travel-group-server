<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOrderRequest;
use App\Http\Requests\UpdateOrderRequest;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Exception\BadRequestException;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->query("search");
        $startDate = $request->query("startDate");
        $endDate = $request->query("endDate");

        $orders = Order::with('items')
            ->when($search, function ($builder) use ($search) {
                return $builder->where(DB::raw('LOWER(customer_name)'), 'like', "%" . Str::lower($search) . "%");
            })
            ->when($startDate, function ($builder) use ($startDate) {
                return $builder->whereDate('created_at', ">=", $startDate);
            })
            ->when($endDate, function ($builder) use ($endDate) {
                return $builder->whereDate('created_at', "<=", $endDate);
            })
            ->get();

        return response([
            "message" => "Get all order history",
            "data" => $orders,
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreOrderRequest $request)
    {
        try {
            DB::beginTransaction();

            $items = collect($request->items);

            $products = Product::query()
                ->with('category')
                ->whereIn('id', $items->map(fn($item) => $item["product_id"]))
                ->lockForUpdate()
                ->get();

            $mapItemProduct = $items->flatMap(function ($item) use ($products) {
                return $products
                    ->map(function ($product) use ($item) {
                        if ($item['product_id'] === $product->id) {
                            return [
                                "order_item" => $item,
                                "product" => $product->toArray()
                            ];
                        }
                    })
                    ->filter(fn($item) => $item !== null);
            });

            if ($mapItemProduct->some(fn($i) => $i['product']['stock'] < $i['order_item']['quantity'])) {
                throw new BadRequestException('Item out of stock');
            }

            $total_quantity = $items->sum('quantity');
            $total_price = $mapItemProduct->reduce(function ($carry, $i) {
                return $carry + ($i['product']['price'] * $i['order_item']['quantity']);
            }, 0);

            $createdOrder = Order::create([
                "customer_name" => $request->customer_name,
                "total_quantity" => $total_quantity,
                "total_price" => $total_price
            ]);

            DB::table('order_items')
                ->insert(
                    $mapItemProduct
                        ->map(function ($i) use ($createdOrder) {
                            return [
                                "order_id" => $createdOrder->id,
                                "product_name" => $i['product']['name'],
                                "product_category" => $i['product']['category']['name'] ?? null,
                                "product_price" => $i['product']['price'],
                                "product_description" => $i['product']['description'],
                                "product_image_url" => $i['product']['image_url'],
                                "quantity" => $i['order_item']['quantity'],
                                "total_price" => $i['product']['price'] * $i['order_item']['quantity'],
                                "created_at" => now(),
                                "updated_at" => now(),
                            ];
                        })->toArray()
                );

            Product::upsert(
                $mapItemProduct
                    ->map(function ($i) {
                        return [
                            "id" => $i['product']['id'],
                            "category_id" => $i['product']['category_id'],
                            "stock" => $i['product']['stock'] - $i['order_item']['quantity'],
                            "name" => $i['product']['name'],
                            "price" => $i['product']['price'],
                            "description" => $i['product']['description'],
                            "image_url" => $i['product']['image_url'],
                        ];
                    })
                    ->toArray(),
                ['id'],
                ['stock']
            );

            DB::commit();

            return response([
                "message" => "Order created",
                "data" => $createdOrder->load('items')
            ], 201);
        } catch (\Throwable $th) {
            DB::rollBack();

            return response([
                "message" => $th->getMessage(),
            ], 400);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Order $order)
    {
        return response([
            "message" => "Get order",
            "data" => $order->load('items')
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateOrderRequest $request, Order $order)
    {
        // Unused
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Order $order)
    {
        // Unused
    }
}
