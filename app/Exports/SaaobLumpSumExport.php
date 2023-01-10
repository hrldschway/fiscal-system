<?php

namespace App\Exports;

use App\Models\AllotmentClass;
use App\Models\ChartOfAccount;
use App\Models\FundAccount;
use App\Models\FundAccountItem;
use App\Models\ResponsibilityCenter;
use App\Models\ResponsibilityCenterType;
use Carbon\Carbon;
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

class SaaobLumpSumExport implements FromCollection, ShouldAutoSize, WithHeadings, WithColumnFormatting, WithCustomStartCell, WithStyles
{
    use Exportable;

    private $saaobDataCount;
    public $responsibilityCenterTypeId, $fundAccountId;
    public $startDate, $endDate;

    protected function getFundAccount(): ?FundAccount
    {
        return FundAccount::find($this->fundAccountId);
    }

    protected function getFundAccountResponsibilityCenterIds(): Collection
    {
        $responsibilityCenterIds = FundAccountItem::select('responsibility_center_id')->distinct();
        if (FundAccount::where('id', $this->fundAccountId)->exists()) {
            $responsibilityCenterIds = $responsibilityCenterIds->where('fund_account_id', $this->fundAccountId);
        }
        return $responsibilityCenterIds->pluck('responsibility_center_id');
    }

    protected function getResponsibilityCenterTypeQuery()
    {
        $responsibilityCenterTypeIds = ResponsibilityCenter::select('responsibility_center_type_id')
            ->distinct()->whereIn('id', $this->getFundAccountResponsibilityCenterIds());
        if (ResponsibilityCenterType::where('id', $this->responsibilityCenterTypeId)->exists()) {
            $responsibilityCenterTypeIds = $responsibilityCenterTypeIds->where('id', $this->responsibilityCenterTypeId);
        }
        $responsibilityCenterTypeIds = $responsibilityCenterTypeIds->pluck('responsibility_center_type_id');
        return ResponsibilityCenterType::select('id', 'name')
            ->whereIn('id', $responsibilityCenterTypeIds)->with('responsibilityCenters');
    }

    protected function getResponsibilityCenterChartOfAccounts(ResponsibilityCenter $responsibilityCenter, $dateRange = [])
    {
        $chartOfAccounts = ChartOfAccount::select('id', 'allotment_class_id', 'name', 'code')
            ->withResponsibilityCenter($responsibilityCenter->id, null, $dateRange)->get();

        return $chartOfAccounts->each(function ($chartOfAccount) use ($responsibilityCenter, $dateRange) {
            $chartOfAccount['total_appropriation'] = $chartOfAccount->getResponsibilityCenterTotalAppropriationAmount($responsibilityCenter->id, $dateRange);
            $chartOfAccount['total_allotment'] = $chartOfAccount->getResponsibilityCenterTotalAllotmentAmount($responsibilityCenter->id, $dateRange);
            $chartOfAccount['total_obligation'] = $chartOfAccount->getResponsibilityCenterTotalObligationAmount($responsibilityCenter->id, $dateRange);
            $chartOfAccount['balance_appropriation'] = $chartOfAccount->getResponsibilityCenterBalanceAppropriationAmount($responsibilityCenter->id, $dateRange);
            $chartOfAccount['balance_allotment'] = $chartOfAccount->getResponsibilityCenterBalanceAllotmentAmount($responsibilityCenter->id, $dateRange);
            return $chartOfAccount;
        });
    }

    public function forResponsibilityCenterType(?string $responsibilityCenterTypeId)
    {
        $this->responsibilityCenterTypeId = $responsibilityCenterTypeId;
        return $this;
    }

    public function forFundAccount(?string $fundAccountId)
    {
        $this->fundAccountId = $fundAccountId;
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

    public function collection()
    {
        $data = collect();

        $totalAppropriation = 0;
        $totalAllotment = 0;
        $totalObligation = 0;
        $totalAppropriationBalance = 0;
        $totalAllotmentBalance = 0;

        foreach ($responsibilityCenterTypes = $this->getResponsibilityCenterTypeQuery()->get() as $responsibilityCenterType) {
            $data->push([
                Str::upper(object_get($responsibilityCenterType, 'name', null)),
                null, null, null, null, null, null
            ]);

            $responsibilityCenterTypeAppropriation = 0;
            $responsibilityCenterTypeAllotment = 0;
            $responsibilityCenterTypeObligation = 0;
            $responsibilityCenterTypeAppropriationBalance = 0;
            $responsibilityCenterTypeAllotmentBalance = 0;

            foreach ($responsibilityCenterType->responsibilityCenters as $responsibilityCenter) {
                $data->push([
                    $responsibilityCenter->code . ' ' . $responsibilityCenter->title,
                    null, null, null, null, null, null
                ]);

                foreach ($allotmentClasses = $this->getResponsibilityCenterChartOfAccounts($responsibilityCenter, ['startDate' => $this->startDate, 'endDate' => $this->endDate])
                    ->groupBy('allotment_class_id') as $allotmentClassKey => $chartOfAccounts) {
                    $allotmentClass = AllotmentClass::find($allotmentClassKey);
                    $data->push([
                        Str::upper($allotmentClass->class),
                        null, null, null, null, null, null
                    ]);

                    foreach ($chartOfAccounts as $chartOfAccount) {
                        $data->push([
                            $chartOfAccount->name, $chartOfAccount->code, $chartOfAccount->total_appropriation,
                            $chartOfAccount->total_allotment, $chartOfAccount->total_obligation,
                            $chartOfAccount->balance_appropriation, $chartOfAccount->balance_allotment
                        ]);
                    }

                    $data->push([
                        Str::upper('TOTAL ' . $allotmentClass->class), null,
                        $chartOfAccounts->sum('total_appropriation'),
                        $chartOfAccounts->sum('total_allotment'),
                        $chartOfAccounts->sum('total_obligation'),
                        $chartOfAccounts->sum('balance_appropriation'),
                        $chartOfAccounts->sum('balance_allotment'),
                    ]);
                }

                $responsibilityCenterTypeAppropriation += $allotmentClasses->sum('total_appropriation');
                $responsibilityCenterTypeAllotment += $allotmentClasses->sum('total_allotment');
                $responsibilityCenterTypeObligation += $allotmentClasses->sum('total_obligation');
                $responsibilityCenterTypeAppropriationBalance += $allotmentClasses->sum('balance_appropriation');
                $responsibilityCenterTypeAllotmentBalance += $allotmentClasses->sum('balance_allotment');
            }

            $totalAppropriation += $responsibilityCenterTypeAppropriation;
            $totalAllotment += $responsibilityCenterTypeAllotment;
            $totalObligation += $responsibilityCenterTypeObligation;
            $totalAppropriationBalance += $responsibilityCenterTypeAppropriationBalance;
            $totalAllotmentBalance += $responsibilityCenterTypeAllotmentBalance;
        }

        $this->saaobDataCount = $data->count();
        return $data;
    }
}
