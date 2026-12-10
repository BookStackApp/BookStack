<?php

namespace BookStack\Exports\Controllers;

use BookStack\Entities\Queries\BookQueries;
use BookStack\Exports\ExportFormatter;
use BookStack\Exports\ZipExports\ZipExportBuilder;
use BookStack\Http\ApiController;
use BookStack\Permissions\Permission;
use Throwable;

class BookExportApiController extends ApiController
{
    public function __construct(
        protected ExportFormatter $exportFormatter,
        protected BookQueries $queries,
    ) {
        $this->middleware(Permission::ContentExport->middleware());
    }

    /**
     * Export a book as a PDF file.
     *
     * @throws Throwable
     */
    public function exportPdf(string $id)
    {
        $book = $this->queries->findVisibleByIdOrFail(intval($id));
        $pdfContent = $this->exportFormatter->bookToPdf($book);

        return $this->createDownload()->directly($pdfContent, $book->slug . '.pdf');
    }

    /**
     * Export a book as a contained HTML file.
     *
     * @throws Throwable
     */
    public function exportHtml(string $id)
    {
        $book = $this->queries->findVisibleByIdOrFail(intval($id));
        $htmlContent = $this->exportFormatter->bookToContainedHtml($book);

        return $this->createDownload()->directly($htmlContent, $book->slug . '.html');
    }

    /**
     * Export a book as a plain text file.
     */
    public function exportPlainText(string $id)
    {
        $book = $this->queries->findVisibleByIdOrFail(intval($id));
        $textContent = $this->exportFormatter->bookToPlainText($book);

        return $this->createDownload()->directly($textContent, $book->slug . '.txt');
    }

    /**
     * Export a book as a markdown file.
     */
    public function exportMarkdown(string $id)
    {
        $book = $this->queries->findVisibleByIdOrFail(intval($id));
        $markdown = $this->exportFormatter->bookToMarkdown($book);

        return $this->createDownload()->directly($markdown, $book->slug . '.md');
    }

    /**
     * Export a book as a contained ZIP export file.
     */
    public function exportZip(ZipExportBuilder $builder, string $id)
    {
        $book = $this->queries->findVisibleByIdOrFail(intval($id));
        $zip = $builder->buildForBook($book);

        return $this->createDownload()->streamedFileDirectly($zip, $book->slug . '.zip', true);
    }
}
