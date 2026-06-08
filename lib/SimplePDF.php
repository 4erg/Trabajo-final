<?php
class SimplePDF
{
    private string $title;
    private string $orientation;

    private array $legacyLines = [];
    private ?array $styledReport = null;

    private array $pages = [];
    private string $currentPageContent = '';
    private float $pageWidth = 595.0;
    private float $pageHeight = 842.0;
    private float $margin = 32.0;
    private float $cursorY = 0.0;
    private bool $firstPage = true;

    public function __construct(string $title = 'Reporte', string $orientation = 'P')
    {
        $this->title = $title;
        $this->orientation = strtoupper($orientation) === 'L' ? 'L' : 'P';
    }

    public function addLine(string $text = ''): void
    {
        $text = trim($text);
        if ($text === '') {
            $this->legacyLines[] = '';
            return;
        }

        $text = $this->normalize($text);
        $wrapWidth = $this->orientation === 'L' ? 120 : 92;
        $chunks = preg_split('/\r\n|\r|\n/', wordwrap($text, $wrapWidth, "\n", true)) ?: [];
        foreach ($chunks as $chunk) {
            $this->legacyLines[] = $chunk;
        }
    }

    public function renderTableReport(array $meta, array $columns, array $rows, string $filename = 'reporte.pdf'): void
    {
        $this->styledReport = [
            'meta' => $meta,
            'columns' => $columns,
            'rows' => $rows,
        ];

        $this->output($filename);
    }

    public function output(string $filename = 'reporte.pdf'): void
    {
        if ($this->styledReport !== null) {
            $pdf = $this->buildStyledPdf();
        } else {
            $pdf = $this->buildLegacyPdf();
        }

        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Content-Length: ' . strlen($pdf));
        echo $pdf;
        exit;
    }

    private function buildLegacyPdf(): string
    {
        [$pageWidth, $pageHeight] = $this->orientation === 'L'
            ? [842, 595]
            : [595, 842];

        $topY = $pageHeight - 45;
        $content = "BT\n";
        $content .= "/F1 14 Tf\n50 " . $topY . " Td\n";
        $content .= $this->pdfText($this->normalize($this->title)) . " Tj\n0 -22 Td\n";
        $content .= "/F2 9 Tf\n";

        foreach ($this->legacyLines as $line) {
            $content .= $this->pdfText($line) . " Tj\n0 -13 Td\n";
        }

        $content .= "ET";

        return $this->assemblePdf([$content], $pageWidth, $pageHeight);
    }

    private function buildStyledPdf(): string
    {
        [$this->pageWidth, $this->pageHeight] = $this->orientation === 'L'
            ? [842.0, 595.0]
            : [595.0, 842.0];

        $this->pages = [];
        $this->currentPageContent = '';
        $this->firstPage = true;

        $report = $this->styledReport ?? [];
        $meta = $report['meta'] ?? [];
        $columns = $report['columns'] ?? [];
        $rows = $report['rows'] ?? [];

        $this->startPage();
        $this->drawHeaderBanner();
        $this->drawMetaPanel($meta);
        $this->drawTableHeader($columns);

        foreach ($rows as $row) {
            $height = $this->measureRowHeight($columns, $row);
            if ($this->cursorY - $height < $this->margin + 18) {
                $this->finishPage();
                $this->firstPage = false;
                $this->startPage();
                $this->drawHeaderBanner();
                $this->drawTableHeader($columns);
            }

            $this->drawTableRow($columns, $row, $height);
            $this->cursorY -= $height;
        }

        $this->finishPage();

        $pdfPages = [];
        $totalPages = count($this->pages);
        foreach ($this->pages as $index => $pageContent) {
            $pdfPages[] = $pageContent . $this->drawFooter($index + 1, $totalPages);
        }

        return $this->assemblePdf($pdfPages, $this->pageWidth, $this->pageHeight);
    }

