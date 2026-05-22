<?php

namespace App\Http\Controllers;

use App\Models\pembayaran;
use App\Models\petugas;
use App\Models\spp;

use App\Models\siswa;

use Illuminate\Http\Request;

class PembayaranController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        if(request('search')){
        $pembayaran = pembayaran::where('month','like','%'.request('search').'%')->get();
        }else{
        $pembayaran = pembayaran::latest()->get();

        }
        return view('admin.pembayaran.index',compact('pembayaran'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $siswa = siswa::all();
        $petugas = petugas::all();
        $spp = spp::all();
        return view('admin.pembayaran.create',compact('petugas','spp','siswa'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

    // dd($request);
        $data = $request->validate([
            'siswa_id'=>'required',
            'spp_id'=>'required',
            'pengguna_id'=>'required',
            'pay_date'=>'required',
            'month'=>'required',
            'amount'=>'required',
            'status'=>'required',
        ]);

        pembayaran::create($data);
        return redirect()->route('pembayaran.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(pembayaran $pembayaran)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(pembayaran $pembayaran)
    {
        $siswa = siswa::all();
        $petugas = petugas::all();
        $spp = spp::All();
        return view('admin.pembayaran.edit',compact('pembayaran','siswa','petugas','spp'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, pembayaran $pembayaran)
    {
          $data = $request->validate([
            'siswa_id'=>'required',
            'spp_id'=>'required',
            'pengguna_id'=>'required',
            'pay_date'=>'required',
            'month'=>'required',
            'amount'=>'required',
            'status'=>'required',
        ]);

        $pembayaran->update($data);
        return redirect()->route('pembayaran.index')->with('add','Data Berhasil di Update');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(pembayaran $pembayaran)
    {
        //
    }
}
