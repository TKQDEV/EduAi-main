<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Services\Frontend\HomeService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __construct(private readonly HomeService $home) {}

    public function __invoke(Request $request): View
    {
        return view('frontend.home', $this->home->pageData($request->user()));
    }
}
