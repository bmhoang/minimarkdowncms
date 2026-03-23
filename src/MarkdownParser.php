<?php

declare(strict_types=1);

class MarkdownParser
{
    private Parsedown $parsedown;

    public function __construct()
    {
        $this->parsedown = new Parsedown();
        $this->parsedown->setSafeMode(true);
    }

    public function parse(string $markdown): string
    {
        return $this->parsedown->text($markdown);
    }

    public function stripToPlainText(string $markdown): string
    {
        $html = (new Parsedown())->text($markdown);
        return strip_tags($html);
    }
}