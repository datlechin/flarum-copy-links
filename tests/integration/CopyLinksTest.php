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

use Carbon\Carbon;
use Flarum\Discussion\Discussion;
use Flarum\Post\Post;
use Flarum\Testing\integration\RetrievesAuthorizedUsers;
use Flarum\Testing\integration\TestCase;
use Flarum\User\User;
use PHPUnit\Framework\Attributes\Test;

class CopyLinksTest extends TestCase
{
    use RetrievesAuthorizedUsers;

    protected function setUp(): void
    {
        parent::setUp();

        $this->extension('datlechin-copy-links');

        $this->prepareDatabase([
            User::class => [$this->normalUser()],
            Discussion::class => [
                ['id' => 1, 'title' => 'Hello world', 'slug' => 'hello-world', 'user_id' => 2, 'created_at' => Carbon::now(), 'first_post_id' => 1, 'comment_count' => 2, 'last_post_number' => 2],
            ],
            Post::class => [
                ['id' => 1, 'discussion_id' => 1, 'number' => 1, 'user_id' => 2, 'type' => 'comment', 'content' => '<t><p>First</p></t>', 'created_at' => Carbon::now()],
                ['id' => 2, 'discussion_id' => 1, 'number' => 2, 'user_id' => 2, 'type' => 'comment', 'content' => '<t><p>Second</p></t>', 'created_at' => Carbon::now()],
            ],
        ]);
    }

    #[Test]
    public function the_forum_sends_the_button_labels_and_alerts(): void
    {
        $response = $this->send($this->request('GET', '/'));

        $this->assertSame(200, $response->getStatusCode());

        $locale = (string) file_get_contents($this->tmpDir().'/public/assets/forum-en.js');

        foreach (['discussion_controls', 'post_controls', 'user_controls'] as $section) {
            $this->assertStringContainsString("\"datlechin-copy-links.forum.$section.copy_link_button\":\"Copy Link\"", $locale);
        }

        $this->assertStringContainsString('"datlechin-copy-links.forum.copy_link.copied_message":"Link copied to clipboard."', $locale);
        $this->assertStringContainsString('"datlechin-copy-links.forum.copy_link.error_message":"Could not copy the link."', $locale);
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

    #[Test]
    public function a_copied_discussion_link_opens_the_discussion(): void
    {
        $response = $this->send($this->request('GET', '/d/1-hello-world'));

        $this->assertSame(200, $response->getStatusCode());
        $this->assertStringContainsString('<title>Hello world', (string) $response->getBody());
    }

    #[Test]
    public function a_copied_post_link_opens_the_post(): void
    {
        $response = $this->send($this->request('GET', '/d/1-hello-world/2'));

        $this->assertSame(200, $response->getStatusCode());
        $this->assertStringContainsString('Second', (string) $response->getBody());
    }

    #[Test]
    public function a_copied_user_link_opens_the_profile(): void
    {
        $response = $this->send($this->request('GET', '/u/normal'));

        $this->assertSame(200, $response->getStatusCode());
        $this->assertStringContainsString('<title>normal', (string) $response->getBody());
    }
}
