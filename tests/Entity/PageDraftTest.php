<?php

namespace Tests\Entity;

use BookStack\Entities\Models\Page;
use BookStack\Entities\Repos\PageRepo;
use BookStack\Exceptions\PermissionsException;
use BookStack\Permissions\Permission;
use Tests\TestCase;

class PageDraftTest extends TestCase
{
    protected Page $page;
    protected PageRepo $pageRepo;

    protected function setUp(): void
    {
        parent::setUp();
        $this->page = $this->entities->page();
        $this->pageRepo = app()->make(PageRepo::class);
    }

    public function test_page_draft_access_with_string_id_results_in_404()
    {
        $book = $this->entities->book();
        $resp = $this->asEditor()->get($book->getUrl('/draft/cat'));
        $resp->assertStatus(404);
    }

    public function test_draft_content_shows_if_available()
    {
        $addedContent = '<p>test message content</p>';

        $resp = $this->asAdmin()->get($this->page->getUrl('/edit'));
        $this->withHtml($resp)->assertElementNotContains('[name="html"]', $addedContent);

        $newContent = $this->page->html . $addedContent;
        $this->pageRepo->updatePageDraft($this->page, ['html' => $newContent]);
        $resp = $this->asAdmin()->get($this->page->getUrl('/edit'));
        $this->withHtml($resp)->assertElementContains('[name="html"]', $newContent);
    }

    public function test_draft_not_visible_by_others()
    {
        $addedContent = '<p>test message content</p>';
        $resp = $this->asAdmin()->get($this->page->getUrl('/edit'));
        $this->withHtml($resp)->assertElementNotContains('[name="html"]', $addedContent);

        $newContent = $this->page->html . $addedContent;
        $newUser = $this->users->editor();
        $this->pageRepo->updatePageDraft($this->page, ['html' => $newContent]);

        $resp = $this->actingAs($newUser)->get($this->page->getUrl('/edit'));
        $this->withHtml($resp)->assertElementNotContains('[name="html"]', $newContent);
    }

    public function test_alert_message_shows_if_editing_draft()
    {
        $this->asAdmin();
        $this->pageRepo->updatePageDraft($this->page, ['html' => 'test content']);
        $this->asAdmin()->get($this->page->getUrl('/edit'))
            ->assertSee('You are currently editing a draft');
    }

    public function test_alert_message_shows_if_someone_else_editing()
    {
        $nonEditedPage = Page::query()->take(10)->get()->last();
        $addedContent = '<p>test message content</p>';
        $resp = $this->asAdmin()->get($this->page->getUrl('/edit'));
        $this->withHtml($resp)->assertElementNotContains('[name="html"]', $addedContent);

        $newContent = $this->page->html . $addedContent;
        $newUser = $this->users->editor();
        $this->pageRepo->updatePageDraft($this->page, ['html' => $newContent]);

        $this->actingAs($newUser)
            ->get($this->page->getUrl('/edit'))
            ->assertSee('Admin has started editing this page');
        $this->flushSession();
        $resp = $this->get($nonEditedPage->getUrl() . '/edit');
        $this->withHtml($resp)->assertElementNotContains('.notification', 'Admin has started editing this page');
    }

    public function test_draft_save_shows_alert_if_draft_older_than_last_page_update()
    {
        $admin = $this->users->admin();
        $editor = $this->users->editor();
        $page = $this->entities->page();

        $this->actingAs($editor)->put('/ajax/page/' . $page->id . '/save-draft', [
            'name' => $page->name,
            'html' => '<p>updated draft</p>',
        ]);

        $draft = $page->updateDrafts()
            ->where('created_by', '=', $editor->id)
            ->first();
        $draft->created_at = now()->subMinute(1);
        $draft->save();

        $this->actingAs($admin)->put($page->refresh()->getUrl(), [
            'name' => $page->name,
            'html' => '<p>admin update</p>',
        ]);

        $resp = $this->actingAs($editor)->put('/ajax/page/' . $page->id . '/save-draft', [
            'name' => $page->name,
            'html' => '<p>updated draft again</p>',
        ]);

        $resp->assertJson([
            'warning' => 'This page has been updated since this draft was created. It is recommended that you discard this draft or take care not to overwrite any page changes.',
        ]);
    }

