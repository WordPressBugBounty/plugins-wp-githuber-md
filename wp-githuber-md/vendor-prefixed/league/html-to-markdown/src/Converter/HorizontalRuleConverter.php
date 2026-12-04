<?php

declare(strict_types=1);

namespace Githuber\Vendor\League\HTMLToMarkdown\Converter;

use Githuber\Vendor\League\HTMLToMarkdown\ElementInterface;

class HorizontalRuleConverter implements ConverterInterface
{
    public function convert(ElementInterface $element): string
    {
        return "---\n\n";
    }

    /**
     * @return string[]
     */
    public function getSupportedTags(): array
    {
        return ['hr'];
    }
}
