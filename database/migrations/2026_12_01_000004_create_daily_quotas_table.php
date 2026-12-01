<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('daily_quotas', function (Blueprint $table): void {
            $table->id();
            $table->date('visit_date')->unique();
            $table->integer('quota');
            $table->integer('booked')->default(0);
            $table->boolean('is_closed')->default(false);
            $table->string('close_reason')->nullable();
        });

        match (DB::connection()->getDriverName()) {
            'mysql' => DB::statement('ALTER TABLE daily_quotas ADD CONSTRAINT daily_quotas_booked_le_quota_check CHECK (booked <= quota)'),
            'sqlite' => $this->addSqliteCapacityTriggers(),
            default => throw new LogicException('The daily quota migration supports only MySQL and SQLite.'),
        };
    }

    public function down(): void
    {
        if (DB::connection()->getDriverName() === 'sqlite') {
            DB::unprepared('DROP TRIGGER IF EXISTS daily_quotas_booked_le_quota_insert');
            DB::unprepared('DROP TRIGGER IF EXISTS daily_quotas_booked_le_quota_update');
        }

        Schema::dropIfExists('daily_quotas');
    }

    private function addSqliteCapacityTriggers(): void
    {
        DB::unprepared(<<<'SQL'
            CREATE TRIGGER daily_quotas_booked_le_quota_insert
            BEFORE INSERT ON daily_quotas
            WHEN NEW.booked > NEW.quota
            BEGIN
                SELECT RAISE(ABORT, 'daily_quotas booked exceeds quota');
            END
        SQL);

        DB::unprepared(<<<'SQL'
            CREATE TRIGGER daily_quotas_booked_le_quota_update
            BEFORE UPDATE OF booked, quota ON daily_quotas
            WHEN NEW.booked > NEW.quota
            BEGIN
                SELECT RAISE(ABORT, 'daily_quotas booked exceeds quota');
            END
        SQL);
    }
};
