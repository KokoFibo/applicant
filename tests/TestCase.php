<?php

namespace Tests;

use App\Models\Applicantdata;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use RuntimeException;

abstract class TestCase extends BaseTestCase
{
    protected function actingAsApplicant(Applicantdata $user)
    {
        return $this->actingAs($user, 'applicant')->withSession([
            'applicant.auth_version' => (int) $user->auth_version,
        ]);
    }

    /**
     * Pengaman: tes memakai RefreshDatabase yang MENGHAPUS semua tabel. Tolak berjalan kecuali database-nya
     * SQLite in-memory, supaya database MySQL lokal (atau server) tidak pernah ikut terhapus oleh `php artisan test`.
     * (Di dalam setUp, refreshApplication() berjalan sebelum RefreshDatabase menjalankan migrate:fresh.)
     */
    protected function refreshApplication()
    {
        parent::refreshApplication();

        // Beberapa environment lokal memuat DB_CONNECTION dari .env sebelum
        // konfigurasi PHPUnit diterapkan. Paksa SQLite sebelum RefreshDatabase
        // menjalankan migrate:fresh agar database aplikasi tidak pernah tersentuh.
        config([
            'database.default'                     => 'sqlite',
            'database.connections.sqlite.database' => ':memory:',
        ]);

        $default = config('database.default');
        $db      = config("database.connections.{$default}.database");

        if ($default !== 'sqlite' || $db !== ':memory:') {
            throw new RuntimeException(
                "Tes dihentikan: koneksi database tes adalah \"{$default}\" ({$db}), bukan SQLite :memory:. " .
                'Tes akan menghapus semua tabel. Periksa DB_CONNECTION/DB_DATABASE di phpunit.xml dan variabel environment shell Anda.'
            );
        }
    }
}
