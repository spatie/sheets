<?php

use Spatie\Sheets\PathParsers\SlugWithOrderParser;

it('extracts an order and slug attribute from a path', function () {
    $slugWithOrderParser = new SlugWithOrderParser();

    $expected = [
        'order' => 1,
        'slug' => 'hello-world',
    ];

    expect($slugWithOrderParser->parse('1.hello-world.md'))->toEqual($expected);
});

it('extracts an order and slug attribute from a nested path', function () {
    $slugWithOrderParser = new SlugWithOrderParser();

    $expected = [
        'order' => 1,
        'slug' => 'pages/hello-world',
    ];

    expect($slugWithOrderParser->parse('pages/1.hello-world.md'))->toEqual($expected);
});

it('keeps dots in the slug', function () {
    $slugWithOrderParser = new SlugWithOrderParser();

    $expected = [
        'order' => 1,
        'slug' => 'php-8.4-release',
    ];

    expect($slugWithOrderParser->parse('1.php-8.4-release.md'))->toEqual($expected);
});
