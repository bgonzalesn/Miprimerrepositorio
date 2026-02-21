<?php
declare(strict_types=1);

namespace Hvac\Infrastructure\Services;

use Hvac\Shared\Exceptions\ValidationException;

final class FileUploadService
{
    private string $uploadDir;

    public function __construct(string $uploadDir = null)
    {
        $this->uploadDir = $uploadDir ?? __DIR__ . '/../../../public/uploads/';
    }

    /**
     * @param array $files Array de archivos subidos (formato $_FILES)
     * @param string $subdir Subdirectorio dentro de uploads (ej: 'fotos', 'firmas')
     * @return array Rutas de los archivos guardados
     */
    public function uploadMultiple(array $files, string $subdir = 'fotos'): array
    {
        $uploadedPaths = [];
        $targetDir = $this->uploadDir . $subdir . '/';

        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }

        foreach ($files['tmp_name'] as $key => $tmpName) {
            if ($files['error'][$key] !== UPLOAD_ERR_OK) {
                continue;
            }

            $originalName = $files['name'][$key];
            $extension = pathinfo($originalName, PATHINFO_EXTENSION);
            $allowed = ['jpg', 'jpeg', 'png', 'gif', 'pdf'];

            if (!in_array(strtolower($extension), $allowed)) {
                throw new ValidationException("Tipo de archivo no permitido: {$extension}");
            }

            $newFilename = uniqid() . '_' . bin2hex(random_bytes(8)) . '.' . $extension;
            $targetPath = $targetDir . $newFilename;

            if (move_uploaded_file($tmpName, $targetPath)) {
                $uploadedPaths[] = '/uploads/' . $subdir . '/' . $newFilename;
            }
        }

        return $uploadedPaths;
    }

    public function uploadBase64Image(string $base64, string $subdir = 'firmas'): ?string
    {
        if (preg_match('/^data:image\/(\w+);base64,/', $base64, $matches)) {
            $extension = $matches[1];
            $imageData = substr($base64, strpos($base64, ',') + 1);
            $imageData = base64_decode($imageData);
            
            if ($imageData === false) {
                return null;
            }

            $targetDir = $this->uploadDir . $subdir . '/';
            if (!is_dir($targetDir)) {
                mkdir($targetDir, 0755, true);
            }

            $filename = 'firma_' . uniqid() . '.' . $extension;
            $targetPath = $targetDir . $filename;

            if (file_put_contents($targetPath, $imageData)) {
                return '/uploads/' . $subdir . '/' . $filename;
            }
        }
        return null;
    }
}