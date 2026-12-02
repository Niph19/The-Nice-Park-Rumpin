<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use App\Models\Product;
use App\Models\SiteSetting;
use Illuminate\View\View;

class PublicInformationController extends Controller
{
    public function home(): View
    {
        return view('welcome', [
            'settings' => SiteSetting::query()->get()->keyBy('key'),
            'faqs' => Faq::query()->where('is_active', true)->orderBy('sort_order')->orderBy('id')->get(),
            'products' => Product::query()->where('is_active', true)->orderByRaw("CASE category WHEN 'tiket_umum' THEN 0 WHEN 'paket_rombongan' THEN 1 ELSE 2 END")->orderBy('name')->get(),
        ]);
    }

    public function guide(): View
    {
        return view('guide', [
            'faqs' => Faq::query()->where('is_active', true)->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }
}
