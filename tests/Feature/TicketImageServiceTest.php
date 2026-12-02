<?php

use App\Models\DailyQuota;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Services\TicketImageService;

it('renders a downloadable PNG ticket containing a QR code and order details', function () {
    $order = new Order([
        'booking_code' => 'TNP-IMAGE-BOOKING',
        'quantity' => 2,
        'status' => 'dibayar',
    ]);
    $order->setRelation('user', new User(['name' => 'Ayu Pengunjung']));
    $order->setRelation('product', new Product(['name' => 'Tiket Umum']));
    $order->setRelation('dailyQuota', new DailyQuota(['visit_date' => '2027-03-01']));

    $png = app(TicketImageService::class)->generate($order, 'unique-ticket-token');
    $image = getimagesizefromstring($png);

    expect(substr($png, 0, 8))->toBe("\x89PNG\r\n\x1a\n")
        ->and($image['mime'])->toBe('image/png')
        ->and($image[0])->toBe(1000)
        ->and($image[1])->toBe(1600);
});

it('rejects an empty token instead of generating a non-verifiable QR code', function () {
    $order = new Order(['status' => 'dibayar']);

    expect(fn () => app(TicketImageService::class)->generate($order, ''))
        ->toThrow(InvalidArgumentException::class);
});

it('does not generate a ticket image for an unpaid or expired order', function () {
    $order = new Order(['status' => 'kedaluwarsa']);

    expect(fn () => app(TicketImageService::class)->generate($order, 'unique-ticket-token'))
        ->toThrow(DomainException::class);
});

it('expands the image to keep long unbroken ticket details visible', function () {
    $order = new Order([
        'booking_code' => 'TNP-IMAGE-BOOKING',
        'quantity' => 2,
        'status' => 'dibayar',
    ]);
    $order->setRelation('user', new User(['name' => 'Ayu Pengunjung']));
    $order->setRelation('product', new Product(['name' => 'Tiket Umum']));
    $order->setRelation('dailyQuota', new DailyQuota(['visit_date' => '2027-03-01']));

    $png = app(TicketImageService::class)->generate($order, 'unique-ticket-token', str_repeat('A', 1200));
    $image = getimagesizefromstring($png);

    expect($image[1])->toBeGreaterThan(1600);
});
