<?php

namespace App\Http\Controllers;

use App\Models\emp;
use Illuminate\Http\Request;

class EmpController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $obj = new emp;
        $obj -> fname = $request->firstnm;
        $obj -> lname = $request->lastnm;
        $obj -> save();
    }

    /**
     * Display the specified resource.
     */
    public function show(emp $emp)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(emp $emp)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, emp $emp)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(emp $emp)
    {
        //
    }
}
