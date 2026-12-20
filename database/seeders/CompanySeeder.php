<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\CompanyDomain;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

/**
 * Data awal. NAMA di bawah adalah PLACEHOLDER: ganti dengan
 *   php artisan company:update <kode> --name="Nama Resmi" --color="#hex" --logo=/path/logo.png
 * Seeder idempotent dan akan menimpa nama, warna, logo, serta pemetaan domain
 * dengan nilai yang ada di file ini setiap kali dijalankan.
 */
class CompanySeeder extends Seeder
{
    public function run(): void
    {
        // Fallback ini hanya untuk development. Di production, logo perusahaan
        // harus tersedia sebagai company-logos/{code}.png.
        if (app()->environment('local')) {
            Storage::disk('public')->put(
                'company-logos/default.png',
                file_get_contents(__DIR__ . '/assets/logo.png')
            );
        }

        $companies = [
            ['code' => 'factoryv2', 'name' => 'Yifang Factory', 'domain' => 'factory-applicant.yifang.co.id'], // sesuai input: "payrolll" (3 huruf l). Perbaiki jika salah ketik.
            ['code' => 'officev2',  'name' => 'Yifang Office',  'domain' => 'office-applicant.yifang.co.id'],
            ['code' => 'stiv2',     'name' => 'PT Sinar Textile Indonesia',     'domain' => 'sti-applicant.yifang.co.id'],
            ['code' => 'baiv2',     'name' => 'PT Bintang Anggun Indonesia',     'domain' => 'bai-applicant.yifang.co.id'],
        ];

        foreach ($companies as $i => $c) {
            $logoPath = "company-logos/{$c['code']}.png";
            $logoSource = __DIR__ . "/assets/{$c['code']}.png";

            // Salin bila file tersedia. Jika belum ada, tetap simpan path ke
            // database agar logo dapat ditambahkan manual ke storage VPS.
            if (is_file($logoSource)) {
                Storage::disk('public')->put($logoPath, file_get_contents($logoSource));
            }

            $company = Company::updateOrCreate(
                ['code' => $c['code']],
                ['name' => $c['name'], 'primary_color' => '#C42A27', 'logo_path' => $logoPath]
            );

            // Domain utama dan varian www. Keduanya diarahkan ke perusahaan yang sama.
            $domains = [$c['domain'], 'www.' . $c['domain']];
            if (! app()->environment('production')) {
                // Untuk uji di komputer sendiri: payroll.localhost:5173, sti.localhost:5173, dst.
                // (browser modern otomatis mengarahkan *.localhost ke komputer Anda)
                $domains[] = "{$c['code']}.localhost";
                if ($i === 0) {
                    $domains[] = 'localhost';
                    $domains[] = '127.0.0.1';
                }
            }
            foreach ($domains as $domain) {
                CompanyDomain::updateOrCreate(['domain' => $domain], ['tenant_id' => $company->id]);
            }
        }
    }
}
