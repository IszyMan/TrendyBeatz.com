<?php

namespace App\Support;

class CopyrightPermission
{
    public static function resolve(
        ?string ...$images
    ): ?string {
        foreach ($images as $image) {
            $filename = basename(trim((string) $image));

            if ($filename !== '') {
                return $filename;
            }
        }

        return null;
    }
}