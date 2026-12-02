<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SchoolRequestLog extends Model
{
    public $timestamps = false;

    protected $fillable = ['changed_by', 'status', 'note'];

    protected function casts(): array
    {
        return ['created_at' => 'datetime'];
    }

    public function schoolRequest(): BelongsTo
    {
        return $this->belongsTo(SchoolRequest::class);
    }

    public function changedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'changed_by');
    }
}
