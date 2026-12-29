<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('contact_name')->nullable();
            $t->string('phone')->nullable();
            $t->string('email')->nullable();
            $t->string('address')->nullable();
            $t->string('area')->nullable();
            $t->timestamps();
        });

        Schema::table('users', function (Blueprint $t) {
            $t->string('role')->default('pelanggan')->after('email');
            $t->string('phone')->nullable()->after('role');
            $t->foreignId('customer_id')->nullable()->after('phone')->constrained()->nullOnDelete();
        });

        Schema::create('machine_types', function (Blueprint $t) {
            $t->id();
            $t->string('brand');
            $t->string('model');
            $t->string('category');
            $t->unsignedInteger('pm_interval_days')->default(90);
            $t->text('checklist')->nullable();
            $t->timestamps();
        });

        Schema::create('machines', function (Blueprint $t) {
            $t->id();
            $t->foreignId('customer_id')->constrained()->cascadeOnDelete();
            $t->foreignId('machine_type_id')->constrained()->restrictOnDelete();
            $t->string('serial_number')->unique();
            $t->date('install_date');
            $t->date('warranty_until')->nullable();
            $t->string('location_note')->nullable();
            $t->string('status')->default('aktif');
            $t->timestamps();
        });

        Schema::create('spare_parts', function (Blueprint $t) {
            $t->id();
            $t->string('sku')->unique();
            $t->string('name');
            $t->unsignedInteger('price')->default(0);
            $t->integer('stock')->default(0);
            $t->timestamps();
        });

        Schema::create('maintenance_schedules', function (Blueprint $t) {
            $t->id();
            $t->foreignId('machine_id')->constrained()->cascadeOnDelete();
            $t->date('due_date');
            $t->string('status')->default('terjadwal');
            $t->foreignId('ticket_id')->nullable();
            $t->dateTime('completed_at')->nullable();
            $t->timestamps();
            $t->index(['machine_id', 'due_date']);
        });

        Schema::create('tickets', function (Blueprint $t) {
            $t->id();
            $t->string('code')->unique();
            $t->foreignId('machine_id')->constrained()->cascadeOnDelete();
            $t->foreignId('customer_id')->constrained()->cascadeOnDelete();
            $t->foreignId('reported_by')->nullable()->constrained('users')->nullOnDelete();
            $t->foreignId('technician_id')->nullable()->constrained('users')->nullOnDelete();
            $t->foreignId('maintenance_schedule_id')->nullable()->constrained()->nullOnDelete();
            $t->string('type')->default('korektif');
            $t->string('priority')->default('sedang');
            $t->string('status')->default('baru');
            $t->text('problem');
            $t->string('failure_category')->nullable();
            $t->dateTime('reported_at');
            $t->dateTime('assigned_at')->nullable();
            $t->dateTime('started_at')->nullable();
            $t->dateTime('completed_at')->nullable();
            $t->timestamps();
            $t->index(['status', 'type']);
        });

        Schema::create('work_reports', function (Blueprint $t) {
            $t->id();
            $t->foreignId('ticket_id')->constrained()->cascadeOnDelete();
            $t->foreignId('technician_id')->nullable()->constrained('users')->nullOnDelete();
            $t->text('action_taken');
            $t->text('checklist_result')->nullable();
            $t->string('photo_path')->nullable();
            $t->timestamps();
        });

        Schema::create('spare_part_work_report', function (Blueprint $t) {
            $t->id();
            $t->foreignId('work_report_id')->constrained()->cascadeOnDelete();
            $t->foreignId('spare_part_id')->constrained()->restrictOnDelete();
            $t->unsignedInteger('qty');
        });

        Schema::create('app_notifications', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->string('title');
            $t->text('message');
            $t->string('url')->nullable();
            $t->dateTime('read_at')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('app_notifications');
        Schema::dropIfExists('spare_part_work_report');
        Schema::dropIfExists('work_reports');
        Schema::dropIfExists('tickets');
        Schema::dropIfExists('maintenance_schedules');
        Schema::dropIfExists('spare_parts');
        Schema::dropIfExists('machines');
        Schema::dropIfExists('machine_types');
        Schema::table('users', function (Blueprint $t) {
            $t->dropConstrainedForeignId('customer_id');
            $t->dropColumn(['role', 'phone']);
        });
        Schema::dropIfExists('customers');
    }
};
