<?php

use Spatie\Sheets\PathParsers\SlugParser;

it('extracts a slug attribute from a path', function () {
    $slugParser = new SlugParser();

    expect($slugParser->parse('hello-world.md'))->toEqual(['slug' => 'hello-world']);
});

it('extracts a slug attribute from a nested path', function () {
    $slugParser = new SlugParser();

    expect($slugParser->parse('pages/hello-world.md'))->toEqual(['slug' => 'pages/hello-world']);
});

it('keeps dots that are not part of the extension', function () {
    $slugParser = new SlugParser();

    expect($slugParser->parse('php-8.4-release.md'))->toEqual(['slug' => 'php-8.4-release']);
    expect($slugParser->parse('docs/v1.0/intro.md'))->toEqual(['slug' => 'docs/v1.0/intro']);
});
