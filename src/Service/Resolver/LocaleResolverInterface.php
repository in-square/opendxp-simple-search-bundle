<?php

namespace InSquare\OpendxpSimpleSearchBundle\Service\Resolver;

use OpenDxp\Model\DataObject\Concrete;
use OpenDxp\Model\Document\Page;

interface LocaleResolverInterface
{
    public function resolveForDocument(Page $document): ?string;

    /**
     * @return iterable<string>
     */
    public function resolveForObject(Concrete $object): iterable;
}