    public function test_draft_save_shows_alert_if_draft_edit_started_by_someone_else()
    {
        $admin = $this->users->admin();
        $editor = $this->users->editor();
        $page = $this->entities->page();

        $this->actingAs($admin)->put("/ajax/page/{$page->id}/save-draft", [
            'name' => $page->name,
            'html' => '<p>updated draft</p>',
        ]);

        $resp = $this->actingAs($editor)->put("/ajax/page/{$page->id}/save-draft", [
            'name' => $page->name,
            'html' => '<p>updated draft again</p>',
        ]);

        $resp->assertJson([
            'warning' => 'Admin has started editing this page in the last 60 minutes. Take care not to overwrite each other\'s updates!',
        ]);
    }

    public function test_draft_save_responds_with_401_if_saved_as_guest()
    {
        $this->permissions->makeAppPublic();
        $guest = $this->users->guest();
        $this->permissions->grantUserRolePermissions($guest, [Permission::PageUpdateAll]);
        $page = $this->entities->page();

        $resp = $this->put("/ajax/page/{$page->id}/save-draft", [
            'name' => $page->name,
            'html' => '<p>updated draft</p>',
        ]);
        $resp->assertStatus(401);
        $resp->assertJson([
            'message' => 'Guests cannot save drafts',
        ]);
    }

    public function test_draft_save_responds_with_401_if_saved_as_guest_even_if_not_visible()
    {
        $this->permissions->makeAppPublic();
        $guest = $this->users->guest();
        $this->permissions->grantUserRolePermissions($guest, [Permission::PageUpdateAll]);
        $page = $this->entities->page();
        $this->permissions->disableEntityInheritedPermissions($page);

        $resp = $this->put("/ajax/page/{$page->id}/save-draft", [
            'name' => $page->name,
            'html' => '<p>updated draft</p>',
        ]);
        $resp->assertStatus(401);
        $resp->assertJson([
            'message' => 'Guests cannot save drafts',
        ]);
    }

    public function test_draft_save_responds_with_401_if_saved_as_guest_even_if_lacking_page_update_permission()
    {
        $this->permissions->makeAppPublic();
        $page = $this->entities->page();

        $resp = $this->put("/ajax/page/{$page->id}/save-draft", [
            'name' => $page->name,
            'html' => '<p>updated draft</p>',
        ]);
        $resp->assertStatus(401);
        $resp->assertJson([
            'message' => 'Guests cannot save drafts',
        ]);
    }

    public function test_draft_pages_show_on_homepage()
    {
        $book = $this->entities->book();
        $resp = $this->asAdmin()->get('/');
        $this->withHtml($resp)->assertElementNotContains('#recent-drafts', 'New Page');

        $this->get($book->getUrl() . '/create-page');

        $this->withHtml($this->get('/'))->assertElementContains('#recent-drafts', 'New Page');
    }

    public function test_draft_pages_not_visible_by_others()
    {
        $book = $this->entities->book();
        $chapter = $book->chapters->first();
        $newUser = $this->users->editor();

        $this->actingAs($newUser)->get($book->getUrl('/create-page'));
        $this->get($chapter->getUrl('/create-page'));
        $resp = $this->get($book->getUrl());
        $this->withHtml($resp)->assertElementContains('.book-contents', 'New Page');

        $resp = $this->asAdmin()->get($book->getUrl());
        $this->withHtml($resp)->assertElementNotContains('.book-contents', 'New Page');
        $resp = $this->get($chapter->getUrl());
        $this->withHtml($resp)->assertElementNotContains('.book-contents', 'New Page');
    }

    public function test_page_html_in_ajax_fetch_response()
    {
        $this->asAdmin();
        $page = $this->entities->page();
        $page->html = '<p>test content<script>hellotherekitty</script></p>';
        $page->save();

        $this->getJson('/ajax/page/' . $page->id)->assertJson([
            'html' => '<p>test content</p>',
        ]);
    }

    public function test_user_draft_removed_on_user_drafts_delete_call()
    {
        $editor = $this->users->editor();
        $page = $this->entities->page();

        $this->actingAs($editor)->put('/ajax/page/' . $page->id . '/save-draft', [
            'name' => $page->name,
            'html' => '<p>updated draft again</p>',
        ]);

        $draftMetadata = [
            'created_by' => $editor->id,
            'page_id' => $page->id,
        ];

        $this->assertDatabaseHas('page_update_drafts', $draftMetadata);

        $resp = $this->delete("/page-user-drafts/{$page->id}");

        $resp->assertOk();
        $this->assertDatabaseMissing('page_update_drafts', $draftMetadata);
    }

