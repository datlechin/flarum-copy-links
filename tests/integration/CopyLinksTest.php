<?php

/*
 * This file is part of datlechin/flarum-copy-links.
 *
 * Copyright (c) 2022 Ngo Quoc Dat.
 *
 * For the full copyright and license information, please view the LICENSE.md
 * file that was distributed with this source code.
 */

namespace Datlechin\CopyLinks\Tests\integration;

use Flarum\Testing\integration\TestCase;
use PHPUnit\Framework\Attributes\Test;

class CopyLinksTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->extension('datlechin-copy-links');
    }

    #[Test]
    public function the_forum_loads_the_extension_script(): void
    {
        $response = $this->send($this->request('GET', '/'));

        $this->assertSame(200, $response->getStatusCode());

        $script = (string) file_get_contents($this->tmpDir().'/public/assets/forum.js');

        $this->assertStringContainsString('datlechin-copy-links.forum.copy_link_button', $script);
    }

    #[Test]
    public function the_forum_sends_the_button_label_and_alerts(): void
    {
        $response = $this->send($this->request('GET', '/'));

        $this->assertSame(200, $response->getStatusCode());

        $locale = (string) file_get_contents($this->tmpDir().'/public/assets/forum-en.js');

        $this->assertStringContainsString('"datlechin-copy-links.forum.copy_link_button":"Copy Link"', $locale);
        $this->assertStringContainsString('"datlechin-copy-links.forum.link_copied_message":"Link copied to clipboard!"', $locale);
        $this->assertStringContainsString('"datlechin-copy-links.forum.link_copy_failed_message":"Could not copy the link."', $locale);
    }

    #[Test]
    public function a_guest_gets_the_origin_the_links_start_with(): void
    {
        $response = $this->send($this->request('GET', '/api'));

        $this->assertSame(200, $response->getStatusCode());

        $body = json_decode((string) $response->getBody(), true);
        $origin = is_array($body) && is_array($body['data'] ?? null) ? $body['data']['attributes']['baseOrigin'] ?? null : null;

        $this->assertSame('http://localhost', $origin);
    }
}
