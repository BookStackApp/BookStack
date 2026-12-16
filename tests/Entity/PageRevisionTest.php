<?php

namespace Tests\Entity;

use BookStack\Activity\ActivityType;
use BookStack\Entities\Models\Page;
use BookStack\Entities\Models\PageRevision;
use BookStack\Permissions\Permission;
use Tests\TestCase;

class PageRevisionTest extends TestCase
{
    public function test_revision_links_visible_to_viewer()
    {
        $page = $this->entities->page();

        $html = $this->withHtml($this->asViewer()->get($page->getUrl()));
        $html->assertLinkExists($page->getUrl('/revisions'));
        $html->assertElementContains('a', 'Revisions');
        $html->assertElementContains('a', 'Revision #1');
    }

    public function test_page_revision_views_viewable()
    {
        $this->asEditor();
        $page = $this->entities->page();
        $this->createRevisions($page, 1, ['name' => 'updated page', 'html' => '<p>new content</p>']);
        $pageRevision = $page->revisions->last();

        $resp = $this->get($page->getUrl() . '/revision/' . $pageRevision->revision_number);
        $resp->assertStatus(200);
        $resp->assertSee('new content');

        $resp = $this->get($page->getUrl() . '/revision/' . $pageRevision->revision_number . '/changes');
        $resp->assertStatus(200);
        $resp->assertSee('new content');
    }

    public function test_page_revision_views_accessible_at_old_id_paths()
    {
        $this->asEditor();
        $page = $this->entities->page();
        $this->createRevisions($page, 1, ['name' => 'updated page', 'html' => '<p>new content</p>']);
        $pageRevision = $page->revisions->last();

        $resp = $this->get($page->getUrl() . '/revisions/' . $pageRevision->id);
        $resp->assertStatus(200);
        $resp->assertSee('new content');

        $resp = $this->get($page->getUrl() . '/revisions/' . $pageRevision->id . '/changes');
        $resp->assertStatus(200);
        $resp->assertSee('new content');
    }

    public function test_page_revision_views_show_revision_number_in_breadcrumbs()
    {
        $this->asEditor();
        $page = $this->entities->page();
        $this->createRevisions($page, 1, ['name' => 'updated page', 'html' => '<p>new content</p>']);
        $pageRevision = $page->revisions->last();

        $resp = $this->get($page->getUrl() . '/revision/' . $pageRevision->revision_number);
        $resp->assertStatus(200);
        $this->withHtml($resp)->assertElementContains('.breadcrumbs a', "Revision #{$pageRevision->revision_number}");

        $resp = $this->get($page->getUrl() . '/revision/' . $pageRevision->revision_number . '/changes');
        $resp->assertStatus(200);
        $this->withHtml($resp)->assertElementContains('.breadcrumbs a', "Revision #{$pageRevision->revision_number} changes");
    }

    public function test_page_revision_preview_shows_content_of_revision()
    {
        $this->asEditor();
        $page = $this->entities->page();
        $this->createRevisions($page, 1, ['name' => 'updated page', 'html' => '<p>new revision content</p>']);
        $pageRevision = $page->revisions->last();
        $this->createRevisions($page, 1, ['name' => 'updated page', 'html' => '<p>Updated content</p>']);

        $revisionView = $this->get($page->getUrl() . '/revision/' . $pageRevision->revision_number);
        $revisionView->assertStatus(200);
        $revisionView->assertSee('new revision content');
    }

    public function test_page_revision_preview_filters_html_content()
    {
        $this->asEditor();
        $page = $this->entities->page();
        $this->createRevisions($page, 1, ['name' => 'updated page', 'html' => '<script>dontwantthishere</script><style>dontwantthishere</style><p>expectthisthough</p>']);
        $pageRevision = $page->revisions->last();
        $this->createRevisions($page, 1, ['name' => 'updated page', 'html' => '<p>Updated content</p>']);

        $revisionView = $this->get($page->getUrl() . '/revision/' . $pageRevision->revision_number);
        $revisionView->assertStatus(200);
        $revisionView->assertSee('expectthisthough');
        $revisionView->assertDontSee('dontwantthishere');
    }

