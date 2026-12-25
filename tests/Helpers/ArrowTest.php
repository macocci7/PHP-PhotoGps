<?php   // phpcs:ignore

declare(strict_types=1);

namespace Macocci7\PhpPhotoGps\Helpers;

use Macocci7\PhpPhotoGps\Helpers\Arrow;
use Macocci7\PhpPhotoGps\Helpers\Dir;
use Macocci7\PhpPhotoGps\Helpers\File;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class ArrowTest extends TestCase
{
    public function test_make_can_return_instance_correctly(): void
    {
        $this->assertSame(
            \Intervention\Image\Image::class,
            Arrow::make(45.0)::class
        );
    }

    public function test_make_rotates_clockwise_and_preserves_transparency(): void
    {
        $original = Arrow::make(0)->core()->native();
        $east = Arrow::make(90)->core()->native();
        $west = Arrow::make(270)->core()->native();
        $diagonal = Arrow::make(45)->core()->native();

        $northPixel = imagecolorsforindex($original, imagecolorat($original, 25, 10));
        $this->assertLessThan(127, $northPixel['alpha']);
        $this->assertSame($northPixel, imagecolorsforindex($east, imagecolorat($east, 39, 25)));
        $this->assertSame($northPixel, imagecolorsforindex($west, imagecolorat($west, 10, 24)));
        $this->assertSame(127, imagecolorsforindex($diagonal, imagecolorat($diagonal, 0, 0))['alpha']);
    }

    public static function provide_save_can_save_image_correctly(): array
    {
        return [
            "rotation: 0 degree" => [ 'degrees' => 0, 'expect' => '0.00', ],
            "rotation: 45.25 degrees" => [ 'degrees' => 45.25, 'expect' => '45.25', ],
            "rotation: 90.8263 degrees" => [ 'degrees' => 90.8263, 'expect' => '90.83', ],
            "rotation: 180.6425 degrees" => [ 'degrees' => 180.6425, 'expect' => '180.64', ],
            "rotation: 360.5 degrees" => [ 'degrees' => 360.5, 'expect' => '0.50', ],
            "rotation: 765.4682 degrees" => [ 'degrees' => 765.4682, 'expect' => '45.47', ],
        ];
    }

    #[DataProvider('provide_save_can_save_image_correctly')]
    public function test_save_can_save_image_correctly(int|float $degrees, string $expect): void
    {
        $dir = __DIR__ . '/img';
        if (!file_exists($dir)) {
            mkdir($dir);
        }
        Dir::clear($dir);
        $path = sprintf("%s/arrow%s.png", $dir, $expect);
        Arrow::make($degrees)->save($path);
        $this->assertTrue(file_exists($path));
    }

    public static function tearDownAfterClass(): void
    {
        $dir = __DIR__ . '/img/';
        Dir::clear($dir);
        Dir::remove($dir);
    }
}
