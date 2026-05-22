<?php

namespace App\Http\Controllers;

use App\Models\petugas;
use Illuminate\Http\Request;


class PetugasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $petugas = petugas::all();
        return view('admin.petugas.index',compact('petugas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.petugas.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(petugas $petugas)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(petugas $petugas)
    {
        return view('admin.petugas.edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, petugas $petugas)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(petugas $petugas)
    {
        //
    }
    public function petugas(String $nama){
        $petugas = Petugas::where('nama','like','%'.$nama.'%')->get();
        return response()->json($petugas);
    }
}
