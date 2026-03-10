<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\RequestException;

class BoardController extends Controller
{

    private $base_url;

    /**
     * Create a new controller instance.
     *
     * @return void
     */

    public function __construct()
    {
        $this->base_url = config('app.master_base_url');
    }

    public function index()
    {
        $boardEndpoint = $this->base_url . '/boards';
        try {
            $response = Http::withOptions(['verify' => false])->get($boardEndpoint);
        } catch (RequestException $e) {
            $errorMessage = $e->getMessage();
            dd($errorMessage, $boardEndpoint);
        }

        if ($response->successful()) {
            $boardData = $response->json();
            if (!empty($boardData['data'])) {
                return view('admin.Boards.index', compact('boardData'));
            } else {
                $errorMessage = 'No data received from the API.';
                return response()->json(['error' => $errorMessage], 500);
            }
        } else {
            $errorMessage = $response->body();
            return response()->json(['error' => $errorMessage], $response->status());
        }
    }

    public function create()
    {
        return view('admin.Boards.create');
    }

    public function edit(Request $request, $id)
    {

        return view('admin.Boards.edit', compact('boards'));
    }
}