    private function startPage(): void
    {
        $this->currentPageContent = '';
        $this->cursorY = $this->firstPage ? $this->pageHeight - 128.0 : $this->pageHeight - 86.0;
    }

    private function finishPage(): void
    {
        $this->pages[] = $this->currentPageContent;
        $this->currentPageContent = '';
    }

    private function drawHeaderBanner(): void
    {
        $bandHeight = 52.0;
        $bandY = $this->pageHeight - $bandHeight;

        $this->addRect(0, $bandY, $this->pageWidth, $bandHeight, [16, 36, 78], [16, 36, 78], 0.0, true);
        $this->addRect(0, $bandY, $this->pageWidth, 5.0, [37, 166, 154], [37, 166, 154], 0.0, true);
        $this->addText(34, $this->pageHeight - 21, $this->normalize($this->title), 'F1', 16, [255, 255, 255]);
        $this->addText(
            $this->pageWidth - 220,
            $this->pageHeight - 21,
            'TecnoSoluciones S.A.',
            'F1',
            10,
            [189, 214, 245],
            'right'
        );
    }

    private function drawMetaPanel(array $meta): void
    {
        $panelX = 34.0;
        $panelY = $this->pageHeight - 118.0;
        $panelW = $this->pageWidth - 68.0;
        $panelH = 58.0;

        $this->addRect($panelX, $panelY, $panelW, $panelH, [246, 248, 252], [214, 221, 232], 0.8, true);
        $this->addText($panelX + 12, $panelY + 42, 'Resumen del reporte', 'F1', 10, [16, 36, 78]);

        $items = array_values(array_filter($meta, static function ($item) {
            return isset($item['label'], $item['value']) && trim((string) $item['label']) !== '' && trim((string) $item['value']) !== '';
        }));

        $count = max(1, count($items));
        $innerX = $panelX + 12.0;
        $innerW = $panelW - 24.0;
        $gap = 10.0;
        $cellW = ($innerW - ($gap * ($count - 1))) / $count;

        foreach ($items as $index => $item) {
            $label = isset($item['label']) ? trim((string) $item['label']) : '';
            $value = isset($item['value']) ? trim((string) $item['value']) : '';
            $x = $innerX + ($index * ($cellW + $gap));

            $this->addRect($x, $panelY + 11.0, $cellW, 30.0, [255, 255, 255], [214, 221, 232], 0.6, true);
            $this->addText($x + 10, $panelY + 31.0, $label, 'F1', 8.6, [52, 64, 82]);
            $this->addText($x + 10, $panelY + 20.0, $value, 'F2', 9.5, [16, 36, 78]);
        }
    }

    private function drawTableHeader(array $columns): void
    {
        $headerTop = $this->firstPage ? $this->pageHeight - 140.0 : $this->pageHeight - 98.0;
        $headerHeight = 26.0;
        $x = $this->margin;

        foreach ($columns as $column) {
            $width = (float) ($column['width'] ?? 80);
            $align = (string) ($column['align'] ?? 'left');
            $label = $this->normalize((string) ($column['label'] ?? ''));
            $labelWidth = $this->estimateTextWidth($label, 9.5, true);
            $textX = $x + 8.0;
            if ($align === 'center') {
                $textX = $x + ($width - $labelWidth) / 2.0;
            } elseif ($align === 'right') {
                $textX = $x + $width - 8.0 - $labelWidth;
            }

            $this->addRect($x, $headerTop - $headerHeight, $width, $headerHeight, [16, 36, 78], [255, 255, 255], 0.6, true);
            $this->addText($textX, $headerTop - 16, $label, 'F1', 9.2, [255, 255, 255]);
            $x += $width;
        }

        $this->addRect($this->margin, $headerTop - $headerHeight, $x - $this->margin, $headerHeight, null, [255, 255, 255], 0.0, false);
        $this->cursorY = $headerTop - $headerHeight - 4.0;
    }

