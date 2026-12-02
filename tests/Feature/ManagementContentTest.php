<?php

use App\Models\Faq;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('allows admins to update public information and manage visible FAQs', function () {
    $admin = User::factory()->create(['role' => 'admin']);

    $this->actingAs($admin)->put(route('management.content.settings.update'), [
        'operating_hours' => 'Setiap hari 9:00–18:00', 'operating_hours_en' => 'Daily 9:00 AM–6:00 PM',
        'location' => 'Alamat taman terverifikasi', 'location_en' => 'Verified park address',
        'contact' => '021-123456', 'contact_en' => '021-123456',
    ])->assertRedirect()->assertSessionHas('saved', 'information');

    $this->actingAs($admin)->post(route('management.content.faqs.store'), [
        'question' => 'Bagaimana memesan?', 'question_en' => 'How do I order?',
        'answer' => 'Gunakan katalog.', 'answer_en' => 'Use the catalog.', 'sort_order' => 2, 'is_active' => 1,
    ])->assertRedirect();

    $faq = Faq::query()->sole();
    $this->actingAs($admin)->post(route('management.content.faqs.store'), [
        'question' => 'Kapan taman buka?', 'question_en' => 'When is the park open?',
        'answer' => 'Periksa jam operasional.', 'answer_en' => 'Check the opening hours.', 'sort_order' => 1, 'is_active' => 1,
    ])->assertRedirect();
    $this->actingAs($admin)->post(route('management.content.faqs.store'), [
        'question' => 'FAQ internal', 'question_en' => 'Internal FAQ',
        'answer' => 'Tidak ditampilkan.', 'answer_en' => 'Not shown.', 'sort_order' => 0, 'is_active' => 0,
    ])->assertRedirect();
    $this->actingAs($admin)->put(route('management.content.faqs.update', $faq), [
        'question' => 'Bagaimana memesan tiket?', 'question_en' => 'How do I book tickets?',
        'answer' => 'Gunakan katalog.', 'answer_en' => 'Use the catalog.', 'sort_order' => 0, 'is_active' => 1,
    ])->assertRedirect();

    $home = $this->get(route('home'))->assertOk()->assertSee('Alamat taman terverifikasi')->assertSee('Verified park address')
        ->assertSee('Bagaimana memesan tiket?')->assertSee('How do I book tickets?')->assertDontSee('Internal FAQ');
    expect(strpos($home->getContent(), 'Bagaimana memesan tiket?'))->toBeLessThan(strpos($home->getContent(), 'Kapan taman buka?'));
    $this->get(route('guide'))->assertOk()->assertSee('Gunakan katalog.')->assertSee('Use the catalog.')
        ->assertSee('How do I book tickets?')->assertDontSee('Internal FAQ');
    $this->actingAs($admin)->delete(route('management.content.faqs.destroy', $faq))->assertRedirect();
    $this->get(route('guide'))->assertDontSee('How do I book tickets?');
});

it('escapes managed FAQ text on public pages', function () {
    Faq::query()->create([
        'question' => '<script>alert(1)</script>', 'question_en' => '<script>alert(1)</script>',
        'answer' => 'Safe answer', 'answer_en' => 'Safe answer', 'sort_order' => 0, 'is_active' => true,
    ]);

    $this->get(route('guide'))->assertOk()->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
        ->assertDontSee('<script>alert(1)</script>', false);
});

it('denies content management to non-admins and validates required setting data', function () {
    $staff = User::factory()->create(['role' => 'petugas']);
    $this->actingAs($staff)->get(route('management.content.index'))->assertForbidden();
    $this->actingAs(User::factory()->create(['role' => 'admin']))
        ->put(route('management.content.settings.update'), [
            'operating_hours' => '', 'operating_hours_en' => '', 'location' => '', 'location_en' => '', 'contact' => '', 'contact_en' => '',
        ])->assertSessionHasErrors(['operating_hours', 'operating_hours_en', 'location', 'location_en', 'contact', 'contact_en']);
});
