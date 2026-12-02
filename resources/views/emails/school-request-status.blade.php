<h1>Status permintaan paket sekolah / School request status</h1>

<p>Halo {{ $notification->user->name }},</p>
<p>Status permintaan paket sekolah untuk <strong>{{ $notification->schoolRequest->school_name }}</strong>: <strong>{{ $statusLabel }}</strong>.</p>

<dl>
    <dt>Paket / Package</dt>
    <dd>{{ $notification->schoolRequest->product->name }}</dd>
    <dt>Tanggal kunjungan / Visit date</dt>
    <dd>{{ $notification->schoolRequest->visit_date->format('d/m/Y') }}</dd>
    <dt>Jumlah peserta / Participants</dt>
    <dd>{{ $notification->schoolRequest->participant_count }}</dd>
</dl>

<p>Masuk ke akun untuk melihat permintaan / Sign in to your account to view the request.</p>
<p>Terima kasih / Thank you,<br>The Nice Park Rumpin</p>