    private function drawTableRow(array $columns, array $row, float $rowHeight): void
    {
        $x = $this->margin;
        $yTop = $this->cursorY;
        $isAlternate = (((int) floor(($this->pageHeight - $yTop) / $rowHeight)) % 2) === 0;
        $rowFill = $isAlternate ? [250, 252, 255] : [242, 246, 250];

        $this->addRect($this->margin, $yTop - $rowHeight, array_sum(array_map(static function ($column) {
            return (float) ($column['width'] ?? 80);
        }, $columns)), $rowHeight, $rowFill, [219, 226, 235], 0.5, true);

        foreach ($columns as $index => $column) {
            $width = (float) ($column['width'] ?? 80);
            $align = (string) ($column['align'] ?? 'left');
            $type = (string) ($column['type'] ?? '');
            $text = $this->normalize((string) ($row[$index] ?? ''));

            $this->addRect($x, $yTop - $rowHeight, $width, $rowHeight, null, [219, 226, 235], 0.5, false);

            if ($type === 'status') {
                $this->drawStatusBadge($x, $yTop - $rowHeight, $width, $rowHeight, $text);
            } else {
                $this->drawCellText($x, $yTop, $width, $rowHeight, $text, $align);
            }

            $x += $width;
        }
    }

    private function drawStatusBadge(float $x, float $y, float $w, float $h, string $text): void
    {
        $badge = $this->statusPalette($text);
        $badgeW = min($w - 12.0, max(54.0, $this->estimateTextWidth($text, 8.0, true) + 16.0));
        $badgeX = $x + ($w - $badgeW) / 2.0;
        $badgeY = $y + ($h - 15.0) / 2.0;

        $this->addRect($badgeX, $badgeY, $badgeW, 15.0, $badge['fill'], $badge['stroke'], 0.6, true);
        $this->addText($badgeX + 8, $badgeY + 9.5, $text, 'F1', 8.0, $badge['text']);
    }

    private function drawCellText(float $x, float $yTop, float $w, float $h, string $text, string $align): void
    {
        $paddingX = 8.0;
        $paddingTop = 6.0;
        $paddingBottom = 5.0;
        $fontSize = 8.6;
        $usableWidth = max(20.0, $w - ($paddingX * 2));
        $lines = $this->wrapText($text, $usableWidth, $fontSize);
        $lineHeight = 10.5;
        $textBlockHeight = count($lines) * $lineHeight;
        $startY = $yTop - $paddingTop - ($h - $paddingTop - $paddingBottom - $textBlockHeight) / 2.0;
        $startY = min($startY, $yTop - $paddingTop);

        foreach ($lines as $lineIndex => $line) {
            $lineWidth = $this->estimateTextWidth($line, $fontSize, false);
            $drawX = $x + $paddingX;
            if ($align === 'right') {
                $drawX = $x + $w - $paddingX - $lineWidth;
            } elseif ($align === 'center') {
                $drawX = $x + ($w - $lineWidth) / 2.0;
            }

            $drawY = $startY - ($lineIndex * $lineHeight);
            $this->addText($drawX, $drawY, $line, 'F2', $fontSize, [43, 54, 68]);
        }
    }

    private function measureRowHeight(array $columns, array $row): float
    {
        $maxLines = 1;
        foreach ($columns as $index => $column) {
            $width = (float) ($column['width'] ?? 80);
            $type = (string) ($column['type'] ?? '');
            $text = $this->normalize((string) ($row[$index] ?? ''));
            if ($type === 'status') {
                continue;
            }

            $usableWidth = max(20.0, $width - 16.0);
            $lines = $this->wrapText($text, $usableWidth, 9.0);
            $maxLines = max($maxLines, count($lines));
        }

        return max(26.0, ($maxLines * 10.5) + 10.0);
    }

