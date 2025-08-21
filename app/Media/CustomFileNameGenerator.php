<?php

namespace App\Media;

use App\Services\EncryptionSpatieService;
use Spatie\MediaLibrary\Conversions\Conversion;
use Spatie\MediaLibrary\Support\FileNamer\FileNamer;

class CustomFileNameGenerator extends FileNamer
{
    public function __construct(private EncryptionSpatieService $encryptionService)
    {
        $this->encryptionService = $encryptionService;
    }

    public function originalFileName(string $fileName): string
    {
        // return $this->encryptionService->encrypt($fileName);
        return $fileName;
    }

    public function conversionFileName(string $fileName, Conversion $conversion): string
    {
        // return $fileName . '-' . $conversion->getName();
        return $fileName;
    }

    public function responsiveFileName(string $fileName): string
    {
        return $fileName . '//responsive/';
    }
}
