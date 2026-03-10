<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreLogRequest;
use App\Models\Log;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class LogController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('log_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        $search = request()->search;

        $logs = Log::where(function ($query) use ($search) {
            if($search) {
                $query->where('url', 'like', '%' . $search . '%')
                      ->orWhere('remote_address', 'like', '%' . $search . '%');
            } 
        })
        ->orderBy('id', 'desc')
        ->paginate(20);

        return view('admin.logs.index', compact('logs', 'search'));
    }

    public function create()
    {
        abort_if(Gate::denies('log_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.logs.create');
    }

    public function store(StoreLogRequest $request)
    {
        $log = Log::create($request->all());

        return redirect()->route('admin.logs.index');
    }

    public function show(Log $log)
    {
        abort_if(Gate::denies('log_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.logs.show', compact('log'));
    }
}