    private function wrapText(string $text, float $usableWidth, float $fontSize): array
    {
        $text = trim($this->normalize($text));
        if ($text === '') {
            return [''];
        }

        $approxCharWidth = max(4.5, $fontSize * 0.53);
        $maxChars = max(10, (int) floor($usableWidth / $approxCharWidth));
        $wrapped = wordwrap($text, $maxChars, "\n", true);
        $lines = preg_split('/\r\n|\r|\n/', $wrapped) ?: [$text];
        return array_values(array_filter($lines, static fn ($line) => $line !== ''));
    }

    private function drawFooter(int $pageNumber, int $totalPages): string
    {
        $footerY = 18.0;
        $left = $this->normalize('TecnoSoluciones S.A. - Reporte generado automaticamente');
        $right = 'Pagina ' . $pageNumber . ' de ' . $totalPages;

        $content = '';
        $content .= "BT\n";
        $content .= "/F2 8 Tf\n";
        $content .= "0.35 0.41 0.49 rg\n";
        $content .= "1 0 0 1 34 " . $footerY . " Tm\n";
        $content .= $this->pdfText($left) . " Tj\n";
        $content .= "ET\n";

        $content .= "BT\n";
        $content .= "/F2 8 Tf\n";
        $content .= "0.35 0.41 0.49 rg\n";
        $content .= "1 0 0 1 " . ($this->pageWidth - 120) . " " . $footerY . " Tm\n";
        $content .= $this->pdfText($right) . " Tj\n";
        $content .= "ET\n";

        return $content;
    }

