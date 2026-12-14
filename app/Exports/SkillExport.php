<?php

namespace App\Exports;

use App\Models\Skill;
use Illuminate\Database\Eloquent\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class SkillExport implements FromCollection, WithHeadings, WithMapping, WithCustomStartCell, WithEvents
{
    private int $rowNumber = 0;

    public function collection(): Collection
    {
        return Skill::with('skillCategory')
            ->orderBy('name')
            ->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama Skill',
            'Kategori',
            'Deskripsi',
        ];
    }

    public function map($skill): array
    {
        return [
            ++$this->rowNumber,
            $skill->name,
            $skill->skillCategory?->name ?? '-',
            $skill->description ?? '-',
        ];
    }

    public function startCell(): string
    {
        return 'A2';
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {

                $sheet = $event->sheet->getDelegate();

                $lastRow = $sheet->getHighestRow();

                // Judul tabel
                $sheet->mergeCells('A1:D1');
                $sheet->setCellValue('A1', 'Data Skill SkillMate');

                $sheet->getStyle('A1:D1')->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'size' => 16,
                    ],
                    'alignment' => [
                        'horizontal' => 'center',
                        'vertical' => 'center',
                    ],
                ]);

                $sheet->getRowDimension(1)->setRowHeight(30);

                // Styling header
                $sheet->getStyle('A2:D2')->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'size' => 11,
                    ],
                    'fill' => [
                        'fillType' => 'solid',
                        'startColor' => [
                            'rgb' => 'D9D9D9',
                        ],
                    ],
                    'alignment' => [
                        'horizontal' => 'center',
                        'vertical' => 'center',
                    ],
                ]);

                // Border seluruh tabel
                $sheet->getStyle('A2:D' . $lastRow)
                    ->applyFromArray([
                        'borders' => [
                            'allBorders' => [
                                'borderStyle' => 'thin',
                                'color' => [
                                    'rgb' => '000000',
                                ],
                            ],
                        ],
                    ]);

                // Tinggi baris header
                $sheet->getRowDimension(2)->setRowHeight(23);

                // Lebar setiap kolom
                $sheet->getColumnDimension('A')->setWidth(12);
                $sheet->getColumnDimension('B')->setWidth(32);
                $sheet->getColumnDimension('C')->setWidth(25);
                $sheet->getColumnDimension('D')->setWidth(45);

                // Perataan isi tabel
                $sheet->getStyle('A3:A' . $lastRow)
                    ->getAlignment()
                    ->setHorizontal('center');

                $sheet->getStyle('A1:D' . $lastRow)
                    ->getAlignment()
                    ->setVertical('center');
            },
        ];
    }
}
