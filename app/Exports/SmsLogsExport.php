<?php
namespace App\Exports;

use App\Models\SmsLog;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class SmsLogsExport implements FromView
{
    protected $filters;

    public function __construct($filters)
    {
        $this->filters = $filters;
    }

    public function view(): View
    {
        $logs = SmsLog::query()
            ->when($this->filters['eiin'] ?? null, fn($q) => $q->where('eiin', 'like', '%' . $this->filters['eiin'] . '%'))
            ->when($this->filters['mobile'] ?? null, fn($q) => $q->where('mobile', 'like', '%' . $this->filters['mobile'] . '%'))
            ->when($this->filters['status'] ?? null, fn($q) => $q->where('status', $this->filters['status']))
            ->when(($this->filters['from_date'] ?? null) && ($this->filters['to_date'] ?? null), function ($q) {
                $q->whereBetween('created_at', [
                    $this->filters['from_date'] . ' 00:00:00',
                    $this->filters['to_date'] . ' 23:59:59',
                ]);
            })
            ->orderByDesc('id')
            ->get();

        return view('admin.sms_logs.exports.excel', compact('logs'));
    }
}
