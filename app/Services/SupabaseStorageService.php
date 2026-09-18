<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class SupabaseStorageService
{
    protected string $url;
    protected string $secretKey;
    protected string $bucket;

    public function __construct()
    {
        $this->url = rtrim(config('services.supabase.url'), '/');
        $this->secretKey = config('services.supabase.secret_key');
        $this->bucket = config('services.supabase.bucket');
    }

    public function upload(
        UploadedFile $file,
        string $path
    ): string {
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->secretKey,
            'apikey' => $this->secretKey,
            'Content-Type' => $file->getMimeType(),
        ])->withBody(
            file_get_contents($file->getRealPath()),
            $file->getMimeType()
        )->post(
            "{$this->url}/storage/v1/object/{$this->bucket}/{$path}"
        );

        if ($response->failed()) {
            throw new RuntimeException(
                'Supabase upload failed: ' . $response->body()
            );
        }

        return $path;
    }

    public function delete(string $path): void
    {
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->secretKey,
            'apikey' => $this->secretKey,
        ])->delete(
            "{$this->url}/storage/v1/object/{$this->bucket}/{$path}"
        );

        if ($response->status() === 404) {
            return;
        }

        if ($response->failed()) {
            throw new RuntimeException(
                'Supabase delete failed: ' . $response->body()
            );
        }
    }
}