<?php

namespace BookStack\Exports\Controllers;

use BookStack\Entities\Queries\PageQueries;
use BookStack\Exports\ExportFormatter;
use BookStack\Exports\ZipExports\ZipExportBuilder;
use BookStack\Http\ApiController;
use BookStack\Permissions\Permission;
use Throwable;

class PageExportApiController extends ApiController
{
    public function __construct(
        protected ExportFormatter $exportFormatter,
        protected PageQueries $queries,
    ) {
        $this->middleware(Permission::ContentExport->middleware());
    }

    /**
     * Export a page as a PDF file.
     *
     * @throws Throwable
     */
    public function exportPdf(string $id)
    {
        $page = $this->queries->findVisibleByIdOrFail(intval($id));
        $pdfContent = $this->exportFormatter->pageToPdf($page);

        return $this->createDownload()->directly($pdfContent, $page->slug . '.pdf');
    }

    /**
     * Export a page as a contained HTML file.
     *
     * @throws Throwable
     */
    public function exportHtml(string $id)
    {
        $page = $this->queries->findVisibleByIdOrFail(intval($id));
        $htmlContent = $this->exportFormatter->pageToContainedHtml($page);

        return $this->createDownload()->directly($htmlContent, $page->slug . '.html');
    }

    /**
     * Export a page as a plain text file.
     */
    public function exportPlainText(string $id)
    {
        $page = $this->queries->findVisibleByIdOrFail(intval($id));
        $textContent = $this->exportFormatter->pageToPlainText($page);

        return $this->createDownload()->directly($textContent, $page->slug . '.txt');
    }

    /**
     * Export a page as a markdown file.
     */
    public function exportMarkdown(string $id)
    {
        $page = $this->queries->findVisibleByIdOrFail(intval($id));
        $markdown = $this->exportFormatter->pageToMarkdown($page);

        return $this->createDownload()->directly($markdown, $page->slug . '.md');
    }

    /**
     * Export a page as a contained ZIP file.
     */
    public function exportZip(ZipExportBuilder $builder, string $id)
    {
        $page = $this->queries->findVisibleByIdOrFail(intval($id));
        $zip = $builder->buildForPage($page);

        return $this->createDownload()->streamedFileDirectly($zip, $page->slug . '.zip', true);
    }
}
