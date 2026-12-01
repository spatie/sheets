<?php

namespace Spatie\Sheets\Tests\PathParsers;

use PHPUnit\Framework\Attributes\Test;
use Spatie\Sheets\PathParsers\SlugParser;
use Spatie\Sheets\Tests\TestCase;

class SlugParserTest extends TestCase
{
    #[Test]
    public function it_extracts_a_slug_attribute_from_a_path()
    {
        $slugParser = new SlugParser();

        $this->assertEquals(['slug' => 'hello-world'], $slugParser->parse('hello-world.md'));
    }

    #[Test]
    public function it_extracts_a_slug_attribute_from_a_nested_path()
    {
        $slugParser = new SlugParser();

        $this->assertEquals(['slug' => 'pages/hello-world'], $slugParser->parse('pages/hello-world.md'));
    }

    #[Test]
    public function it_keeps_dots_that_are_not_part_of_the_extension()
    {
        $slugParser = new SlugParser();

        $this->assertEquals(['slug' => 'php-8.4-release'], $slugParser->parse('php-8.4-release.md'));
        $this->assertEquals(['slug' => 'docs/v1.0/intro'], $slugParser->parse('docs/v1.0/intro.md'));
    }
}
