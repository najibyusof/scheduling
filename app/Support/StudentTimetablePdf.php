<?php

namespace App\Support;

use Barryvdh\DomPDF\Facade\Pdf;
use Dompdf\Adapter\CPDF;
use Illuminate\Support\Collection;

class StudentTimetablePdf
{
    private const MARGIN = 24.0;
    private const TABLE_BOTTOM_MARGIN = 24.0;
    private const HEADER_LINE_Y = 62.0;
    private const TABLE_TOP_Y = 70.0;
    private const TABLE_HEADER_HEIGHT = 18.0;
    private const ROW_HEIGHT = 11.5;
    private const FONT_SIZE = 7.5;
    private const MIN_FONT_SIZE = 6.0;
    private const CELL_PADDING = 2.0;

    private CPDF $canvas;
    private string $font;
    private string $boldFont;
    private float $pageWidth;
    private float $pageHeight;
    private float $fontSize = self::FONT_SIZE;
    private float $y = 0.0;
    private float $tableTopY = 0.0;
    private array $columns;
    private array $columnX = [];
    private array $columnWidth = [];
    private array $columnFits = [];
    private array $headerLines = [];
    private ?string $logoPath = null;
    private bool $logoIsTemporary = false;

    public function generate(
        Collection $datas,
        string $campusName = '',
        string $campusCode = '',
        string $facultyName = '',
        string $facultyCode = ''
    ): string {
        $wrapper = Pdf::loadHTML('');
        $dompdf = $wrapper->getDomPDF();
        $dompdf->setPaper('A4', 'landscape');

        $this->canvas = new CPDF('a4', 'landscape', $dompdf);
        $dompdf->setCanvas($this->canvas);

        $fontMetrics = $dompdf->getFontMetrics();
        $this->font = $fontMetrics->getFont('DejaVu Sans', 'normal');
        $this->boldFont = $fontMetrics->getFont('DejaVu Sans', 'bold');
        $this->pageWidth = $this->canvas->get_width();
        $this->pageHeight = $this->canvas->get_height();

        $this->columns = [
            'session' => [
                'label' => 'Academic Session',
                'value' => fn ($row) => $row->academic_session_name,
            ],
            'course' => [
                'label' => 'Course',
                'value' => fn ($row) => $row->subject_code.' - '.$row->subject_name,
            ],
            'day' => [
                'label' => 'Day',
                'value' => fn ($row) => $row->day,
            ],
            'start' => [
                'label' => 'Start Time',
                'value' => fn ($row) => $row->start_time,
            ],
            'end' => [
                'label' => 'End Time',
                'value' => fn ($row) => $row->end_time,
            ],
            'group' => [
                'label' => 'Group',
                'value' => fn ($row) => $row->classes_name.' ('.$row->groups_name.')',
            ],
            'room' => [
                'label' => 'Room',
                'value' => fn ($row) => $row->name,
            ],
            'lecturer' => [
                'label' => 'Lecturer',
                'value' => fn ($row) => $row->lecturer,
            ],
        ];

        $this->headerLines = array_values(array_filter([
            $this->filterLabel($campusCode, $campusName),
            $this->filterLabel($facultyCode, $facultyName),
        ], fn ($line) => $line !== ''));

        $this->prepareColumns($datas);
        $this->logoPath = $this->prepareLogo();

        try {
            $this->drawPageHeader();
            $this->drawTableHeader();

            $bottom = $this->pageHeight - self::TABLE_BOTTOM_MARGIN;

            foreach ($datas as $row) {
                if ($this->y + self::ROW_HEIGHT > $bottom) {
                    $this->drawPageGrid();
                    $this->canvas->new_page();
                    $this->drawPageHeader();
                    $this->drawTableHeader();
                }

                $this->drawRow($row);
            }

            $this->drawPageGrid();

            return $this->canvas->get_cpdf()->output();
        } finally {
            if ($this->logoIsTemporary && $this->logoPath !== null && is_file($this->logoPath)) {
                @unlink($this->logoPath);
            }
        }
    }

    private function filterLabel(string $code, string $name): string
    {
        if ($code !== '' && $name !== '') {
            return $code.' - '.$name;
        }

        return $name !== '' ? $name : $code;
    }

    private function prepareColumns(Collection $datas): void
    {
        $availableWidth = $this->pageWidth - (2 * self::MARGIN);

        do {
            $weights = [];

            foreach ($this->columns as $key => $column) {
                $maxWidth = $this->canvas->get_text_width($column['label'], $this->boldFont, $this->fontSize);

                foreach ($datas as $row) {
                    $text = (string) $column['value']($row);
                    $maxWidth = max($maxWidth, $this->canvas->get_text_width($text, $this->font, $this->fontSize));
                }

                $weights[$key] = $maxWidth + (2 * self::CELL_PADDING) + 2;
            }

            $totalWeight = array_sum($weights);

            if ($totalWeight <= $availableWidth || $this->fontSize <= self::MIN_FONT_SIZE) {
                break;
            }

            $this->fontSize -= 0.5;
        } while (true);

        $this->columnX = [];
        $this->columnWidth = [];
        $this->columnFits = [];

        $x = self::MARGIN;
        foreach ($weights as $key => $weight) {
            $width = $availableWidth * $weight / $totalWeight;

            $this->columnX[$key] = $x;
            $this->columnWidth[$key] = $width;
            $this->columnFits[$key] = $totalWeight <= $availableWidth;
            $x += $width;
        }
    }

