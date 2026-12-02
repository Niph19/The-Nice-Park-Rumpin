<h1>Pembaruan pesanan / Order update</h1>

<p>Halo {{ $notification->user->name }},</p>
<p>Status pesanan <strong>{{ $notification->order->booking_code }}</strong> sekarang: <strong>{{ $statusLabel }}</strong>.</p>

<dl>
    <dt>Produk / Product</dt>
    <dd>{{ $notification->order->product->name }}</dd>
    <dt>Tanggal kunjungan / Visit date</dt>
    <dd>{{ $notification->order->dailyQuota->visit_date->format('d/m/Y') }}</dd>
    <dt>Jumlah orang / Visitors</dt>
    <dd>{{ $notification->order->quantity }}</dd>
</dl>

@if ($includesTicket)
    <p>E-ticket PNG terlampir. Tunjukkan QR di pintu masuk.</p>
    <p>Your e-ticket PNG is attached. Show its QR code at the entrance.</p>
@endif

<p>Terima kasih / Thank you,<br>The Nice Park Rumpin</p>
