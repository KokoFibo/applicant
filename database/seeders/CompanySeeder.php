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
        // Logo bawaan (logo PT Yifang C.M.E) dipakai sementara oleh semua perusahaan
        Storage::disk('public')->put('company-logos/default.png', file_get_contents(__DIR__ . '/assets/logo.png'));

        $companies = [
            ['code' => 'factory', 'name' => 'Yifang Factory', 'domain' => 'factory-applicant.yifang.co.id'], // sesuai input: "payrolll" (3 huruf l). Perbaiki jika salah ketik.
            ['code' => 'office',  'name' => 'Yifang Office',  'domain' => 'office-applicant.yifang.co.id'],
            ['code' => 'sti',     'name' => 'PT Sinar Textile Indonesia',     'domain' => 'sti-applicant.yifang.co.id'],
            ['code' => 'bai',     'name' => 'PT Bintang Anggun Indonesia',     'domain' => 'bai-applicant.yifang.co.id'],
        ];

        foreach ($companies as $i => $c) {
            $company = Company::updateOrCreate(
                ['code' => $c['code']],
                ['name' => $c['name'], 'primary_color' => '#C42A27', 'logo_path' => 'company-logos/default.png']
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
                CompanyDomain::updateOrCreate(['domain' => $domain], ['company_id' => $company->id]);
            }
        }
    }
}
