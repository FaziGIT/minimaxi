<?php

namespace App\Twig;

use App\Service\ProductImageUrlResolver;
use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;

class ProductImageExtension extends AbstractExtension
{
    public function __construct(private ProductImageUrlResolver $productImageUrlResolver)
    {
    }

    public function getFunctions(): array
    {
        return [
            new TwigFunction('product_image', $this->productImageUrlResolver->resolve(...)),
        ];
    }
}
