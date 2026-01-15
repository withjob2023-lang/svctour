<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AboutController extends Controller
{
    /**
     * 회사소개 페이지
     * GET /about
     */
    public function index()
    {
        return view('about');
    }
}
