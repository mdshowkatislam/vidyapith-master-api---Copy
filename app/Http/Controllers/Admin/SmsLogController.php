<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreLogRequest;
use App\Models\SmsLog;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Exports\SmsLogsExport;
use App\Traits\ApiResponser;
use Maatwebsite\Excel\Facades\Excel;
use PDF;

class SmsLogController extends Controller
{
    use ApiResponser;
    public function index(Request $request)
    {
        abort_if(Gate::denies('log_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');
    
        $logs = SmsLog::query()
            ->with('createBy')
            ->when($request->created_by, function ($q) use ($request) {
                $q->whereHas('createBy', function ($q2) use ($request) {
                    $q2->where('name', 'like', '%' . $request->created_by . '%');
                });
            })
            ->when($request->eiin, fn($q) => $q->where('eiin', 'like', '%' . $request->eiin . '%'))
            ->when($request->mobile, fn($q) => $q->where('mobile', 'like', '%' . $request->mobile . '%'))
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->when($request->from_date && $request->to_date, function ($q) use ($request) {
                $q->whereBetween('date_time', [$request->from_date . ' 00:00:00', $request->to_date . ' 23:59:59']);
            })
            ->orderByDesc('id')
            ->paginate(20)
            ->appends($request->all());
    
        return view('admin.sms_logs.index', compact('logs'));
    }

    public function export(Request $request)
    {
        return Excel::download(new SmsLogsExport($request->all()), 'sms_logs.xlsx');
    }

    public function exportPdf(Request $request)
    {
        $logs = SmsLog::query()
            ->when($request->eiin, fn($q) => $q->where('eiin', 'like', '%' . $request->eiin . '%'))
            ->when($request->mobile, fn($q) => $q->where('mobile', 'like', '%' . $request->mobile . '%'))
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->when($request->from_date && $request->to_date, function ($q) use ($request) {
                $q->whereBetween('created_at', [$request->from_date . ' 00:00:00', $request->to_date . ' 23:59:59']);
            })
            ->orderByDesc('id')
            ->get();

        $pdf = PDF::loadView('admin.sms_logs.exports.pdf', compact('logs'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('sms_logs.pdf');
    }

    public function eiinWiseSmsLogReport(Request $request)
    {
        $logs = SmsLog::query()
            ->where('eiin', auth()->user()->eiin)
            // ->when($request->eiin, fn($q) => $q->where('eiin', 'like', '%' . $request->eiin . '%'))
            ->when($request->mobile, fn($q) => $q->where('mobile', 'like', '%' . $request->mobile . '%'))
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->when($request->from_date && $request->to_date, function ($q) use ($request) {
                $q->whereBetween('date_time', [$request->from_date . ' 00:00:00', $request->to_date . ' 23:59:59']);
            })
            ->orderByDesc('id')
            ->paginate(20)
            ->appends($request->all());
    
        return $this->successResponse($logs, Response::HTTP_OK);
    }
}






