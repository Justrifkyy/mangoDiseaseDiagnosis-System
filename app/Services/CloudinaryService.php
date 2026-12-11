<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class CloudinaryService
{
    private ?string $cloudName;
    private ?string $apiKey;
    private ?string $apiSecret;
    private string $defaultFolder;

    public function __construct()
    {
        $this->cloudName = config('services.cloudinary.cloud_name');
        $this->apiKey = config('services.cloudinary.api_key');
        $this->apiSecret = config('services.cloudinary.api_secret');
        $this->defaultFolder = (string) config('services.cloudinary.folder', 'pakar-mangga/gejala');
    }

    public function isConfigured(): bool
    {
        return !empty($this->cloudName) && !empty($this->apiKey) && !empty($this->apiSecret);
    }

    /**
     * Mengunggah file gambar ke Cloudinary menggunakan Signed Upload REST API.
     *
     * @return array{url: string, public_id: string}
     */
    public function upload(UploadedFile|string $file, ?string $publicId = null, ?string $folder = null): array
    {
        if (!$this->isConfigured()) {
            throw new RuntimeException('Konfigurasi Cloudinary belum lengkap di .env.');
        }

        $targetFolder = $folder ?? $this->defaultFolder;
        $timestamp = time();

        $paramsToSign = [
            'folder'    => $targetFolder,
            'overwrite' => 'true',
            'timestamp' => (string) $timestamp,
        ];

        if ($publicId) {
            $paramsToSign['public_id'] = $publicId;
        }

        ksort($paramsToSign);
        $signatureString = collect($paramsToSign)
            ->map(fn ($value, $key) => $key . '=' . $value)
            ->implode('&') . $this->apiSecret;

        $signature = sha1($signatureString);

        $filePath = $file instanceof UploadedFile ? $file->getRealPath() : $file;
        $fileName = $file instanceof UploadedFile
            ? $file->getClientOriginalName()
            : basename($file);

        $endpoint = "https://api.cloudinary.com/v1_1/{$this->cloudName}/image/upload";

        $response = Http::timeout(120)
            ->attach('file', fopen($filePath, 'r'), $fileName)
            ->post($endpoint, array_merge($paramsToSign, [
                'api_key'   => $this->apiKey,
                'signature' => $signature,
            ]));

        if (!$response->successful()) {
            $errorMsg = $response->json('error.message') ?? $response->body();
            throw new RuntimeException('Gagal mengunggah gambar ke Cloudinary: ' . $errorMsg);
        }

        $data = $response->json();

        return [
            'url'       => (string) ($data['secure_url'] ?? $data['url']),
            'public_id' => (string) ($data['public_id'] ?? ''),
        ];
    }

    /**
     * Menghapus gambar di Cloudinary berdasarkan public_id atau URL.
     */
    public function destroyByUrl(?string $url): bool
    {
        if (!$url || !$this->isConfigured()) {
            return false;
        }

        $publicId = $this->extractPublicIdFromUrl($url);
        if (!$publicId) {
            return false;
        }

        $timestamp = time();
        $paramsToSign = [
            'public_id' => $publicId,
            'timestamp' => (string) $timestamp,
        ];
        ksort($paramsToSign);

        $signatureString = collect($paramsToSign)
            ->map(fn ($value, $key) => $key . '=' . $value)
            ->implode('&') . $this->apiSecret;

        $endpoint = "https://api.cloudinary.com/v1_1/{$this->cloudName}/image/destroy";

        $response = Http::timeout(30)->asForm()->post($endpoint, [
            'public_id' => $publicId,
            'timestamp' => $timestamp,
            'api_key'   => $this->apiKey,
            'signature' => sha1($signatureString),
        ]);

        return $response->successful();
    }

    public function extractPublicIdFromUrl(string $url): ?string
    {
        if (!str_contains($url, 'res.cloudinary.com')) {
            return null;
        }

        // Format: https://res.cloudinary.com/{cloud}/image/upload/v12345/folder/name.jpg
        if (preg_match('#/image/upload/(?:v\d+/)?(.+?)\.[a-zA-Z0-9]+(?:\?.*)?$#', $url, $matches)) {
            return $matches[1];
        }

        return null;
    }
}
