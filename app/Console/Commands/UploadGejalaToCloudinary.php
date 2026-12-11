<?php

namespace App\Console\Commands;

use App\Models\Gejala;
use App\Services\CloudinaryService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Throwable;

class UploadGejalaToCloudinary extends Command
{
    protected $signature = 'gejala:upload-cloudinary {--dir= : Folder sumber gambar (default: cek public/images dan public/images/gejala)}';

    protected $description = 'Unggah semua foto gejala G01-G18 dari folder lokal ke Cloudinary lalu perbarui database & file JSON seeder';

    public function handle(CloudinaryService $cloudinary): int
    {
        if (!$cloudinary->isConfigured()) {
            $this->error('Cloudinary belum dikonfigurasi di file .env.');
            return self::FAILURE;
        }

        $dirs = $this->option('dir')
            ? [$this->option('dir')]
            : [public_path('images/gejala'), public_path('images')];

        $foundFiles = [];
        foreach ($dirs as $dir) {
            if (!File::isDirectory($dir)) {
                continue;
            }
            foreach (File::files($dir) as $file) {
                $ext = strtolower($file->getExtension());
                if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
                    continue;
                }
                if (preg_match('/^(G\d{2})/i', $file->getFilename(), $m)) {
                    $code = strtoupper($m[1]);
                    $foundFiles[$code] = $file->getPathname();
                }
            }
        }

        if (empty($foundFiles)) {
            $this->warn('Tidak ditemukan file foto berawalan G01..G18 di folder sumber.');
            return self::SUCCESS;
        }

        ksort($foundFiles);
        $jsonPath = database_path('data/dokumentasi_sistem_pakar_mangga.json');
        $jsonData = json_decode(file_get_contents($jsonPath), true);
        $uploadedUrls = [];

        foreach ($foundFiles as $code => $path) {
            $this->info("Mengunggah {$code} (" . basename($path) . ") ke Cloudinary...");
            try {
                $res = $cloudinary->upload($path, $code);
                $url = $res['url'];
                $uploadedUrls[$code] = $url;

                Gejala::where('kode_gejala', $code)->update(['gambar' => $url]);
                $this->line("  -> OK: {$url}");
            } catch (Throwable $e) {
                $this->error("  -> Gagal ({$code}): " . $e->getMessage());
            }
        }

        if (!empty($uploadedUrls) && is_array($jsonData)) {
            foreach ($jsonData['seedData']['symptoms'] as &$s) {
                if (isset($uploadedUrls[$s['kode']])) {
                    $s['gambar'] = $uploadedUrls[$s['kode']];
                }
            }
            unset($s);

            file_put_contents(
                $jsonPath,
                json_encode($jsonData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
            );
            $this->info('File JSON seeder ikut diperbarui dengan URL Cloudinary (' . count($uploadedUrls) . ' gambar).');
        }

        return self::SUCCESS;
    }
}
