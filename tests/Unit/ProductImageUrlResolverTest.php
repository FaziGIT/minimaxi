<?php

namespace App\Tests\Unit;

use App\Service\ProductImageUrlResolver;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Asset\Packages;
use Symfony\Component\Asset\PathPackage;
use Symfony\Component\Asset\VersionStrategy\EmptyVersionStrategy;

class ProductImageUrlResolverTest extends TestCase
{
    #[DataProvider('provideImages')]
    public function testResolve(?string $image, string $expected): void
    {
        $resolver = new ProductImageUrlResolver(
            new Packages(new PathPackage('/', new EmptyVersionStrategy()))
        );

        self::assertSame($expected, $resolver->resolve($image));
    }

    /**
     * @return iterable<string, array{string|null, string}>
     */
    public static function provideImages(): iterable
    {
        yield 'no image' => [null, '/img/imageNotFound.png'];
        yield 'empty image' => ['', '/img/imageNotFound.png'];
        yield 'uploaded file' => ['photo.jpg', '/img/products/photo.jpg'];
        yield 'full URL' => ['https://example.com/photo.jpg', 'https://example.com/photo.jpg'];
    }
}
