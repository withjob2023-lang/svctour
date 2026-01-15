<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Tour;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    /**
     * 내 주문 목록
     * GET /api/orders
     */
    public function index(Request $request)
    {
        $orders = $request->user()
            ->orders()
            ->with(['tour', 'payment'])
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'data' => $orders,
        ]);
    }

    /**
     * 주문 생성
     * POST /api/orders
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'tour_id' => 'required|exists:tours,id',
            'quantity' => 'required|integer|min:1',
            'tour_date' => 'required|date|after_or_equal:today',
        ]);

        DB::beginTransaction();
        try {
            $tour = Tour::active()->findOrFail($validated['tour_id']);

            // 주문 생성
            $order = Order::create([
                'order_number' => Order::generateOrderNumber(),
                'user_id' => $request->user()->id,
                'tour_id' => $tour->id,
                'quantity' => $validated['quantity'],
                'unit_price' => $tour->price,
                'total_price' => $tour->price * $validated['quantity'],
                'tour_date' => $validated['tour_date'],
                'status' => 'pending',
            ]);

            DB::commit();

            return response()->json([
                'message' => '주문이 생성되었습니다.',
                'data' => $order->load('tour'),
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => '주문 생성에 실패했습니다.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * 주문 상세
     * GET /api/orders/{id}
     */
    public function show(Request $request, string $id)
    {
        $order = $request->user()
            ->orders()
            ->with(['tour', 'payment'])
            ->findOrFail($id);

        return response()->json([
            'data' => $order,
        ]);
    }
}