    public function test_page_revision_restore_updates_content()
    {
        $this->asEditor();
        $page = $this->entities->page();
        $this->createRevisions($page, 1, ['name' => 'updated page abc123', 'html' => '<p>new contente def456</p>']);
        $this->createRevisions($page, 1, ['name' => 'updated page again', 'html' => '<p>new content</p>']);
        $page = Page::query()->find($page->id);

        $pageView = $this->get($page->getUrl());
        $pageView->assertDontSee('abc123');
        $pageView->assertDontSee('def456');

        /** @var PageRevision $revToRestore */
        $revToRestore = $page->revisions()->where('name', 'like', '%abc123')->first();
        $restoreReq = $this->put($page->getUrl() . '/revision/' . $revToRestore->revision_number . '/restore');
        $page = Page::query()->find($page->id);

        $restoreReq->assertStatus(302);
        $restoreReq->assertRedirect($page->getUrl());

        $pageView = $this->get($page->getUrl());
        $pageView->assertSee('abc123');
        $pageView->assertSee('def456');
    }

    public function test_page_revision_restore_with_markdown_retains_markdown_content()
    {
        $this->asEditor();
        $page = $this->entities->page();
        $this->createRevisions($page, 1, ['name' => 'updated page abc123', 'markdown' => '## New Content def456']);
        $this->createRevisions($page, 1, ['name' => 'updated page again', 'markdown' => '## New Content Updated']);
        $page = Page::query()->find($page->id);

        $pageView = $this->get($page->getUrl());
        $pageView->assertDontSee('abc123');
        $pageView->assertDontSee('def456');

        /** @var PageRevision $revToRestore */
        $revToRestore = $page->revisions()->where('name', 'like', '%abc123')->first();
        $restoreReq = $this->put($page->getUrl() . '/revision/' . $revToRestore->revision_number . '/restore');
        $page = Page::query()->find($page->id);

        $restoreReq->assertStatus(302);
        $restoreReq->assertRedirect($page->getUrl());

        $pageView = $this->get($page->getUrl());
        $this->assertDatabaseHasEntityData('page', [
            'id'       => $page->id,
            'markdown' => '## New Content def456',
        ]);
        $pageView->assertSee('abc123');
        $pageView->assertSee('def456');
    }

    public function test_page_revision_restore_sets_new_revision_with_summary()
    {
        $this->asEditor();
        $page = $this->entities->page();
        $this->createRevisions($page, 1, ['name' => 'updated page abc123', 'html' => '<p>new contente def456</p>', 'changelog' => 'My first update']);
        $this->createRevisions($page, 1, ['html' => '<p>new content</p>']);
        $page->refresh();

        /** @var PageRevision $revToRestore */
        $revToRestore = $page->revisions()->where('name', 'like', '%abc123')->first();
        $this->put($page->getUrl() . '/revision/' . $revToRestore->revision_number . '/restore');
        $page->refresh();

        $this->assertDatabaseHas('page_revisions', [
            'page_id' => $page->id,
            'text'    => 'new contente def456',
            'changelog' => "Restored from #{$revToRestore->revision_number}; My first update",
        ]);

        $detail = "Revision #{$revToRestore->revision_number} (ID: {$revToRestore->id}) for page ID {$revToRestore->page_id}";
        $this->assertActivityExists(ActivityType::REVISION_RESTORE, null, $detail);
    }

    public function test_page_revision_restore_with_nonexistant_revision_results_in_404()
    {
        $page = $this->entities->page();
        $targetRevNumber = $page->revisions()->max('revision_number') + 1;

        $resp = $this->asEditor()->put($page->getUrl("/revision/{$targetRevNumber}/restore"));
        $resp->assertStatus(404);
    }

    public function test_page_revision_count_increments_on_update()
    {
        $page = $this->entities->page();
        $startCount = $page->revision_count;

        $this->createRevisions($page, 1);
        $page->refresh();

        $this->assertEquals($startCount + 1, $page->revision_count);
    }

    public function test_page_revision_count_will_stay_above_max_revision_number()
    {
        $page = $this->entities->page();
        $startCount = $page->revision_count;
        $this->createRevisions($page, 1);
        $newRevNum = $startCount + 100;

        /** @var PageRevision $revision */
        $revision = $page->revisions()->first();
        $revision->revision_number = $newRevNum;
        $revision->save();

        $this->createRevisions($page, 1);
        $page->refresh();

        $this->assertEquals($newRevNum + 1, $page->revision_count);
    }

    public function test_revision_count_shown_in_page_meta()
    {
        $page = $this->entities->page();
        $this->createRevisions($page, 2);

        $pageView = $this->asViewer()->get($page->getUrl());
        $pageView->assertSee('Revision #' . $page->revision_count);
    }

