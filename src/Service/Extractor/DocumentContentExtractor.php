<?php

namespace InSquare\OpendxpSimpleSearchBundle\Service\Extractor;

use InSquare\OpendxpSimpleSearchBundle\Service\Text\TextNormalizer;
use OpenDxp\Model\Document\Editable\Input;
use OpenDxp\Model\Document\Editable\Textarea;
use OpenDxp\Model\Document\Editable\Wysiwyg;
use OpenDxp\Model\Document\Page;

final readonly class DocumentContentExtractor implements DocumentExtractorInterface
{
    public function __construct(
        private int $maxContentLength
    ) {}

    public function extractContent(Page $doc): ?string
    {
        $text = [];

        foreach ($doc->getEditables() as $editable) {
            if($editable instanceof Wysiwyg || $editable instanceof Input || $editable instanceof Textarea){
                $text[] = TextNormalizer::normalize($editable->getText());
            }
        }

        $content = join(' ', $text);

        return $this->cut($content);
    }

    private function cut(string $s): string
    {
        if (mb_strlen($s) > $this->maxContentLength) {
            return mb_substr($s, 0, $this->maxContentLength);
        }
        return $s;
    }
}
