<?php

namespace App\Service;

use Symfony\Component\Asset\Packages;

class ProductImageUrlResolver
{
    public function __construct(private Packages $packages)
    {
    }

    /**
     * @param string|null $image nom d'un fichier importé ou URL complète
     */
    public function resolve(?string $image): string
    {
        if ($image === null || $image === '') {
            return $this->packages->getUrl('img/imageNotFound.png');
        }

        if (preg_match('#^https?://#i', $image) === 1) {
            return $image;
        }

        return $this->packages->getUrl('img/products/' . $image);
    }
}
