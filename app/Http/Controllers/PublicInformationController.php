<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use App\Models\SiteSetting;
use Illuminate\View\View;

class PublicInformationController extends Controller
{
    public function home(): View
    {
        return view('welcome', [
            'settings' => SiteSetting::query()->get()->keyBy('key'),
            'faqs' => Faq::query()->where('is_active', true)->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function guide(): View
    {
        return view('guide', [
            'faqs' => Faq::query()->where('is_active', true)->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }
}
