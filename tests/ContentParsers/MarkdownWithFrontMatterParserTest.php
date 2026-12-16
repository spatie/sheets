<?php

use Spatie\Sheets\ContentParsers\MarkdownWithFrontMatterParser;

it('converts a front matter document to attributes', function () {
    $markdownWithFrontMatterParser = $this->app->make(MarkdownWithFrontMatterParser::class);

    $contents = implode("\n", [
        '---',
        'title: Hello, world!',
        '---',
        '# Hello, world!',
    ]);

    $expected = [
        'title' => 'Hello, world!',
        'contents' => "<h1>Hello, world!</h1>\n",
    ];

    expect($markdownWithFrontMatterParser->parse($contents))->toEqual($expected);
});
