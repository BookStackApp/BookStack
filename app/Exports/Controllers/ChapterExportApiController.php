<?php

namespace BookStack\Exports\Controllers;

use BookStack\Entities\Queries\ChapterQueries;
use BookStack\Exports\ExportFormatter;
use BookStack\Exports\ZipExports\ZipExportBuilder;
use BookStack\Http\ApiController;
use BookStack\Permissions\Permission;
use Throwable;

class ChapterExportApiController extends ApiController
{
    public function __construct(
        protected ExportFormatter $exportFormatter,
        protected ChapterQueries $queries,
    ) {
        $this->middleware(Permission::ContentExport->middleware());
    }

    /**
     * Export a chapter as a PDF file.
     *
     * @throws Throwable
     */
    public function exportPdf(string $id)
    {
        $chapter = $this->queries->findVisibleByIdOrFail(intval($id));
        $pdfContent = $this->exportFormatter->chapterToPdf($chapter);

        return $this->createDownload()->directly($pdfContent, $chapter->slug . '.pdf');
    }

    /**
     * Export a chapter as a contained HTML file.
     *
     * @throws Throwable
     */
    public function exportHtml(string $id)
    {
        $chapter = $this->queries->findVisibleByIdOrFail(intval($id));
        $htmlContent = $this->exportFormatter->chapterToContainedHtml($chapter);

        return $this->createDownload()->directly($htmlContent, $chapter->slug . '.html');
    }

    /**
     * Export a chapter as a plain text file.
     */
    public function exportPlainText(string $id)
    {
        $chapter = $this->queries->findVisibleByIdOrFail(intval($id));
        $textContent = $this->exportFormatter->chapterToPlainText($chapter);

        return $this->createDownload()->directly($textContent, $chapter->slug . '.txt');
    }

    /**
     * Export a chapter as a markdown file.
     */
    public function exportMarkdown(string $id)
    {
        $chapter = $this->queries->findVisibleByIdOrFail(intval($id));
        $markdown = $this->exportFormatter->chapterToMarkdown($chapter);

        return $this->createDownload()->directly($markdown, $chapter->slug . '.md');
    }

    /**
     * Export a chapter as a contained ZIP file.
     */
    public function exportZip(ZipExportBuilder $builder, string $id)
    {
        $chapter = $this->queries->findVisibleByIdOrFail(intval($id));
        $zip = $builder->buildForChapter($chapter);

        return $this->createDownload()->streamedFileDirectly($zip, $chapter->slug . '.zip', true);
    }
}
