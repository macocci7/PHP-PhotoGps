<?php

namespace Macocci7\PhpPhotoGps\Helpers;

use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;
use Macocci7\PhpPhotoGps\Helpers\Config;
use Macocci7\PhpPhotoGps\Helpers\Exif;

/**
 * Class for Handling an Arrow Image
 * @author  macocci7 <macocci7@yahoo.co.jp>
 * @license MIT
 */
class Arrow
{
    /**
     * constructor.
     */
    private function __construct()
    {
    }

    /**
     * makes compass image rotated.
     * @param   float   $degrees
     * @return  \Intervention\Image\Interfaces\ImageInterface
     */
    public static function make(float $degrees)
    {
        Config::load();
        // | degree | direction |
        // |  ---   |    ---    |
        // |    0°  |   North   |
        // |   90°  |   East    |
        // |  180°  |   South   |
        // |  270°  |   West    |
        // |  360°  |   North   |
        $degrees = Exif::simplifyDegrees($degrees);
        $basePath = __DIR__ . '/' . Config::get('pathBaseArrow');
        $image = ImageManager::usingDriver(Driver::class)->decodePath($basePath);
        if ($degrees > 0) {
            $image->rotate($degrees, '#00000000');
        }
        return $image;
    }
}
