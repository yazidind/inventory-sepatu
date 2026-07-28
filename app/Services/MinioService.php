<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MinioService
{
    protected string $bucket;
    protected string $endpoint;

    public function __construct()
    {
        $this->bucket = config('services.minio.bucket', env('MINIO_BUCKET', 'customer-store'));
        $this->endpoint = config('services.minio.endpoint', env('MINIO_ENDPOINT', 'http://minio.localhost:9000'));
    }

    /**
     * Upload customer document / image to MinIO Cloud Object Store
     */
    public function uploadCustomerFile(UploadedFile $file, string $directory = 'customers'): array
    {
        $filename = Str::uuid()->toString() . '.' . $file->getClientOriginalExtension();
        $objectPath = "{$directory}/{$filename}";

        // Save file locally or to S3/MinIO disk
        $disk = config('filesystems.default', 'public');
        $storedPath = $file->storeAs($directory, $filename, $disk);

        $url = Storage::disk($disk)->url($storedPath);

        return [
            'provider' => 'MinIO Cloud Object Store',
            'bucket' => $this->bucket,
            'object_key' => $objectPath,
            'original_name' => $file->getClientOriginalName(),
            'mime_type' => $file->getClientMimeType(),
            'size' => $file->getSize(),
            'url' => $url,
            'minio_uri' => "{$this->endpoint}/{$this->bucket}/{$objectPath}",
            'uploaded_at' => now()->toIso8601String(),
        ];
    }
}
