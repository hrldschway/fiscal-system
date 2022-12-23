<?php

namespace App\Exports;

use App\Models\AllotmentClass;
use App\Models\ResponsibilityCenter;
use App\Models\ResponsibilityCenterType;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class SaaobExport implements FromCollection, ShouldAutoSize, WithHeadings, WithColumnFormatting, WithCustomStartCell, WithStyles
{
    use Exportable;

    private $saaobDataCount;

    public $responsibilityCenterTypeId, $responsibilityCenterId, $allotmentClassId, $startDate, $endDate;

    protected function getResponsibilityCentersQuery()
    {
        $responsibilityCenters = ResponsibilityCenter::query();
        if (ResponsibilityCenterType::where('id', $this->responsibilityCenterTypeId)->exists()) {
            $responsibilityCenters = $responsibilityCenters->where('responsibility_center_type_id', $this->responsibilityCenterTypeId);
        }
        if (ResponsibilityCenter::where('id', $this->responsibilityCenterId)->exists()) {
            $responsibilityCenters = $responsibilityCenters->where('id', $this->responsibilityCenterId);
        }
        return $responsibilityCenters;
    }

    protected function getResponsibilityCenterGroupByResponsibilityCenterType(): Collection
    {
        $responsibilityCenters = $this->getResponsibilityCentersQuery()->orderBy('code');
        $responsibilityCenters = $responsibilityCenters->get()->groupBy('responsibility_center_type_id');
        return $responsibilityCenters;
    }

    public function forResponsibilityCenterType(?string $responsibilityCenterTypeId)
    {
        $this->responsibilityCenterTypeId = $responsibilityCenterTypeId;
        return $this;
    }

    public function forResponsibilityCenter(?string $responsibilityCenterId)
    {
        $this->responsibilityCenterId = $responsibilityCenterId;
        return $this;
    }

    public function forAllotmentClass(?string $allotmentClassId)
    {
        $this->allotmentClassId = $allotmentClassId;
        return $this;
    }

    public function forStartDate(?string $startDate)
    {
        $this->startDate = $startDate;
        return $this;
    }

    public function forEndDate(?string $endDate)
    {
        $this->endDate = $endDate;
        return $this;
    }

    public function startCell(): string
    {
        return 'A10';
    }

    public function collection()
    {
        $data = collect();

        $totalAppropriation = 0;
        $totalAllotment = 0;
        $totalObligation = 0;
        $totalAppropriationBalance = 0;
        $totalAllotmentBalance = 0;

        foreach ($responsibilityCenterTypes = $this->getResponsibilityCenterGroupByResponsibilityCenterType() as $responsibilityCenterTypeId => $responsibilityCenters) {
            $responsibilityCenterTypeAppropriation = 0;
            $responsibilityCenterTypeAllotment = 0;
            $responsibilityCenterTypeObligation = 0;
            $responsibilityCenterTypeAppropriationBalance = 0;
            $responsibilityCenterTypeAllotmentBalance = 0;
            $responsibilityCenterType = ResponsibilityCenterType::find($responsibilityCenterTypeId);

            $data->push([
                Str::upper(object_get($responsibilityCenterType, 'name', null)),
                null, null, null, null, null, null
            ]);

            foreach ($responsibilityCenters as $responsibilityCenter) {
                $data->push([
                    $responsibilityCenter->code . ' ' . $responsibilityCenter->title,
                    null, null, null, null, null, null
                ]);

                $responsibilityCenterAppropriation = 0;
                $responsibilityCenterAllotment = 0;
                $responsibilityCenterObligation = 0;
                $responsibilityCenterAppropriationBalance = 0;
                $responsibilityCenterAllotmentBalance = 0;
                $allotmentClasses = $responsibilityCenter->getAllotmentClassWithChartOfAccounts($this->allotmentClassId, ['startDate' => $this->startDate, 'endDate' => $this->endDate]);

                foreach ($allotmentClasses as $allotmentClassKey => $chartOfAccounts) {
                    $allotmentClass = AllotmentClass::find($allotmentClassKey);
                    $data->push([
                        Str::upper($allotmentClass->class),
                        null, null, null, null, null, null
                    ]);

                    $totalAllotmentClassAppropriation = 0;
                    $totalAllotmentClassAllotment = 0;
                    $totalAllotmentClassObligation = 0;
                    $totalAllotmentClassAppropriationBalance = 0;
                    $totalAllotmentClassAllotmentBalance = 0;

                    foreach ($chartOfAccounts as $chartOfAccount) {
                        $appropriationAmount = $chartOfAccount->getResponsibilityCenterTotalAppropriationAmount($responsibilityCenter->id, ['startDate' => $this->startDate, 'endDate' => $this->endDate]);
                        $totalAllotmentClassAppropriation += $appropriationAmount;
                        $allotmentAmount = $chartOfAccount->getResponsibilityCenterTotalAllotmentAmount($responsibilityCenter->id, ['startDate' => $this->startDate, 'endDate' => $this->endDate]);
                        $totalAllotmentClassAllotment += $allotmentAmount;
                        $obligationAmount = $chartOfAccount->getResponsibilityCenterTotalObligationAmount($responsibilityCenter->id, ['startDate' => $this->startDate, 'endDate' => $this->endDate]);
                        $totalAllotmentClassObligation += $obligationAmount;
                        $balanceAppropriationAmount = $chartOfAccount->getResponsibilityCenterBalanceAppropriationAmount($responsibilityCenter->id, ['startDate' => $this->startDate, 'endDate' => $this->endDate]);
                        $totalAllotmentClassAppropriationBalance += $balanceAppropriationAmount;
                        $balanceAllotmentAmount = $chartOfAccount->getResponsibilityCenterBalanceAllotmentAmount($responsibilityCenter->id, ['startDate' => $this->startDate, 'endDate' => $this->endDate]);
                        $totalAllotmentClassAllotmentBalance += $balanceAllotmentAmount;

                        $data->push([
                            $chartOfAccount->name, $chartOfAccount->code, $appropriationAmount,
                            $allotmentAmount, $obligationAmount, $balanceAppropriationAmount,
                            $balanceAllotmentAmount
                        ]);
                    }

                    $responsibilityCenterAppropriation += $totalAllotmentClassAppropriation;
                    $responsibilityCenterAllotment += $totalAllotmentClassAllotment;
                    $responsibilityCenterObligation += $totalAllotmentClassObligation;
                    $responsibilityCenterAppropriationBalance += $totalAllotmentClassAppropriationBalance;
                    $responsibilityCenterAllotmentBalance += $totalAllotmentClassAllotmentBalance;
                    $data->push([
                        'Total ' . $allotmentClass->class,
                        null,
                        $totalAllotmentClassAppropriation,
                        $totalAllotmentClassAllotment,
                        $totalAllotmentClassObligation,
                        $totalAllotmentClassAppropriationBalance,
                        $totalAllotmentClassAllotmentBalance
                    ]);
                }

                $responsibilityCenterTypeAppropriation += $responsibilityCenterAppropriation;
                $responsibilityCenterTypeAllotment += $responsibilityCenterAllotment;
                $responsibilityCenterTypeObligation += $responsibilityCenterObligation;
                $responsibilityCenterTypeAppropriationBalance += $responsibilityCenterAppropriationBalance;
                $responsibilityCenterTypeAllotmentBalance += $responsibilityCenterAllotmentBalance;

                $data->push([
                    'Total' . object_get($responsibilityCenter, 'title', null),
                    null,
                    $responsibilityCenterAppropriation,
                    $responsibilityCenterAllotment,
                    $responsibilityCenterObligation,
                    $responsibilityCenterAppropriationBalance,
                    $responsibilityCenterAllotmentBalance
                ]);
            }

            $totalAppropriation += $responsibilityCenterTypeAppropriation;
            $totalAllotment += $responsibilityCenterTypeAllotment;
            $totalObligation += $responsibilityCenterTypeObligation;
            $totalAppropriationBalance += $responsibilityCenterTypeAppropriationBalance;
            $totalAllotmentBalance += $responsibilityCenterTypeAllotmentBalance;

            $data->push([
                'TOTAL' . Str::upper(object_get($responsibilityCenterType, 'name', null)),
                null,
                $responsibilityCenterTypeAppropriation,
                $responsibilityCenterTypeAllotment,
                $responsibilityCenterTypeObligation,
                $responsibilityCenterTypeAppropriationBalance,
                $responsibilityCenterTypeAllotmentBalance
            ]);
        }

        $data->push([
            'GRAND TOTAL',
            null,
            $totalAppropriation,
            $totalAllotment,
            $totalObligation,
            $totalAppropriationBalance,
            $totalAllotmentBalance
        ]);

        $this->saaobDataCount = $data->count();
        return $data;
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
}
