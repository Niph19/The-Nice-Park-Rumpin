<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ManagementContentController extends Controller
{
    public function index(): View
    {
        return view('management.content.index', [
            'settings' => SiteSetting::query()->get()->keyBy('key'),
            'faqs' => Faq::query()->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $settings = $request->validate([
            'operating_hours' => ['required', 'string', 'max:1000'],
            'operating_hours_en' => ['required', 'string', 'max:1000'],
            'location' => ['required', 'string', 'max:1000'],
            'location_en' => ['required', 'string', 'max:1000'],
            'contact' => ['required', 'string', 'max:1000'],
            'contact_en' => ['required', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($settings): void {
            foreach (['operating_hours', 'location', 'contact'] as $key) {
                SiteSetting::query()->updateOrCreate(
                    ['key' => $key],
                    ['value' => $settings[$key], 'value_en' => $settings[$key.'_en']],
                );
            }
        });

        return back()->with('saved', 'information');
    }

    public function storeFaq(Request $request): RedirectResponse
    {
        Faq::query()->create($request->validate([
            'question' => ['required', 'string', 'max:255'],
            'question_en' => ['required', 'string', 'max:255'],
            'answer' => ['required', 'string', 'max:10000'],
            'answer_en' => ['required', 'string', 'max:10000'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:65535'],
            'is_active' => ['required', 'boolean'],
        ]));

        return back()->with('saved', 'faq');
    }

    public function updateFaq(Request $request, Faq $faq): RedirectResponse
    {
        $faq->update($request->validate([
            'question' => ['required', 'string', 'max:255'],
            'question_en' => ['required', 'string', 'max:255'],
            'answer' => ['required', 'string', 'max:10000'],
            'answer_en' => ['required', 'string', 'max:10000'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:65535'],
            'is_active' => ['required', 'boolean'],
        ]));

        return back()->with('saved', 'faq');
    }

    public function destroyFaq(Faq $faq): RedirectResponse
    {
        $faq->delete();

        return back()->with('saved', 'faq');
    }
}
