<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class WartaController extends Controller
{
    public function index(): View
    {
        return view('public.warta.index');
    }
}
