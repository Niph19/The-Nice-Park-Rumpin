<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'category',
        'name',
        'description',
        'terms_and_conditions',
        'price_weekday',
        'price_holiday',
        'min_quantity',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'price_weekday' => 'decimal:2',
            'price_holiday' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Return bilingual (Indonesian and English) display copy for catalog and detail views.
     *
     * @return array{name_id: string, name_en: string, description_id: string, description_en: string, terms_id: ?string, terms_en: ?string}
     */
    public function localizedCopy(): array
    {
        $nameMap = [
            'Tiket Umum' => 'General Admission Ticket',
            'Paket Rombongan' => 'Group Package',
            'Paket Sekolah' => 'School Package',
        ];

        $descriptionMap = [
            'Tiket masuk taman untuk data demonstrasi.' => 'Park admission ticket for demonstration data.',
            'Tiket masuk.' => 'General park admission ticket.',
            'Untuk rombongan.' => 'Package for general visitor groups.',
            'Untuk sekolah.' => 'Package for school visits.',
            'Untuk institusi pendidikan.' => 'Package for educational institutions.',
            'Paket untuk rombongan umum. Akses seluruh fasilitas mengikuti kebijakan tiket masuk umum.' => 'Package for general groups. Access to all facilities follows the general admission policy.',
            'Paket untuk sekolah dan institusi pendidikan. Akses seluruh fasilitas mengikuti kebijakan tiket masuk umum.' => 'Package for schools and educational institutions. Access to all facilities follows the general admission policy.',
        ];

        $fallbackDescriptions = [
            'tiket_umum' => 'General admission ticket following the park facility access policy.',
            'paket_rombongan' => 'Group package for general visitors. Facility access follows the general admission policy.',
            'paket_sekolah' => 'School package for educational institutions. Requires staff approval before payment.',
        ];

        $termsMap = [
            'Pesan lebih awal.' => 'Book in advance.',
            'Ajukan permintaan terlebih dahulu.' => 'Submit a request for staff approval first.',
        ];

        $fallbackTerms = [
            'tiket_umum' => 'Valid for the selected visit date subject to available daily quota.',
            'paket_rombongan' => 'Minimum participant requirement applies; direct online payment.',
            'paket_sekolah' => 'Requires staff review and approval before payment.',
        ];

        $nameEn = $nameMap[$this->name] ?? $this->name;
        $descriptionEn = $descriptionMap[$this->description]
            ?? ($fallbackDescriptions[$this->category] ?? $this->description);

        $termsEn = null;
        if ($this->terms_and_conditions !== null && $this->terms_and_conditions !== '') {
            $termsEn = $termsMap[$this->terms_and_conditions]
                ?? ($fallbackTerms[$this->category] ?? $this->terms_and_conditions);
        }

        return [
            'name_id' => $this->name,
            'name_en' => $nameEn,
            'description_id' => $this->description,
            'description_en' => $descriptionEn,
            'terms_id' => $this->terms_and_conditions,
            'terms_en' => $termsEn,
        ];
    }
}
