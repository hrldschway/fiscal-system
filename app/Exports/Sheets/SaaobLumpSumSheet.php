<?php

namespace App\Exports\Sheets;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class SaaobLumpSumSheet implements FromCollection, ShouldAutoSize, ShouldQueue, WithColumnFormatting, WithCustomStartCell, WithHeadings, WithStyles, WithTitle
{
    public $responsibilityCenterType;
    public $startDate, $endDate;

    public function __construct($responsibilityCenterType, $startDate, $endDate)
    {
        $this->responsibilityCenterType = $responsibilityCenterType;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
    }

    protected function getResponsibilityCenterTypeResponsibilityCenters()
    {
        return $this->responsibilityCenterType->getResponsibilityCentersWithSaaob([$this->startDate, $this->endDate]);
    }

    public function startCell(): string
    {
        return 'A10';
    }

    public function headings(): array
    {
        return [
            'FUNCTION/ PROGRAM PROJECT/ ACTIVITY',
            'ACCOUNT CODE',
            'APPROPRIATION',
            'ALLOTMENT',
            'OBLIGATIONS',
            'APPROPRIATION BALANCE',
            'ALLOTMENT BALANCE'
        ];
    }

    public function columnFormats(): array
    {
        return [
            'C' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED2,
            'D' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED2,
            'E' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED2,
            'F' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED2,
            'G' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED2,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $sheet->mergeCells('A1:G1')->setCellValue('A1', 'Republic of the Philippines');
        $sheet->mergeCells('A2:G2')->setCellValue('A2', 'Province of Palawan');
        $sheet->mergeCells('A3:G3')->setCellValue('A3', 'Municipality of Dr. Jose P. Rizal');
        $sheet->mergeCells('A4:G4')->setCellValue('A4', 'MUNICIPAL BUDGET OFFICE');
        $sheet->mergeCells('A5:G5')->setCellValue('A5', null);
        $sheet->mergeCells('A6:G6')->setCellValue('A6', 'STATEMENT OF APPROPRIATION, ALLOTMENTS, OBLIGATIONS, AND BALANCES');
        $sheet->mergeCells('A7:G7')->setCellValue('A7', null);
        $sheet->mergeCells('A8:G8')->setCellValue('A8', (checkIfValidDate($this->startDate) ? Carbon::parse($this->startDate)->format('F j, Y') : Carbon::today()->format('F j, Y'))
            . ' to ' . (checkIfValidDate($this->endDate) ? Carbon::parse($this->endDate)->format('F j, Y') : Carbon::today()->format('F j, Y')));
        $sheet->mergeCells('A9:G9')->setCellValue('A9', null);

        for ($i = 0; $i < 10; $i++) {
            $sheet->getStyle('A' . $i)->getAlignment()->setHorizontal(Alignment::VERTICAL_CENTER);
        }

        $sheet->getStyle('A6')->getFont()->setBold(true);

        return [
            'A:G' => ['font' => ['size' => 15, 'name' => 'Cambria']],
            'C:G' => ['alignment' => ['horizontal' => Alignment::HORIZONTAL_RIGHT]],
        ];
    }

    public function collection(): Collection
    {
        $data = collect();

        $data->push([$this->responsibilityCenterType->name, null, null, null, null, null, null]);
        foreach ($this->getResponsibilityCenterTypeResponsibilityCenters() as $responsibilityCenter => $allotmentClasses) {
            if ($allotmentClasses instanceof Collection) {
                $data->push([$responsibilityCenter, null, null, null, null, null, null]);
                foreach ($allotmentClasses as $allotmentClass => $chartOfAccounts) {
                    if ($chartOfAccounts instanceof Collection) {
                        $data->push([Str::upper($allotmentClass), null, null, null, null, null, null]);
                        foreach ($chartOfAccounts as $chartOfAccount) {
                            $data->push([
                                object_get($chartOfAccount, 'chart_of_account_name'),
                                object_get($chartOfAccount, 'chart_of_account_code'),
                                (float) object_get($chartOfAccount, 'appropriation'),
                                (float) object_get($chartOfAccount, 'allotment'),
                                (float) object_get($chartOfAccount, 'obligation'),
                                (float) object_get($chartOfAccount, 'appropriation_balance'),
                                (float) object_get($chartOfAccount, 'allotment_balance')
                            ]);
                        }
                    } else {
                        $data->push([
                            $chartOfAccounts->chart_of_account_name,
                            null,
                            (float) $chartOfAccounts->appropriation,
                            (float) $chartOfAccounts->allotment,
                            (float) $chartOfAccounts->obligation,
                            (float) $chartOfAccounts->appropriation_balance,
                            (float) $chartOfAccounts->allotment_balance
                        ]);
                    }
                }
                $data->push([null, null, null, null, null, null, null]);
            } else {
                $data->push([
                    $allotmentClasses->chart_of_account_name,
                    null,
                    $allotmentClasses->appropriation,
                    $allotmentClasses->allotment,
                    $allotmentClasses->obligation,
                    $allotmentClasses->appropriation_balance,
                    $allotmentClasses->allotment_balance
                ]);
            }
        }

        return $data;
    }

    public function title(): string
    {
        return Str::of($this->responsibilityCenterType->name)->trim();
    }
}
