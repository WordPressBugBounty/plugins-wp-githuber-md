<?php

declare(strict_types=1);

namespace Githuber\Vendor\League\HTMLToMarkdown\Converter;

use Githuber\Vendor\League\HTMLToMarkdown\ElementInterface;

interface ConverterInterface
{
    public function convert(ElementInterface $element): string;

    /**
     * @return string[]
     */
    public function getSupportedTags(): array;
}
