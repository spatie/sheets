<?php

use Illuminate\Support\Carbon;
use Spatie\Sheets\PathParsers\SlugWithDateParser;

it('extracts a date and slug attribute from a path', function () {
    $slugWithDateParser = new SlugWithDateParser();

    $expected = [
        'date' => Carbon::parse('1992-02-01'),
        'slug' => 'hello-world',
    ];

    expect($slugWithDateParser->parse('1992-02-01.hello-world.md'))->toEqual($expected);
});

it('extracts a date and slug attribute from a nested path', function () {
    $slugWithDateParser = new SlugWithDateParser();

    $expected = [
        'date' => Carbon::parse('1992-02-01'),
        'slug' => 'pages/hello-world',
    ];

    expect($slugWithDateParser->parse('pages/1992-02-01.hello-world.md'))->toEqual($expected);
});

it('keeps dots in the slug', function () {
    $slugWithDateParser = new SlugWithDateParser();

    $expected = [
        'date' => Carbon::parse('1992-02-01'),
        'slug' => 'php-8.4-release',
    ];

    expect($slugWithDateParser->parse('1992-02-01.php-8.4-release.md'))->toEqual($expected);
});
