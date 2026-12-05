<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use App\Support\BlogHtml;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BlogTest extends TestCase
{
    use RefreshDatabase;

    public function test_storefront_lists_only_published_posts_and_hides_drafts(): void
    {
        Post::query()->create([
            'title' => 'Live lawn guide',
            'slug' => 'live-lawn-guide',
            'excerpt' => 'How to wear lawn in May.',
            'body' => '<p>Published body</p>',
            'is_published' => true,
            'published_at' => now()->subDay(),
        ]);
        Post::query()->create([
            'title' => 'Secret draft',
            'slug' => 'secret-draft',
            'excerpt' => 'Not ready',
            'body' => '<p>Draft body</p>',
            'is_published' => false,
            'published_at' => null,
        ]);

        $this->get('/blog')
            ->assertOk()
            ->assertSee('Live lawn guide')
            ->assertDontSee('Secret draft')
            ->assertSee('Blog — Revecart', false);

        $this->get('/blog/live-lawn-guide')
            ->assertOk()
            ->assertSee('Published body', false)
            ->assertSee('application/ld+json', false);

        $this->get('/blog/secret-draft')->assertNotFound();
    }

    public function test_admin_can_create_a_published_post_and_sitemap_includes_it(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();

        $this->actingAs($admin)
            ->post(route('admin.blog.store'), [
                'title' => 'Jewelry care in humidity',
                'body' => '<h2>Wipe after wear</h2><p>Keep sets in pouches.</p><script>alert(1)</script>',
                'is_published' => '1',
                'author_name' => 'Revecart Editorial',
            ])
            ->assertRedirect(route('admin.blog.index'));

        $post = Post::query()->firstOrFail();
        $this->assertSame('jewelry-care-in-humidity', $post->slug);
        $this->assertTrue($post->is_published);
        $this->assertStringContainsString('<h2>Wipe after wear</h2>', $post->body);
        $this->assertStringNotContainsString('<script>', $post->body);
        $this->assertNotEmpty($post->meta_title);
        $this->assertNotEmpty($post->meta_description);

        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertSee(route('blog.index'), false)
            ->assertSee(route('blog.show', $post->slug), false);

        $this->get('/llms.txt')
            ->assertOk()
            ->assertSee('Jewelry care in humidity');
    }

    public function test_blog_index_paginates_ten_and_loads_the_next_page_as_json(): void
    {
        foreach (range(1, 12) as $number) {
            Post::query()->create([
                'title' => 'Story '.$number,
                'slug' => 'story-'.$number,
                'excerpt' => 'Excerpt '.$number,
                'body' => '<p>Body '.$number.'</p>',
                'is_published' => true,
                'published_at' => now()->subDays($number),
            ]);
        }

        $this->get('/blog')
            ->assertOk()
            ->assertSee('Story 1')
            ->assertSee('View more')
            ->assertDontSee('Story 11');

        $this->getJson('/blog?page=2')
            ->assertOk()
            ->assertJsonFragment(['next' => null])
            ->assertSee('Story 11', false)
            ->assertSee('Story 12', false)
            ->assertDontSee('Story 1');
    }

    public function test_blog_html_strips_scripts_and_keeps_safe_markup(): void
    {
        $clean = BlogHtml::sanitize('<p>Hello</p><script>alert(1)</script><a href="javascript:alert(1)">x</a><img src="https://cdn.example/a.jpg" alt="Pearl set">');

        $this->assertStringContainsString('<p>Hello</p>', $clean);
        $this->assertStringNotContainsString('script', strtolower($clean));
        $this->assertStringNotContainsString('javascript:', strtolower($clean));
        $this->assertStringContainsString('Pearl set', $clean);
    }
}
