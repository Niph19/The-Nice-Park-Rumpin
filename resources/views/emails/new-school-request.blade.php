<h1>Permintaan paket sekolah baru / New school package request</h1>

<p>Halo {{ $notification->user->name }},</p>
<p>Ada permintaan paket sekolah baru dari <strong>{{ $notification->schoolRequest->school_name }}</strong>.</p>
<p>A new school package request has been submitted by <strong>{{ $notification->schoolRequest->school_name }}</strong>.</p>

<dl>
    <dt>Paket / Package</dt>
    <dd>{{ $notification->schoolRequest->product->name }}</dd>
    <dt>Tanggal kunjungan / Visit date</dt>
    <dd>{{ $notification->schoolRequest->visit_date->format('d/m/Y') }}</dd>
    <dt>Jumlah peserta / Participants</dt>
    <dd>{{ $notification->schoolRequest->participant_count }}</dd>
</dl>

<p><a href="{{ route('management.school-requests.show', $notification->schoolRequest) }}">Tinjau permintaan / Review request</a></p>
<p>Terima kasih / Thank you,<br>The Nice Park Rumpin</p>
