<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->index('employment_status', 'employees_employment_status_idx');
            $table->index('department_id', 'employees_department_id_idx');
        });

        Schema::table('attendances', function (Blueprint $table) {
            $table->index('attendance_date', 'attendances_attendance_date_idx');
            $table->index('status', 'attendances_status_idx');
        });

        Schema::table('leave_requests', function (Blueprint $table) {
            $table->index('employee_id', 'leave_requests_employee_id_idx');
            $table->index('status', 'leave_requests_status_idx');
            $table->index('start_date', 'leave_requests_start_date_idx');
            $table->index('created_at', 'leave_requests_created_at_idx');
        });
    }

    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->dropIndex('employees_employment_status_idx');
            $table->dropIndex('employees_department_id_idx');
        });

        Schema::table('attendances', function (Blueprint $table) {
            $table->dropIndex('attendances_attendance_date_idx');
            $table->dropIndex('attendances_status_idx');
        });

        Schema::table('leave_requests', function (Blueprint $table) {
            $table->dropIndex('leave_requests_employee_id_idx');
            $table->dropIndex('leave_requests_status_idx');
            $table->dropIndex('leave_requests_start_date_idx');
            $table->dropIndex('leave_requests_created_at_idx');
        });
    }
};

