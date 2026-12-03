<?php

namespace Database\Seeders;

use App\Models\DailyQuota;
use App\Models\ETicket;
use App\Models\Faq;
use App\Models\Holiday;
use App\Models\Notification;
use App\Models\Order;
use App\Models\Product;
use App\Models\SchoolRequest;
use App\Models\SiteSetting;
use App\Models\User;
use DateTimeImmutable;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use LogicException;

class DemoParkDataSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed related demo records without dispatching emails or payment callbacks.
     */
    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            throw new LogicException('Demo data can only be seeded in local or testing environments.');
        }

        $admin = User::query()->where('email', 'test@example.com')->firstOrFail();
        $petugas = User::query()->where('email', 'petugas@example.test')->firstOrFail();
        $visitorA = User::query()->where('email', 'pengunjung@example.test')->firstOrFail();
        $visitorB = User::query()->where('email', 'pengunjung2@example.test')->firstOrFail();

        $generalTicket = Product::query()->where('category', 'tiket_umum')->firstOrFail();
        $groupPackage = Product::query()->where('category', 'paket_rombongan')->firstOrFail();
        $schoolPackage = Product::query()->where('category', 'paket_sekolah')->firstOrFail();

        $quotaRows = [
            '2026-11-20' => ['quota' => 100, 'booked' => 10, 'is_closed' => false, 'close_reason' => null],
            '2026-11-21' => ['quota' => 100, 'booked' => 0, 'is_closed' => false, 'close_reason' => null],
            '2027-01-15' => ['quota' => 100, 'booked' => 2, 'is_closed' => false, 'close_reason' => null],
            '2027-01-16' => ['quota' => 100, 'booked' => 1, 'is_closed' => false, 'close_reason' => null],
            '2027-01-17' => ['quota' => 100, 'booked' => 30, 'is_closed' => false, 'close_reason' => null],
            '2027-01-18' => ['quota' => 100, 'booked' => 0, 'is_closed' => false, 'close_reason' => null],
            '2027-01-19' => ['quota' => 100, 'booked' => 0, 'is_closed' => false, 'close_reason' => null],
            '2027-01-20' => [
                'quota' => 0,
                'booked' => 0,
                'is_closed' => true,
                'close_reason' => 'Penutupan operasional (data demo).',
            ],
        ];

        foreach ($quotaRows as $visitDate => $quota) {
            $dailyQuota = DailyQuota::query()->firstOrCreate(
                ['visit_date' => $visitDate],
                [
                    'quota' => $quota['quota'],
                    'is_closed' => $quota['is_closed'],
                    'close_reason' => $quota['close_reason'],
                ],
            );

            if ($dailyQuota->wasRecentlyCreated) {
                DB::table('daily_quotas')
                    ->where('id', $dailyQuota->getKey())
                    ->update(['booked' => $quota['booked']]);
            }
        }

        $calendarStart = new DateTimeImmutable(today()->startOfMonth()->toDateString());
        $calendarEnd = $calendarStart->modify('+2 months')->modify('-1 day');

        for ($visitDate = $calendarStart; $visitDate <= $calendarEnd; $visitDate = $visitDate->modify('+1 day')) {
            DailyQuota::query()->firstOrCreate(
                ['visit_date' => $visitDate->format('Y-m-d')],
                ['quota' => 100, 'is_closed' => false, 'close_reason' => null],
            );
        }

        $quotas = DailyQuota::query()
            ->whereIn('visit_date', array_keys($quotaRows))
            ->get()
            ->keyBy(fn (DailyQuota $quota): string => (string) $quota->getRawOriginal('visit_date'));

        foreach ([
            '2026-12-25' => 'Hari Raya Natal',
            '2027-01-01' => 'Tahun Baru',
        ] as $holidayDate => $name) {
            Holiday::query()->updateOrCreate(
                ['holiday_date' => $holidayDate],
                ['name' => $name],
            );
        }

        foreach ([
            'operating_hours' => [
                'value' => 'Jadwal operasional belum dikonfirmasi. Hubungi pengelola sebelum berkunjung.',
                'value_en' => 'Operating hours have not been confirmed. Contact the park before visiting.',
            ],
            'location' => [
                'value' => 'Rumpin, Kabupaten Bogor. Alamat lengkap belum dikonfirmasi.',
                'value_en' => 'Rumpin, Bogor Regency. The full address has not been confirmed.',
            ],
            'contact' => [
                'value' => 'Informasi kontak belum dikonfirmasi pengelola.',
                'value_en' => 'Contact details have not been confirmed by the park.',
            ],
        ] as $key => $setting) {
            SiteSetting::query()->updateOrCreate(['key' => $key], $setting);
        }

        foreach ([
            [
                'question' => 'Bagaimana cara memesan tiket?',
                'question_en' => 'How do I book tickets?',
                'answer' => 'Pilih produk, tanggal kunjungan yang tersedia, dan jumlah peserta. Total pesanan dihitung berdasarkan harga yang berlaku.',
                'answer_en' => 'Choose a product, an available visit date, and the number of participants. The total is calculated using the applicable price.',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'question' => 'Kapan tiket elektronik diterbitkan?',
                'question_en' => 'When is an e-ticket issued?',
                'answer' => 'Tiket elektronik tersedia setelah pembayaran berhasil diverifikasi oleh sistem.',
                'answer_en' => 'The e-ticket becomes available after the payment is verified by the system.',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'question' => 'Bagaimana cara mengajukan paket sekolah?',
                'question_en' => 'How do I request a school package?',
                'answer' => 'Kirim permintaan paket sekolah. Pembayaran baru dapat dilakukan setelah permintaan disetujui.',
                'answer_en' => 'Submit a school package request. Payment is available only after the request is approved.',
                'sort_order' => 3,
                'is_active' => true,
            ],
        ] as $faq) {
            Faq::query()->updateOrCreate(
                ['question' => $faq['question']],
                $faq,
            );
        }

        $schoolRequests = [];
        foreach ([
            [
                'key' => 'SMA Contoh Rumpin',
                'user' => $visitorA,
                'pic_name' => 'Rina Contoh',
                'phone' => '081234567801',
                'date' => '2027-01-18',
                'participants' => 35,
                'status' => 'diajukan',
            ],
            [
                'key' => 'SMK Contoh Bogor',
                'user' => $visitorB,
                'pic_name' => 'Dedi Contoh',
                'phone' => '081234567802',
                'date' => '2027-01-19',
                'participants' => 40,
                'status' => 'perlu_revisi',
            ],
            [
                'key' => 'SMP Contoh Rumpin',
                'user' => $visitorB,
                'pic_name' => 'Sari Contoh',
                'phone' => '081234567803',
                'date' => '2027-01-17',
                'participants' => 30,
                'status' => 'disetujui',
            ],
            [
                'key' => 'SD Contoh Bogor',
                'user' => $visitorA,
                'pic_name' => 'Budi Contoh',
                'phone' => '081234567804',
                'date' => '2027-01-19',
                'participants' => 32,
                'status' => 'ditolak',
            ],
        ] as $request) {
            $schoolRequests[$request['key']] = SchoolRequest::query()->updateOrCreate(
                [
                    'user_id' => $request['user']->getKey(),
                    'school_name' => $request['key'],
                ],
                [
                    'product_id' => $schoolPackage->getKey(),
                    'pic_name' => $request['pic_name'],
                    'contact_phone' => $request['phone'],
                    'visit_date' => $request['date'],
                    'participant_count' => $request['participants'],
                    'status' => $request['status'],
                ],
            );
        }

        foreach ([
            [$schoolRequests['SMA Contoh Rumpin'], 'diajukan', $visitorA, 'Permintaan diterima.'],
            [$schoolRequests['SMK Contoh Bogor'], 'diajukan', $visitorB, 'Permintaan diterima.'],
            [$schoolRequests['SMK Contoh Bogor'], 'perlu_revisi', $petugas, 'Mohon lengkapi informasi rombongan.'],
            [$schoolRequests['SMP Contoh Rumpin'], 'diajukan', $visitorB, 'Permintaan diterima.'],
            [$schoolRequests['SMP Contoh Rumpin'], 'ditinjau', $petugas, 'Permintaan sedang ditinjau.'],
            [$schoolRequests['SMP Contoh Rumpin'], 'disetujui', $admin, 'Permintaan disetujui untuk data demo.'],
            [$schoolRequests['SD Contoh Bogor'], 'diajukan', $visitorA, 'Permintaan diterima.'],
            [$schoolRequests['SD Contoh Bogor'], 'ditinjau', $petugas, 'Permintaan sedang ditinjau.'],
            [$schoolRequests['SD Contoh Bogor'], 'ditolak', $admin, 'Contoh riwayat permintaan yang ditolak.'],
        ] as [$schoolRequest, $status, $actor, $note]) {
            DB::table('school_request_logs')->updateOrInsert(
                [
                    'school_request_id' => $schoolRequest->getKey(),
                    'status' => $status,
                ],
                [
                    'changed_by' => $actor->getKey(),
                    'note' => $note,
                    'created_at' => now(),
                ],
            );
        }

        $orders = [];
        foreach ([
            [
                'code' => 'DEMO-ORDER-PENDING-001',
                'user' => $visitorA,
                'product' => $generalTicket,
                'quota' => '2027-01-15',
                'school_request' => null,
                'quantity' => 2,
                'unit_price' => 30000,
                'status' => 'menunggu_pembayaran',
                'expires_at' => now()->addHours(24),
                'cancelled_at' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'DEMO-ORDER-USED-001',
                'user' => $visitorA,
                'product' => $groupPackage,
                'quota' => '2026-11-20',
                'school_request' => null,
                'quantity' => 10,
                'unit_price' => 25000,
                'status' => 'selesai',
                'expires_at' => null,
                'cancelled_at' => null,
                'created_at' => '2026-11-15 09:00:00',
                'updated_at' => '2026-11-20 10:00:00',
            ],
            [
                'code' => 'DEMO-ORDER-PAID-001',
                'user' => $visitorB,
                'product' => $generalTicket,
                'quota' => '2027-01-16',
                'school_request' => null,
                'quantity' => 1,
                'unit_price' => 35000,
                'status' => 'dibayar',
                'expires_at' => null,
                'cancelled_at' => null,
                'created_at' => now()->subDays(2),
                'updated_at' => now()->subDay(),
            ],
            [
                'code' => 'DEMO-ORDER-EXPIRED-001',
                'user' => $visitorB,
                'product' => $generalTicket,
                'quota' => '2026-11-21',
                'school_request' => null,
                'quantity' => 1,
                'unit_price' => 35000,
                'status' => 'kedaluwarsa',
                'expires_at' => '2026-11-20 09:00:00',
                'cancelled_at' => null,
                'created_at' => '2026-11-18 09:00:00',
                'updated_at' => '2026-11-20 09:00:00',
            ],
            [
                'code' => 'DEMO-ORDER-CANCELLED-001',
                'user' => $visitorA,
                'product' => $groupPackage,
                'quota' => '2027-01-15',
                'school_request' => null,
                'quantity' => 10,
                'unit_price' => 25000,
                'status' => 'dibatalkan',
                'expires_at' => null,
                'cancelled_at' => now()->subHour(),
                'created_at' => now()->subHours(2),
                'updated_at' => now()->subHour(),
            ],
            [
                'code' => 'DEMO-ORDER-SCHOOL-001',
                'user' => $visitorB,
                'product' => $schoolPackage,
                'quota' => '2027-01-17',
                'school_request' => $schoolRequests['SMP Contoh Rumpin'],
                'quantity' => 30,
                'unit_price' => 25000,
                'status' => 'menunggu_pembayaran',
                'expires_at' => now()->addHours(18),
                'cancelled_at' => null,
                'created_at' => now()->subHours(6),
                'updated_at' => now()->subHours(6),
            ],
        ] as $orderData) {
            $order = Order::query()->updateOrCreate(
                ['booking_code' => $orderData['code']],
                [
                    'user_id' => $orderData['user']->getKey(),
                    'product_id' => $orderData['product']->getKey(),
                    'daily_quota_id' => $quotas[$orderData['quota']]->getKey(),
                    'school_request_id' => $orderData['school_request']?->getKey(),
                    'quantity' => $orderData['quantity'],
                    'unit_price' => $orderData['unit_price'],
                    'total_amount' => $orderData['unit_price'] * $orderData['quantity'],
                    'status' => $orderData['status'],
                    'expires_at' => $orderData['expires_at'],
                    'cancelled_at' => $orderData['cancelled_at'],
                ],
            );

            DB::table('orders')->where('id', $order->getKey())->update([
                'created_at' => $orderData['created_at'],
                'updated_at' => $orderData['updated_at'],
            ]);

            $orders[$orderData['code']] = $order;
        }

        foreach ([
            ['DEMO-ORDER-PENDING-001', 'menunggu_pembayaran', 'Menunggu pembayaran (data demo).', now()],
            ['DEMO-ORDER-USED-001', 'menunggu_pembayaran', 'Pesanan dibuat (data demo).', '2026-11-15 09:00:00'],
            ['DEMO-ORDER-USED-001', 'dibayar', 'Pembayaran demo diverifikasi manual.', '2026-11-15 09:30:00'],
            ['DEMO-ORDER-USED-001', 'selesai', 'Tiket demo telah digunakan.', '2026-11-20 10:00:00'],
            ['DEMO-ORDER-PAID-001', 'menunggu_pembayaran', 'Pesanan dibuat (data demo).', now()->subDays(2)],
            ['DEMO-ORDER-PAID-001', 'dibayar', 'Pembayaran demo diverifikasi manual.', now()->subDay()],
            ['DEMO-ORDER-EXPIRED-001', 'menunggu_pembayaran', 'Pesanan dibuat (data demo).', '2026-11-18 09:00:00'],
            ['DEMO-ORDER-EXPIRED-001', 'kedaluwarsa', 'Batas pembayaran demo telah lewat.', '2026-11-20 09:00:00'],
            ['DEMO-ORDER-CANCELLED-001', 'menunggu_pembayaran', 'Pesanan dibuat (data demo).', now()->subHours(2)],
            ['DEMO-ORDER-CANCELLED-001', 'dibatalkan', 'Pesanan demo dibatalkan.', now()->subHour()],
            ['DEMO-ORDER-SCHOOL-001', 'menunggu_pembayaran', 'Pesanan sekolah dibuat setelah persetujuan demo.', now()->subHours(6)],
        ] as [$bookingCode, $status, $note, $createdAt]) {
            DB::table('order_status_logs')->updateOrInsert(
                [
                    'order_id' => $orders[$bookingCode]->getKey(),
                    'status' => $status,
                ],
                ['note' => $note, 'created_at' => $createdAt],
            );
        }

        foreach ([
            [
                'order' => $orders['DEMO-ORDER-PENDING-001'],
                'midtrans_order_id' => 'DEMO-ORDER-PENDING-001',
                'status' => 'pending',
                'verified_by' => null,
                'payment_method' => null,
                'verification_type' => null,
                'created_at' => now(),
                'paid_at' => null,
            ],
            [
                'order' => $orders['DEMO-ORDER-USED-001'],
                'midtrans_order_id' => 'DEMO-ORDER-USED-001',
                'status' => 'berhasil',
                'verified_by' => $admin->getKey(),
                'payment_method' => 'manual_demo',
                'verification_type' => 'manual',
                'created_at' => '2026-11-15 09:00:00',
                'paid_at' => '2026-11-15 09:30:00',
            ],
            [
                'order' => $orders['DEMO-ORDER-PAID-001'],
                'midtrans_order_id' => 'DEMO-ORDER-PAID-001',
                'status' => 'berhasil',
                'verified_by' => $admin->getKey(),
                'payment_method' => 'manual_demo',
                'verification_type' => 'manual',
                'created_at' => now()->subDays(2),
                'paid_at' => now()->subDay(),
            ],
            [
                'order' => $orders['DEMO-ORDER-EXPIRED-001'],
                'midtrans_order_id' => 'DEMO-ORDER-EXPIRED-001',
                'status' => 'kedaluwarsa',
                'verified_by' => null,
                'payment_method' => null,
                'verification_type' => null,
                'created_at' => '2026-11-18 09:00:00',
                'paid_at' => null,
            ],
            [
                'order' => $orders['DEMO-ORDER-CANCELLED-001'],
                'midtrans_order_id' => 'DEMO-ORDER-CANCELLED-001',
                'status' => 'gagal',
                'verified_by' => null,
                'payment_method' => null,
                'verification_type' => null,
                'created_at' => now()->subHours(2),
                'paid_at' => null,
            ],
            [
                'order' => $orders['DEMO-ORDER-SCHOOL-001'],
                'midtrans_order_id' => 'DEMO-ORDER-SCHOOL-001',
                'status' => 'pending',
                'verified_by' => null,
                'payment_method' => null,
                'verification_type' => null,
                'created_at' => now()->subHours(6),
                'paid_at' => null,
            ],
        ] as $payment) {
            DB::table('payments')->updateOrInsert(
                ['midtrans_order_id' => $payment['midtrans_order_id']],
                [
                    'order_id' => $payment['order']->getKey(),
                    'verified_by' => $payment['verified_by'],
                    'snap_token' => 'DEMO-TOKEN-NOT-FOR-PAYMENT',
                    'payment_method' => $payment['payment_method'],
                    'gross_amount' => $payment['order']->total_amount,
                    'status' => $payment['status'],
                    'verification_type' => $payment['verification_type'],
                    'paid_at' => $payment['paid_at'],
                    'verified_at' => $payment['paid_at'],
                    'created_at' => $payment['created_at'],
                    'updated_at' => $payment['paid_at'] ?? $payment['created_at'],
                ],
            );
        }

        foreach ([
            [
                'order' => $orders['DEMO-ORDER-USED-001'],
                'qr_token' => 'DEMO-QR-USED-001',
                'status' => 'dipakai',
                'validated_by' => $petugas->getKey(),
                'issued_at' => '2026-11-15 09:30:00',
                'emailed_at' => '2026-11-15 09:35:00',
                'used_at' => '2026-11-20 10:00:00',
            ],
            [
                'order' => $orders['DEMO-ORDER-PAID-001'],
                'qr_token' => 'DEMO-QR-UNUSED-001',
                'status' => 'belum_dipakai',
                'validated_by' => null,
                'issued_at' => now()->subDay(),
                'emailed_at' => now()->subDay(),
                'used_at' => null,
            ],
        ] as $ticket) {
            ETicket::query()->updateOrCreate(
                ['order_id' => $ticket['order']->getKey()],
                [
                    'validated_by' => $ticket['validated_by'],
                    'qr_token' => $ticket['qr_token'],
                    'image_path' => null,
                    'status' => $ticket['status'],
                    'issued_at' => $ticket['issued_at'],
                    'emailed_at' => $ticket['emailed_at'],
                    'used_at' => $ticket['used_at'],
                ],
            );
        }

        foreach ([
            [$visitorA, $orders['DEMO-ORDER-PENDING-001'], null, 'order_status_menunggu_pembayaran', 'terkirim'],
            [$visitorA, $orders['DEMO-ORDER-USED-001'], null, 'order_status_dibayar', 'terkirim'],
            [$visitorB, $orders['DEMO-ORDER-PAID-001'], null, 'order_status_dibayar', 'terkirim'],
            [$visitorB, $orders['DEMO-ORDER-SCHOOL-001'], null, 'order_status_menunggu_pembayaran', 'antre'],
            [$visitorA, null, $schoolRequests['SMA Contoh Rumpin'], 'school_request_status_diajukan', 'terkirim'],
            [$petugas, null, $schoolRequests['SMA Contoh Rumpin'], 'school_request_new', 'antre'],
            [$visitorB, null, $schoolRequests['SMK Contoh Bogor'], 'school_request_status_perlu_revisi', 'gagal'],
        ] as [$recipient, $order, $schoolRequest, $type, $status]) {
            Notification::query()->updateOrCreate(
                [
                    'user_id' => $recipient->getKey(),
                    'order_id' => $order?->getKey(),
                    'school_request_id' => $schoolRequest?->getKey(),
                    'type' => $type,
                ],
                [
                    'status' => $status,
                    'sent_at' => $status === 'terkirim' ? now() : null,
                ],
            );
        }

        DB::table('payment_webhook_logs')->updateOrInsert(
            [
                'midtrans_transaction_id' => 'DEMO-INVALID-SIGNATURE-001',
                'transaction_status' => 'settlement',
            ],
            [
                'payment_id' => DB::table('payments')
                    ->where('midtrans_order_id', 'DEMO-ORDER-PENDING-001')
                    ->value('id'),
                'midtrans_order_id' => 'DEMO-ORDER-PENDING-001',
                'payload' => json_encode([
                    'order_id' => 'DEMO-ORDER-PENDING-001',
                    'gross_amount' => '60000.00',
                    'transaction_status' => 'settlement',
                ], JSON_THROW_ON_ERROR),
                'signature_valid' => false,
                'received_at' => now(),
            ],
        );
    }
}
