<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

/**
 * Một sheet dạng bảng đơn giản: tiêu đề in đậm nền tím, định dạng số, dòng tổng (công thức SUM) tuỳ chọn.
 */
class SimpleSheet implements FromArray, ShouldAutoSize, WithColumnFormatting, WithHeadings, WithStyles, WithTitle
{
    /**
     * @param  list<list<mixed>>  $rows
     * @param  array<string, string>  $formats  VD: ['C' => '#,##0']
     * @param  list<int>  $total  Các cột (đánh số từ 1) cần dòng tổng
     */
    public function __construct(
        private string $title,
        private array $headings,
        private array $rows,
        private array $formats = [],
        private array $total = [],
    ) {}

    public function array(): array
    {
        if (! $this->total || ! $this->rows) {
            return $this->rows;
        }

        $last = count($this->rows) + 1; // +1 vì có dòng tiêu đề
        $sum = array_fill(0, count($this->headings), null);
        $sum[0] = 'Tổng cộng';
        foreach ($this->total as $col) {
            $letter = chr(64 + $col);
            $sum[$col - 1] = "=SUM({$letter}2:{$letter}{$last})";
        }

        return [...$this->rows, $sum];
    }

    public function headings(): array
    {
        return $this->headings;
    }

    public function columnFormats(): array
    {
        return $this->formats;
    }

    public function styles(Worksheet $sheet): array
    {
        $styles = [1 => ['font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']], 'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '4F46E5']]]];

        if ($this->total && $this->rows) {
            $styles[count($this->rows) + 2] = ['font' => ['bold' => true]];
        }

        return $styles;
    }

    public function title(): string
    {
        return $this->title;
    }
}
