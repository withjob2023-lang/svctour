<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Tour;
use Illuminate\Http\Request;

class TourController extends Controller
{
    /**
     * 투어 목록 조회
     * GET /api/tours?category=k-culture
     */
    public function index(Request $request)
    {
        $query = Tour::active();

        // 카테고리 필터
        if ($request->has('category')) {
            $category = $request->query('category');
            if (in_array($category, ['general', 'k-culture', 'vip'])) {
                $query->byCategory($category);
            }
        }

        $tours = $query->orderBy('created_at', 'desc')->get();

        return response()->json([
            'data' => $tours,
        ]);
    }

    /**
     * 투어 상세 조회
     * GET /api/tours/{id}
     */
    public function show(string $id)
    {
        $tour = Tour::active()->findOrFail($id);

        return response()->json([
            'data' => $tour,
        ]);
    }
}
