<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class InstituteCategoryController extends Controller
{

   
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $dbext = DB::connection('mysql2');
        $categoriesData = $dbext->table('institute_categories')->get();
        return view('admin.institutes_categories.index', compact('categoriesData'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.institutes_categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, $id)
    {

        $dbext = DB::connection('mysql2');
        $editData = $dbext->table('institute_categories')->find($id);
        return view('admin.institutes_categories.edit', compact('editData'));
        
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
       

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