    private function assemblePdf(array $pageContents, float $pageWidth, float $pageHeight): string
    {
        $objects = [];
        $pageCount = count($pageContents);
        $pageObjNumber = 3;
        $contentObjNumber = 3 + $pageCount;
        $fontBoldObj = 3 + ($pageCount * 2);
        $fontRegularObj = $fontBoldObj + 1;

        $objects[] = "1 0 obj\n<< /Type /Catalog /Pages 2 0 R >>\nendobj\n";
        $objects[] = "2 0 obj\n<< /Type /Pages /Kids [" . $this->pageKids($pageCount) . "] /Count " . $pageCount . " >>\nendobj\n";

        foreach ($pageContents as $index => $pageContent) {
            $pageNumber = $pageObjNumber + $index;
            $contentNumber = $contentObjNumber + $index;
            $objects[] = $pageNumber . " 0 obj\n<< /Type /Page /Parent 2 0 R /MediaBox [0 0 " . $pageWidth . " " . $pageHeight . "] /Resources << /Font << /F1 " . $fontBoldObj . " 0 R /F2 " . $fontRegularObj . " 0 R >> >> /Contents " . $contentNumber . " 0 R >>\nendobj\n";
        }

        foreach ($pageContents as $index => $pageContent) {
            $contentNumber = $contentObjNumber + $index;
            $objects[] = $contentNumber . " 0 obj\n<< /Length " . strlen($pageContent) . " >>\nstream\n" . $pageContent . "\nendstream\nendobj\n";
        }

        $objects[] = $fontBoldObj . " 0 obj\n<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold >>\nendobj\n";
        $objects[] = $fontRegularObj . " 0 obj\n<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>\nendobj\n";

        $pdf = "%PDF-1.4\n";
        $offsets = [0];
        foreach ($objects as $object) {
            $offsets[] = strlen($pdf);
            $pdf .= $object;
        }

        $xref = strlen($pdf);
        $pdf .= "xref\n0 " . (count($objects) + 1) . "\n";
        $pdf .= "0000000000 65535 f \n";
        for ($i = 1; $i <= count($objects); $i++) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$i]);
        }

        $pdf .= "trailer\n<< /Size " . (count($objects) + 1) . " /Root 1 0 R >>\n";
        $pdf .= "startxref\n" . $xref . "\n%%EOF";

        return $pdf;
    }

    private function pageKids(int $count): string
    {
        $kids = [];
        for ($i = 0; $i < $count; $i++) {
            $kids[] = (3 + $i) . ' 0 R';
        }

        return implode(' ', $kids);
    }

    private function addRect(
        float $x,
        float $y,
        float $w,
        float $h,
        ?array $fillColor,
        ?array $strokeColor,
        float $lineWidth,
        bool $filled
    ): void {
        if ($lineWidth > 0) {
            $this->currentPageContent .= sprintf("%.2f w\n", $lineWidth);
        }

        if ($fillColor !== null) {
            $this->currentPageContent .= sprintf(
                "%.3f %.3f %.3f rg\n",
                $fillColor[0] / 255,
                $fillColor[1] / 255,
                $fillColor[2] / 255
            );
        }

        if ($strokeColor !== null) {
            $this->currentPageContent .= sprintf(
                "%.3f %.3f %.3f RG\n",
                $strokeColor[0] / 255,
                $strokeColor[1] / 255,
                $strokeColor[2] / 255
            );
        }

        $this->currentPageContent .= sprintf("%.2f %.2f %.2f %.2f re\n", $x, $y, $w, $h);
        if ($fillColor !== null && $strokeColor !== null && $filled) {
            $this->currentPageContent .= "B\n";
        } elseif ($fillColor !== null && $filled) {
            $this->currentPageContent .= "f\n";
        } else {
            $this->currentPageContent .= "S\n";
        }
    }

    private function addText(
        float $x,
        float $y,
        string $text,
        string $font,
        float $size,
        array $color,
        string $align = 'left'
    ): void {
        $text = $this->normalize($text);
        if ($text === '') {
            return;
        }

        $this->currentPageContent .= "BT\n";
        $this->currentPageContent .= "/" . $font . " " . $this->trimNumber($size) . " Tf\n";
        $this->currentPageContent .= sprintf(
            "%.3f %.3f %.3f rg\n",
            $color[0] / 255,
            $color[1] / 255,
            $color[2] / 255
        );
        $drawX = $x;
        if ($align === 'center') {
            $drawX = $x;
        } elseif ($align === 'right') {
            $drawX = $x;
        }
        $this->currentPageContent .= sprintf("1 0 0 1 %.2f %.2f Tm\n", $drawX, $y);
        $this->currentPageContent .= $this->pdfText($text) . " Tj\n";
        $this->currentPageContent .= "ET\n";
    }

    private function trimNumber(float $number): string
    {
        $formatted = rtrim(rtrim(number_format($number, 2, '.', ''), '0'), '.');
        return $formatted === '' ? '0' : $formatted;
    }

    private function pdfText(string $text): string
    {
        $text = str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $text);
        return '(' . $text . ')';
    }

    private function normalize(string $text): string
    {
        $converted = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $text);
        if ($converted === false) {
            $converted = $text;
        }

        return preg_replace('/[^\x20-\x7E]/', '', $converted) ?? '';
    }

    private function estimateTextWidth(string $text, float $fontSize, bool $bold = false): float
    {
        $text = $this->normalize($text);
        $factor = $bold ? 0.58 : 0.52;
        return strlen($text) * $fontSize * $factor;
    }

    private function statusPalette(string $text): array
    {
        $normalized = strtolower($this->normalize($text));
        if (str_contains($normalized, 'activo')) {
            return [
                'fill' => [225, 245, 236],
                'stroke' => [60, 179, 113],
                'text' => [27, 94, 32],
            ];
        }

        if (str_contains($normalized, 'inactivo')) {
            return [
                'fill' => [250, 232, 232],
                'stroke' => [231, 76, 60],
                'text' => [127, 23, 24],
            ];
        }

        if (str_contains($normalized, 'pendiente')) {
            return [
                'fill' => [255, 243, 205],
                'stroke' => [243, 156, 18],
                'text' => [120, 90, 15],
            ];
        }

        if (str_contains($normalized, 'proceso')) {
            return [
                'fill' => [225, 236, 255],
                'stroke' => [52, 152, 219],
                'text' => [25, 80, 130],
            ];
        }

        return [
            'fill' => [235, 239, 244],
            'stroke' => [141, 155, 179],
            'text' => [60, 66, 74],
        ];
    }
}
