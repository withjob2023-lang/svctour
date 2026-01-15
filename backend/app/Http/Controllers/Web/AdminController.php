<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Inquiry;
use App\Models\Tour;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * 관리자 대시보드
     * GET /admin
     */
    public function index()
    {
        $stats = [
            'pending_orders' => Order::where('status', 'pending')->count(),
            'pending_inquiries' => Inquiry::where('status', 'pending')->count(),
            'total_tours' => Tour::count(),
            'active_tours' => Tour::where('is_active', true)->count(),
        ];

        return view('admin.index', compact('stats'));
    }

    /**
     * 주문 관리
     * GET /admin/orders
     */
    public function orders(Request $request)
    {
        $query = Order::with(['user', 'tour', 'payment']);

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        $orders = $query->orderBy('created_at', 'desc')->paginate(20);

        return view('admin.orders', compact('orders'));
    }

    /**
     * 주문 상세
     * GET /admin/orders/{id}
     */
    public function orderDetail(string $id)
    {
        $order = Order::with(['user', 'tour', 'payment'])->findOrFail($id);

        return view('admin.order-detail', compact('order'));
    }

    /**
     * 주문 상태 업데이트
     * POST /admin/orders/{id}/status
     */
    public function updateOrderStatus(Request $request, string $id)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,paid,confirmed,canceled,refunded',
            'cancel_reason' => 'nullable|string|max:1000',
        ]);

        $order = Order::findOrFail($id);
        $order->update([
            'status' => $validated['status'],
            'cancel_reason' => $validated['cancel_reason'] ?? null,
        ]);

        return redirect()->route('admin.orders.show', $id)
            ->with('success', '주문 상태가 업데이트되었습니다.');
    }

    /**
     * 문의 관리
     * GET /admin/inquiries
     */
    public function inquiries(Request $request)
    {
        $query = Inquiry::with('answeredBy');

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        $inquiries = $query->orderBy('created_at', 'desc')->paginate(20);

        return view('admin.inquiries', compact('inquiries'));
    }

    /**
     * 문의 상세
     * GET /admin/inquiries/{id}
     */
    public function inquiryDetail(string $id)
    {
        $inquiry = Inquiry::with('answeredBy')->findOrFail($id);

        return view('admin.inquiry-detail', compact('inquiry'));
    }

    /**
     * 문의 상태 업데이트
     * POST /admin/inquiries/{id}/status
     */
    public function updateInquiryStatus(Request $request, string $id)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,answered',
            'admin_notes' => 'nullable|string|max:5000',
        ]);

        $inquiry = Inquiry::findOrFail($id);
        $inquiry->update([
            'status' => $validated['status'],
            'admin_notes' => $validated['admin_notes'] ?? null,
            'answered_by' => $validated['status'] === 'answered' ? auth()->id() : null,
            'answered_at' => $validated['status'] === 'answered' ? now() : null,
        ]);

        return redirect()->route('admin.inquiries.show', $id)
            ->with('success', '문의 상태가 업데이트되었습니다.');
    }

    /**
     * 투어 관리
     * GET /admin/tours
     */
    public function tours()
    {
        $tours = Tour::orderBy('created_at', 'desc')->paginate(20);

        return view('admin.tours', compact('tours'));
    }

    /**
     * 투어 생성 폼
     * GET /admin/tours/create
     */
    public function createTour()
    {
        return view('admin.tour-form');
    }

    /**
     * 투어 저장
     * POST /admin/tours
     */
    public function storeTour(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'category' => 'required|in:general,k-culture,vip',
            'price' => 'required|numeric|min:0',
            'duration' => 'required|string|max:50',
            'location' => 'required|string|max:255',
            'image_url' => 'nullable|url',
            'max_participants' => 'nullable|integer|min:1',
            'available_dates' => 'nullable|array',
            'is_active' => 'boolean',
        ]);

        Tour::create($validated);

        return redirect()->route('admin.tours')
            ->with('success', '투어가 생성되었습니다.');
    }

    /**
     * 투어 수정 폼
     * GET /admin/tours/{id}/edit
     */
    public function editTour(string $id)
    {
        $tour = Tour::findOrFail($id);

        return view('admin.tour-form', compact('tour'));
    }

    /**
     * 투어 업데이트
     * PUT /admin/tours/{id}
     */
    public function updateTour(Request $request, string $id)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'category' => 'required|in:general,k-culture,vip',
            'price' => 'required|numeric|min:0',
            'duration' => 'required|string|max:50',
            'location' => 'required|string|max:255',
            'image_url' => 'nullable|url',
            'max_participants' => 'nullable|integer|min:1',
            'available_dates' => 'nullable|array',
            'is_active' => 'boolean',
        ]);

        $tour = Tour::findOrFail($id);
        $tour->update($validated);

        return redirect()->route('admin.tours')
            ->with('success', '투어가 업데이트되었습니다.');
    }
}
