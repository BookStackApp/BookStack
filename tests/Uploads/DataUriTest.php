<?php

namespace Tests\Uploads;

use BookStack\Uploads\DataUri;
use PHPUnit\Framework\TestCase;

class DataUriTest extends TestCase
{
    public function test_parsing_plain_text_uri()
    {
        $uri = new DataUri('data:text/plain,abc123');
        $this->assertEquals('text/plain', $uri->getMainType());
        $this->assertEquals('abc123', $uri->getData());
        $this->assertEquals([], $uri->getParameters());
    }

    public function test_parsing_without_data_prefix()
    {
        $uri = new DataUri('text/plain,abc123');
        $this->assertEquals('text/plain', $uri->getMainType());
        $this->assertEquals('abc123', $uri->getData());
        $this->assertEquals([], $uri->getParameters());
    }

    public function test_parsing_base64_encoded_uri()
    {
        $uri = new DataUri('data:text/plain;base64,' . base64_encode('abc123'));
        $this->assertEquals('text/plain', $uri->getMainType());
        $this->assertEquals('abc123', $uri->getData());
        $this->assertEquals([], $uri->getParameters());
    }

    public function test_type_default()
    {
        $uri = new DataUri('data:,cat');
        $this->assertEquals('text/plain', $uri->getMainType());
        $this->assertEquals('cat', $uri->getData());
        $this->assertEquals(['charset=US-ASCII'], $uri->getParameters());
    }

    public function test_parsing_with_multi_params_and_base64()
    {
        $uri = new DataUri('data:application/json;charset=UTF-8;cat=cool;base64,' . base64_encode('{"beans": true}'));
        $this->assertEquals('application/json', $uri->getMainType());
        $this->assertEquals('{"beans": true}', $uri->getData());
        $this->assertEquals(['charset=UTF-8', 'cat=cool'], $uri->getParameters());
    }

    public function test_parsing_with_param_ending_with_base64()
    {
        $uri = new DataUri('data:text/csv;charset=UTF-8;cat=base64,turtles');
        $this->assertEquals('text/csv', $uri->getMainType());
        $this->assertEquals('turtles', $uri->getData());
        $this->assertEquals(['charset=UTF-8', 'cat=base64'], $uri->getParameters());
    }

    public function test_parsing_decodes_as_uri_when_not_base64_encoded()
    {
        $uri = new DataUri('text/plain,Hello%2C%20world%21%20%2F%20caf%C3%A9%3F%20x%3D1%26y%3D2');
        $this->assertEquals('text/plain', $uri->getMainType());
        $this->assertEquals('Hello, world! / café? x=1&y=2', $uri->getData());
        $this->assertEquals([], $uri->getParameters());
    }

    public function test_parsing_with_odd_casing_and_spaces()
    {
        $inputs = [
            'DaTa:Text/PLAIN,%20a%20cool%20cat%20',
            'Text/PLAIN,%20a%20cool%20cat%20',
            ' Data: Text/PLAIN ,%20a%20cool%20cat%20',
            ' Data: Text/PLAIN ; BASE64,' . base64_encode(' a cool cat '),
        ];

        foreach ($inputs as $input) {
            $uri = new DataUri($input);
            $this->assertEquals('text/plain', $uri->getMainType());
            $this->assertEquals(' a cool cat ', $uri->getData());
        }
    }

    public function test_invalid_scenarios()
    {
        $scenarios = [
            'beans',
            'data:beans',
            'data:text/plain;base64,c@t',
        ];

        foreach ($scenarios as $scenario) {
            $uri = new DataUri($scenario);
            $this->assertFalse($uri->isValidAndNonEmpty());
        }
    }

    public function test_parsing_not_tricked_by_later_comma()
    {
        $uri = new DataUri('x,abc123;base64,' . base64_encode('hello'));
        $this->assertEquals('x', $uri->getMainType());
        $this->assertEquals('abc123;base64,aGVsbG8=', $uri->getData());
        $this->assertEquals([], $uri->getParameters());
    }
}