    private function prepareLogo(): ?string
    {
        $logoPath = public_path('images/scheduling_logo.png');

        if (!is_file($logoPath)) {
            return null;
        }

        if (!function_exists('imagecreatefrompng')) {
            return $logoPath;
        }

        $source = @imagecreatefrompng($logoPath);

        if ($source === false) {
            return $logoPath;
        }

        $size = 160;
        $resized = imagecreatetruecolor($size, $size);
        imagealphablending($resized, false);
        imagesavealpha($resized, true);
        $transparent = imagecolorallocatealpha($resized, 0, 0, 0, 127);
        imagefilledrectangle($resized, 0, 0, $size, $size, $transparent);
        imagecopyresampled($resized, $source, 0, 0, 0, 0, $size, $size, imagesx($source), imagesy($source));

        $temporaryPath = tempnam(sys_get_temp_dir(), 'student_logo_');
        $temporaryPng = $temporaryPath !== false ? $temporaryPath.'.png' : null;

        $saved = $temporaryPng !== null && @imagepng($resized, $temporaryPng);

        imagedestroy($source);
        imagedestroy($resized);

        if ($temporaryPath !== false) {
            @unlink($temporaryPath);
        }

        if ($saved) {
            $this->logoIsTemporary = true;

            return $temporaryPng;
        }

        if ($temporaryPng !== null) {
            @unlink($temporaryPng);
        }

        return $logoPath;
    }

    private function drawPageHeader(): void
    {
        if ($this->logoPath !== null) {
            $this->canvas->image($this->logoPath, self::MARGIN, 16, 40, 40, 'normal');
        }

        $this->drawCenteredText('CLASS SCHEDULING SYSTEM', $this->boldFont, 14, 20);

        foreach ($this->headerLines as $index => $line) {
            $this->drawCenteredText($line, $this->boldFont, 9, 35 + ($index * 11));
        }

        $this->canvas->line(self::MARGIN, self::HEADER_LINE_Y, $this->pageWidth - self::MARGIN, self::HEADER_LINE_Y, [0, 0, 0], 0.8);
        $this->y = self::TABLE_TOP_Y;
    }

    private function drawCenteredText(string $text, string $font, float $size, float $y): void
    {
        $width = $this->canvas->get_text_width($text, $font, $size);
        $this->canvas->text(($this->pageWidth - $width) / 2, $y, $text, $font, $size, [0, 0, 0]);
    }

    private function drawTableHeader(): void
    {
        $tableWidth = $this->pageWidth - (2 * self::MARGIN);
        $this->tableTopY = $this->y;

        $this->canvas->rectangle(
            self::MARGIN,
            $this->tableTopY,
            $tableWidth,
            self::TABLE_HEADER_HEIGHT,
            [0.92, 0.92, 0.92],
            0.4,
            [],
            true
        );

        foreach ($this->columns as $key => $column) {
            $label = $this->fitText($column['label'], $this->boldFont, $this->fontSize, $this->columnWidth[$key] - (2 * self::CELL_PADDING), $this->columnFits[$key]);
            $this->canvas->text($this->columnX[$key] + self::CELL_PADDING, $this->tableTopY + 5, $label, $this->boldFont, $this->fontSize, [0, 0, 0]);
        }

        $this->canvas->line(self::MARGIN, $this->tableTopY + self::TABLE_HEADER_HEIGHT, $this->pageWidth - self::MARGIN, $this->tableTopY + self::TABLE_HEADER_HEIGHT, [0, 0, 0], 0.5);
        $this->y = $this->tableTopY + self::TABLE_HEADER_HEIGHT;
    }

    private function drawRow(object $row): void
    {
        $this->canvas->line(self::MARGIN, $this->y + self::ROW_HEIGHT, $this->pageWidth - self::MARGIN, $this->y + self::ROW_HEIGHT, [0.75, 0.75, 0.75], 0.3);

        foreach ($this->columns as $key => $column) {
            $text = (string) $column['value']($row);
            $text = $this->fitText($text, $this->font, $this->fontSize, $this->columnWidth[$key] - (2 * self::CELL_PADDING), $this->columnFits[$key]);
            $this->canvas->text($this->columnX[$key] + self::CELL_PADDING, $this->y + 2, $text, $this->font, $this->fontSize, [0, 0, 0]);
        }

        $this->y += self::ROW_HEIGHT;
    }

    private function drawPageGrid(): void
    {
        $right = $this->pageWidth - self::MARGIN;

        $this->canvas->line(self::MARGIN, $this->tableTopY, self::MARGIN, $this->y, [0, 0, 0], 0.4);

        foreach ($this->columnX as $x) {
            if ($x > self::MARGIN) {
                $this->canvas->line($x, $this->tableTopY, $x, $this->y, [0, 0, 0], 0.4);
            }
        }

        $this->canvas->line($right, $this->tableTopY, $right, $this->y, [0, 0, 0], 0.4);
        $this->canvas->line(self::MARGIN, $this->y, $right, $this->y, [0, 0, 0], 0.5);
    }

    private function fitText(string $text, string $font, float $size, float $maxWidth, bool $columnFits): string
    {
        if ($columnFits || $this->canvas->get_text_width($text, $font, $size) <= $maxWidth) {
            return $text;
        }

        $ellipsis = '...';
        $low = 0;
        $high = mb_strlen($text);

        while ($low < $high) {
            $mid = (int) ceil(($low + $high) / 2);
            $candidate = mb_substr($text, 0, $mid).$ellipsis;

            if ($this->canvas->get_text_width($candidate, $font, $size) <= $maxWidth) {
                $low = $mid;
            } else {
                $high = $mid - 1;
            }
        }

        return $low > 0 ? mb_substr($text, 0, $low).$ellipsis : '';
    }
}