    public function test_updating_page_draft_with_markdown_retains_markdown_content()
    {
        $book = $this->entities->book();
        $this->asEditor()->get($book->getUrl('/create-page'));
        /** @var Page $draft */
        $draft = Page::query()->where('draft', '=', true)->where('book_id', '=', $book->id)->firstOrFail();

        $resp = $this->put('/ajax/page/' . $draft->id . '/save-draft', [
            'name'     => 'My updated draft',
            'markdown' => "# My markdown page\n\n[A link](https://example.com)",
            'html'     => '<p>checking markdown takes priority over this</p>',
        ]);
        $resp->assertOk();

        $this->assertDatabaseHasEntityData('page', [
            'id'       => $draft->id,
            'draft'    => true,
            'name'     => 'My updated draft',
            'markdown' => "# My markdown page\n\n[A link](https://example.com)",
        ]);

        $draft->refresh();
        $this->assertStringContainsString('href="https://example.com"', $draft->html);
    }

    public function test_slug_generated_on_draft_publish_to_page_when_no_name_change()
    {
        $book = $this->entities->book();
        $this->asEditor()->get($book->getUrl('/create-page'));
        /** @var Page $draft */
        $draft = Page::query()->where('draft', '=', true)->where('book_id', '=', $book->id)->firstOrFail();

        $this->put('/ajax/page/' . $draft->id . '/save-draft', [
            'name'     => 'My page',
            'markdown' => 'Update test',
        ])->assertOk();

        $draft->refresh();
        $this->assertEmpty($draft->slug);

        $this->post($draft->getUrl(), [
            'name'     => 'My page',
            'markdown' => '# My markdown page',
        ]);

        $this->assertDatabaseHasEntityData('page', [
            'id'    => $draft->id,
            'draft' => false,
            'slug'  => 'my-page',
        ]);
    }

    public function test_draft_publish_can_only_be_used_on_draft_pages()
    {
        $page = $this->entities->page();
        $this->withoutExceptionHandling();

        $exception = null;
        try {
            $this->asEditor()->post($page->book->getUrl("/draft/{$page->id}"), ['name' => 'My published drafty']);
        } catch (\Exception $e) {
            $exception = $e;
        }

        $this->assertInstanceOf(PermissionsException::class, $exception);
        $this->assertStringContainsString('This page is already published or does not belong to you', $exception->getMessage());

        $page->refresh();
        $this->assertNotEquals('My published drafty', $page->name);
    }

    public function test_destroy_draft_can_only_be_used_on_draft_pages()
    {
        $page = $this->entities->page();
        $this->withoutExceptionHandling();

        $exception = null;
        try {
            $this->asEditor()->delete($page->book->getUrl("/draft/{$page->id}"));
        } catch (\Exception $e) {
            $exception = $e;
        }

        $this->assertInstanceOf(PermissionsException::class, $exception);
        $this->assertStringContainsString('This page is already published or does not belong to you', $exception->getMessage());

        $page->refresh();
        $this->assertDatabaseHas('entities', [
            'id' => $page->id,
            'type' => 'page',
            'deleted_at' => null
        ]);
    }

    public function test_saving_update_draft_stores_summary_and_restores_it_on_page_re_edit()
    {
        $page = $this->entities->page();
        $user = $this->users->editor();

        $this->actingAs($user)->put('/ajax/page/' . $page->id . '/save-draft', [
            'name' => 'My updated page',
            'html' => '<p>Summary test</p>',
            'changelog' => 'Ensuring this remains angrycatdinosaur',
        ])->assertOk();

        $this->assertDatabaseHas('page_update_drafts', [
            'page_id' => $page->id,
            'created_by' => $user->id,
            'name' => 'My updated page',
            'changelog' => 'Ensuring this remains angrycatdinosaur',
        ]);

        $edit = $this->get($page->getUrl('/edit'));
        $edit->assertOk();
        $this->withHtml($edit)->assertFieldHasValue('changelog', 'Ensuring this remains angrycatdinosaur');
    }
}
