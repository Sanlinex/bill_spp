<?php

namespace App\Http\Controllers;

use App\Models\siswa;
use App\Models\pembayaran;

use Illuminate\Http\Request;

class LaporanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if(request('search')){
         $siswa = siswa::where('nama','like','%'.request('search').'%')->get();
        }else{
        $siswa = siswa::lazy();

        }
        return view('admin.laporan.index',compact('siswa'));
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
        //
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
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function detail(String $id){
        $detail = pembayaran::where('siswa_id','like',$id)->get();
        // dd($detail);
        $siswa = siswa::where('id','like',$id)->first();
        
        return view('admin.laporan.detail',compact('detail','siswa'));
    }
}
