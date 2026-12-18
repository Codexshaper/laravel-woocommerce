<?php

use Codexshaper\WooCommerce\Traits\WooCommerceTrait;
use PHPUnit\Framework\TestCase;

require_once __DIR__.'/../src/Traits/WooCommerceTrait.php';

class PaginationHeadersTest extends TestCase
{
    public function testPaginationHeaderNamesAreCaseInsensitive()
    {
        $api = new class() {
            use WooCommerceTrait;

            public $headers = ['header_total' => 'X-WP-Total', 'header_total_pages' => 'X-WP-TotalPages'];
            public $responseHeaders;

            public function getResponse()
            {
                return $this;
            }

            public function getHeaders()
            {
                return $this->responseHeaders;
            }
        };

        $api->responseHeaders = ['x-wp-total' => '32', 'X-Wp-Totalpages' => '4'];
        $this->assertSame(32, $api->countResults());
        $this->assertSame(4, $api->countPages());

        $api->headers = ['header_total' => 'custom-total', 'header_total_pages' => 'custom-pages'];
        $api->responseHeaders = ['Custom-Total' => '12', 'custom-pages' => '2'];
        $this->assertSame(12, $api->countResults());
        $this->assertSame(2, $api->countPages());

        $api->responseHeaders = [];
        $this->assertSame(0, $api->countResults());
        $this->assertSame(0, $api->countPages());
    }
}
