<?php

namespace Spatie\Sheets\Tests\PathParsers;

use Illuminate\Support\Carbon;
use PHPUnit\Framework\Attributes\Test;
use Spatie\Sheets\PathParsers\SlugWithDateParser;
use Spatie\Sheets\Tests\TestCase;

class SlugWithDateParserTest extends TestCase
{
    #[Test]
    public function it_extracts_a_date_and_slug_attribute_from_a_path()
    {
        $slugWithDateParser = new SlugWithDateParser();

        $expected = [
            'date' => Carbon::parse('1992-02-01'),
            'slug' => 'hello-world',
        ];

        $this->assertEquals($expected, $slugWithDateParser->parse('1992-02-01.hello-world.md'));
    }

    #[Test]
    public function it_extracts_a_date_and_slug_attribute_from_a_nested_path()
    {
        $slugWithDateParser = new SlugWithDateParser();

        $expected = [
            'date' => Carbon::parse('1992-02-01'),
            'slug' => 'pages/hello-world',
        ];

        $this->assertEquals($expected, $slugWithDateParser->parse('pages/1992-02-01.hello-world.md'));
    }

    #[Test]
    public function it_keeps_dots_in_the_slug()
    {
        $slugWithDateParser = new SlugWithDateParser();

        $expected = [
            'date' => Carbon::parse('1992-02-01'),
            'slug' => 'php-8.4-release',
        ];

        $this->assertEquals($expected, $slugWithDateParser->parse('1992-02-01.php-8.4-release.md'));
    }
}
