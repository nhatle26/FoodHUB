<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ImageUploadHelper
{
    private const MAX_BYTES = 5 * 1024 * 1024; // 5MB

    private const ALLOWED_MIME_TO_EXT = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/gif' => 'gif',
        'image/webp' => 'webp',
    ];

    /**
     * Validate and store a base64-encoded image on the public disk.
     *
     * @throws ValidationException
     */
    public static function saveBase64Image(string $base64Data, string $folder, string $field = 'image'): string
    {
        if (! preg_match('/^data:image\/(jpeg|jpg|png|gif|webp);base64,(.+)$/is', trim($base64Data), $matches)) {
            throw ValidationException::withMessages([
                $field => 'Dữ liệu ảnh base64 không hợp lệ.',
            ]);
        }

        $imageData = base64_decode($matches[2], true);

        if ($imageData === false || $imageData === '') {
            throw ValidationException::withMessages([
                $field => 'Không thể giải mã dữ liệu ảnh.',
            ]);
        }

        if (strlen($imageData) > self::MAX_BYTES) {
            throw ValidationException::withMessages([
                $field => 'Kích thước ảnh vượt quá giới hạn 5MB.',
            ]);
        }

        $imageInfo = @getimagesizefromstring($imageData);
        $mime = $imageInfo['mime'] ?? null;

        if (! is_array($imageInfo) || ! isset(self::ALLOWED_MIME_TO_EXT[$mime])) {
            throw ValidationException::withMessages([
                $field => 'Tệp tải lên không phải là ảnh hợp lệ (chỉ hỗ trợ JPG, PNG, GIF, WEBP).',
            ]);
        }

        $filename = trim($folder, '/') . '/' . Str::uuid() . '.' . self::ALLOWED_MIME_TO_EXT[$mime];
        Storage::disk('public')->put($filename, $imageData);

        return $filename;
    }
}
