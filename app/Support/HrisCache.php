<?php

namespace App\Support;

use App\Models\Department;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;

class HrisCache
{
    private const KEY_DEPARTMENTS_SELECT = 'hris:departments:select';

    /**
     * Ambil daftar departemen (id, name) dari cache untuk dropdown filter dan form.
     */
    public static function departmentsSelect(): Collection
    {
        return Cache::remember(
            self::KEY_DEPARTMENTS_SELECT,
            300,
            fn () => Department::orderBy('name')->get(['id', 'name'])
        );
    }

    /**
     * Hapus cache daftar departemen dan statistik dashboard admin.
     */
    public static function forgetDepartments(): void
    {
        Cache::forget(self::KEY_DEPARTMENTS_SELECT);
        self::forgetAdminDashboardStats();
    }

    /**
     * Ambil statistik dashboard admin dari cache dengan TTL singkat.
     */
    public static function adminDashboardStats(string $today, callable $resolver): array
    {
        return Cache::remember(self::adminStatsKey($today), 60, $resolver);
    }

    /**
     * Hapus cache statistik dashboard admin hari ini setelah ada perubahan data.
     */
    public static function forgetAdminDashboardStats(): void
    {
        $today = Carbon::now('Asia/Jakarta')->toDateString();
        Cache::forget(self::adminStatsKey($today));
    }

    private static function adminStatsKey(string $today): string
    {
        return "hris:admin:dashboard_stats:{$today}";
    }
}

