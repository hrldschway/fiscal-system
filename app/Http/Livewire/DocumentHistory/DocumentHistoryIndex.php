<?php

namespace App\Http\Livewire\DocumentHistory;

use App\Enums\DocumentHistoryType;
use App\Models\DocumentHistory;
use Livewire\Component;
use Livewire\WithPagination;

class DocumentHistoryIndex extends Component
{
    use WithPagination;

    public $reportType;

    public $sortBy;

    public function getPrintableReports()
    {
        $printableReports = DocumentHistory::query();
        $printableReports = $printableReports->where('document_type', $this->reportType);
        switch ($this->sortBy) {
            case 'newest':
                $printableReports = $printableReports->orderByDesc('created_at');
                break;
            case 'oldest':
                $printableReports = $printableReports->orderBy('created_at');
                break;
            default:
                $printableReports = $printableReports->orderByDesc('created_at');
                break;
        }
        $printableReports = $printableReports->paginate();
        return $printableReports;
    }

    public function mount($documentHistoryType)
    {
        $this->reportType = urldecode($documentHistoryType);
    }

    public function render()
    {
        $printableReports = $this->getPrintableReports();
        return view('livewire.document-history.document-history-index', compact('printableReports'));
    }
}
