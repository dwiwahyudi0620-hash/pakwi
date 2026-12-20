<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPostPublishTest extends TestCase
{
    use RefreshDatabase;

    public function test_save_and_publish_from_edit_form_publishes_edited_draft(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $post = Post::create([
            'title' => 'Draf Lama', 'slug' => 'draf-lama', 'body' => '<p>Isi lama</p>',
            'status' => 'draft', 'author' => 'Dwi Wahyudi',
        ]);

        $this->actingAs($admin)->get(route('admin.posts.edit', $post))
            ->assertOk()->assertSee('name="publish_after_save"', false)
            ->assertDontSee('formaction="'.route('admin.posts.publish', $post).'"', false);

        $this->actingAs($admin)->put(route('admin.posts.update', $post), [
            'title' => 'Draf Diedit', 'excerpt' => 'Ringkasan', 'body' => '<p>Isi baru</p>',
            'category' => 'Uji', 'status' => 'draft', 'author' => 'Dwi Wahyudi',
            'publish_after_save' => '1',
        ])->assertRedirect(route('admin.posts.index'));

        $post->refresh();
        $this->assertSame('Draf Diedit', $post->title);
        $this->assertSame('published', $post->status);
        $this->assertNotNull($post->published_at);
    }

    public function test_publish_unpublish_from_index_still_work(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $post = Post::create([
            'title' => 'Uji', 'slug' => 'uji', 'body' => '<p>Isi</p>',
            'status' => 'draft', 'author' => 'Dwi Wahyudi',
        ]);

        $this->actingAs($admin)->post(route('admin.posts.publish', $post))->assertRedirect();
        $this->assertSame('published', $post->fresh()->status);

        $this->actingAs($admin)->post(route('admin.posts.unpublish', $post))->assertRedirect();
        $this->assertSame('draft', $post->fresh()->status);
    }
}
