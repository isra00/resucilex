<?php

namespace Tests\Feature;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class UrlGenerationTest extends TestCase
{
    /**
     * Pages are cached under their clean URL, so their links must not depend on
     * how the page was requested.
     */
    public function test_links_do_not_inherit_index_php_nor_scheme_from_the_request(): void
    {
        $request = Request::create('http://other.example/index.php/en/flesh', 'GET', [], [], [], [
            'SCRIPT_NAME' => '/index.php',
            'SCRIPT_FILENAME' => public_path('index.php'),
        ]);
        $this->assertSame('/index.php', $request->getBaseUrl());

        URL::setRequest($request);

        $this->assertSame('https://lexicon.example/en', route('home', ['locale' => 'en']));
        $this->assertSame('https://lexicon.example/en/flesh', URL::current());
        $this->assertSame('https://lexicon.example', URL::to('/'));
    }
}