    public function test_revision_deletion()
    {
        $page = $this->entities->page();
        $this->createRevisions($page, 2);
        $beforeRevisionCount = $page->revisions->count();

        // Delete the first revision
        $revision = $page->revisions->get(1);
        $resp = $this->asEditor()->delete($revision->getUrl('/delete/'));
        $resp->assertRedirect($page->getUrl('/revisions'));

        $page->refresh();
        $afterRevisionCount = $page->revisions->count();

        $this->assertTrue($beforeRevisionCount === ($afterRevisionCount + 1));

        $detail = "Revision #{$revision->revision_number} (ID: {$revision->id}) for page ID {$revision->page_id}";
        $this->assertActivityExists(ActivityType::REVISION_DELETE, null, $detail);

        // Try to delete the latest revision
        $beforeRevisionCount = $page->revisions->count();
        $resp = $this->asEditor()->delete($page->currentRevision->getUrl('/delete/'));
        $resp->assertRedirect($page->getUrl('/revisions'));

        $page->refresh();
        $afterRevisionCount = $page->revisions->count();
        $this->assertTrue($beforeRevisionCount === $afterRevisionCount);
    }

    public function test_revision_limit_enforced()
    {
        config()->set('app.revision_limit', 2);
        $page = $this->entities->page();
        $this->createRevisions($page, 12);

        $revisionCount = $page->revisions()->count();
        $this->assertEquals(2, $revisionCount);
    }

    public function test_false_revision_limit_allows_many_revisions()
    {
        config()->set('app.revision_limit', false);
        $page = $this->entities->page();
        $this->createRevisions($page, 12);

        $revisionCount = $page->revisions()->count();
        $this->assertEquals(12, $revisionCount);
    }

    public function test_revision_list_shows_editor_type()
    {
        $page = $this->entities->page();
        $this->createRevisions($page, 1, ['html' => 'new page html']);

        $resp = $this->asAdmin()->get($page->refresh()->getUrl('/revisions'));
        $this->withHtml($resp)->assertElementContains('.item-list-row > div:nth-child(2)', 'WYSIWYG)');
        $this->withHtml($resp)->assertElementNotContains('.item-list-row > div:nth-child(2)', 'Markdown)');

        $this->createRevisions($page, 1, ['markdown' => '# Some markdown content']);
        $resp = $this->get($page->refresh()->getUrl('/revisions'));
        $this->withHtml($resp)->assertElementContains('.item-list-row > div:nth-child(2)', 'Markdown)');
    }

    public function test_revision_changes_link_not_shown_for_oldest_revision()
    {
        $page = $this->entities->page();
        $this->createRevisions($page, 3, ['html' => 'new page html']);

        $resp = $this->asAdmin()->get($page->refresh()->getUrl('/revisions'));
        $html = $this->withHtml($resp);

        $html->assertElementNotExists('.item-list > .item-list-row:last-child a[href*="/changes"]');
        $html->assertElementContains('.item-list > .item-list-row:nth-child(2)', 'Changes');
    }

    public function test_revision_changes_view_shows_diff()
    {
        $this->asEditor();
        $page = $this->entities->page();
        $this->createRevisions($page, 1, ['name' => 'updated page', 'html' => '<p id="bkmrk-hello">Hello there dog</p>']);
        $this->createRevisions($page, 1, ['name' => 'updated page', 'html' => '<p id="bkmrk-hello">Hello there cat</p>']);

        /** @var PageRevision $pageRevision */
        $pageRevision = $page->revisions()->orderBy('id', 'desc')->first();
        $revisionView = $this->get("{$page->getUrl()}/revision/{$pageRevision->revision_number}/changes");
        $revisionView->assertStatus(200);
        $revisionView->assertSee('<p id="bkmrk-hello">Hello there <del class="diffmod">dog</del><ins class="diffmod">cat</ins></p>', false);
    }

