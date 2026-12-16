<?php

use League\CommonMark\CommonMarkConverter;
use Spatie\Sheets\ContentParsers\MarkdownWithFrontMatterParser;
use Spatie\Sheets\Factory;
use Spatie\Sheets\PathParsers\SlugParser;

it('extracts a slug attribute from a path', function () {
    $factory = new Factory(
        new SlugParser(),
        new MarkdownWithFrontMatterParser(new CommonMarkConverter())
    );

    $path = 'hello-world.md';

    $contents = implode("\n", [
        '---',
        'title: Hello, world!',
        '---',
        '# Hello, world!',
    ]);

    $sheet = $factory->make($path, $contents);

    expect($sheet->slug)->toEqual('hello-world');
    expect($sheet->title)->toEqual('Hello, world!');
    expect($sheet->contents)->toEqual("<h1>Hello, world!</h1>\n");
    expect($sheet->getPath())->toEqual($path);
});
