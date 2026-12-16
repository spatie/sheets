<?php

use Spatie\Sheets\ContentParsers\YamlParser;

it('converts a front matter document to attributes', function () {
    $yamlParser = $this->app->make(YamlParser::class);

    $contents = implode("\n", [
        'title: Hello, world!',
        'attribute:',
        '  data:',
        '    - foo',
        '    - bar',
    ]);

    $expected = [
        'title' => 'Hello, world!',
        'attribute' => [
            'data' => [
                'foo',
                'bar',
            ],
        ],
    ];

    expect($yamlParser->parse($contents))->toEqual($expected);
});
