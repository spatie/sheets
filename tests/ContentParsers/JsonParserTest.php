<?php

use Spatie\Sheets\ContentParsers\JsonParser;

it('converts a front matter document to attributes', function () {
    $jsonParser = $this->app->make(JsonParser::class);

    $expected = [
        'title' => 'Hello, world!',
        'attribute' => [
            'data' => [
                'foo',
                'bar',
            ],
        ],
    ];

    expect($jsonParser->parse(json_encode($expected)))->toEqual($expected);
});