    public function test_revision_changes_view_filters_html_content()
    {
        $this->asEditor();
        $page = $this->entities->page();
        $html = '<script>dontwantthishere</script><style>dontwantthishere</style><p>expectthisthough</p>';
        $this->createRevisions($page, 1, ['name' => 'updated page', 'html' => $html]);
        $this->createRevisions($page, 1, ['name' => 'updated page', 'html' => $html]);

        /** @var PageRevision $pageRevision */
        $pageRevision = $page->revisions()->orderBy('id', 'desc')->first();
        $revisionView = $this->get("{$page->getUrl()}/revision/{$pageRevision->revision_number}/changes");
        $revisionView->assertStatus(200);
        $revisionView->assertSee('expectthisthough');
        $revisionView->assertDontSee('dontwantthishere');
    }

    public function test_access_to_revision_operation_requires_revision_view_all_permission()
    {
        $editor = $this->users->editor();
        $this->actingAs($editor);

        $page = $this->entities->page();
        $this->createRevisions($page, 3);
        /** @var PageRevision $revision */
        $revision = $page->revisions()->orderBy('id', 'desc')->first();

        $this->get($page->getUrl())->assertSee($page->getUrl('/revisions'), false);
        $this->get($page->getUrl('/revisions'))->assertOk();
        $this->get($revision->getUrl())->assertOk();
        $this->get($revision->getUrl('/changes'))->assertOk();
        $this->put($revision->getUrl('/restore'))->assertRedirect($page->getUrl());
        $this->delete($revision->getUrl('/delete'))->assertRedirect($page->getUrl('/revisions'));

        $this->permissions->removeUserRolePermissions($editor, [Permission::RevisionViewAll]);

        $this->get($page->getUrl())->assertDontSee($page->getUrl('/revisions'), false);
        $this->assertPermissionError($this->get($page->getUrl('/revisions')));
        $this->assertPermissionError($this->get($revision->getUrl()));
        $this->assertPermissionError($this->get($revision->getUrl('/changes')));
        $this->assertPermissionError($this->put($revision->getUrl('/restore')));
        $this->assertPermissionError($this->delete($revision->getUrl('/delete')));
    }

    public function test_revision_restore_action_only_visible_with_permission()
    {
        $page = $this->entities->page();
        $this->createRevisions($page, 2);

        $viewer = $this->users->viewer();
        $this->actingAs($viewer);
        $respHtml = $this->withHtml($this->get($page->getUrl('/revisions')));
        $respHtml->assertElementNotContains('.actions a', 'Restore');
        $respHtml->assertElementNotExists('form[action$="/restore"]');

        $this->permissions->grantUserRolePermissions($viewer, ['page-update-all']);

        $respHtml = $this->withHtml($this->get($page->getUrl('/revisions')));
        $respHtml->assertElementContains('.actions a', 'Restore');
        $respHtml->assertElementExists('form[action$="/restore"]');
    }

    public function test_revision_delete_action_only_visible_with_permission()
    {
        $page = $this->entities->page();
        $this->createRevisions($page, 2);

        $viewer = $this->users->viewer();
        $this->actingAs($viewer);
        $respHtml = $this->withHtml($this->get($page->getUrl('/revisions')));
        $respHtml->assertElementNotContains('.actions a', 'Delete');
        $respHtml->assertElementNotExists('form[action$="/delete"]');

        $this->permissions->grantUserRolePermissions($viewer, ['page-delete-all']);

        $respHtml = $this->withHtml($this->get($page->getUrl('/revisions')));
        $respHtml->assertElementContains('.actions a', 'Delete');
        $respHtml->assertElementExists('form[action$="/delete"]');
    }

    public function test_revision_number_is_always_above_others()
    {
        $page = $this->entities->page();
        $this->createRevisions($page, 5);
        $page->revision_count = 1;
        $page->save();


        $maxNum = $page->revisions()->max('revision_number');
        $this->assertEquals(6, $maxNum);

        $this->asEditor()->put($page->getUrl(), [
            'name' => 'Another page update',
            'html' => '<p>Another page update</p>',
            'changelog' => 'Updated again'
        ]);

        $maxNum = $page->revisions()->max('revision_number');
        $this->assertEquals(7, $maxNum);
    }

    protected function createRevisions(Page $page, int $times, array $attrs = []): void
    {
        $user = user();

        for ($i = 0; $i < $times; $i++) {
            $data = ['name' => 'Page update' . $i, 'changelog' => 'Update entry' . $i];
            if (!isset($attrs['markdown'])) {
                $data['html'] = '<p>My update page</p>';
            }
            $resp = $this->asAdmin()->put($page->getUrl(), array_merge($data, $attrs));
            $page->refresh();
        }

        $this->actingAs($user);
    }
}
