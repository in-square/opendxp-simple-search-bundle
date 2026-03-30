<?php

namespace InSquare\OpendxpSimpleSearchBundle\Service\Extractor;

use OpenDxp\Model\Document\Page;

interface DocumentExtractorInterface
{
    public function extractContent(Page $doc): ?string;
}
