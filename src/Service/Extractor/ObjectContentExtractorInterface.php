<?php

namespace InSquare\OpendxpSimpleSearchBundle\Service\Extractor;

use OpenDxp\Model\DataObject\Concrete;

interface ObjectContentExtractorInterface
{
    public function getSupportedClass(): string;
    public function extractContent(Concrete $object, string $locale): ?string;
    public function isValid(Concrete $object, string $locale): bool;
}
