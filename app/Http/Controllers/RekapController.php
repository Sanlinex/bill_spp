<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\siswa;
use App\Models\pembayaran;

class RekapController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
          if(request('search')){
         $siswa = siswa::where('nama','like','%'.request('search').'%')->get();
        }else{
            $siswa = siswa::all();

        }
        return view('admin.rekap.index',compact('siswa'));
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
       if(request('search')){
        $pembayaran = pembayaran::where('siswa_id',$id)->where('month','like','%'.request('search').'%')->get();
        $siswa = siswa::where('id',$id)->first();
   

       }else{
         $pembayaran = pembayaran::where('siswa_id',$id)->get();
        $siswa = siswa::where('id',$id)->first();
       }
        return view('admin.rekap.detail',compact('siswa','pembayaran'));
    }
    public function file(String $id){
        $pembayaran = pembayaran::where('siswa_id',$id)->where('month','like','%'.request('month').'%')->get();
        // dd($pembayaran);
        return view('admin.rekap.file',compact('pembayaran'));
        
    }
}
