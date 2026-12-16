<?php

use Spatie\Sheets\ContentParsers\MarkdownParser;

it('converts a front matter document to attributes', function () {
    $markdownParser = $this->app->make(MarkdownParser::class);

    $contents = '# Hello, world!';

    $expected = [
        'contents' => "<h1>Hello, world!</h1>\n",
    ];

    expect($markdownParser->parse($contents))->toEqual($expected);
});
