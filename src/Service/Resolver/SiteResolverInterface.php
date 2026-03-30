<?php

namespace InSquare\OpendxpSimpleSearchBundle\Service\Resolver;

use OpenDxp\Model\DataObject\Concrete;
use OpenDxp\Model\Document\Page;

interface SiteResolverInterface
{
    public function resolveForDocument(Page $document): int;

    public function resolveForObject(Concrete $object): int;
}
