<?php

namespace App\Http\Controllers;

use App\Models\spp;
use Illuminate\Http\Request;

class SppController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if(request('search')){
            $spp = spp::where('tahun','like','%'.request('search').'%')->get();
        }else{
            $spp = spp::all();
        }
        return view('admin.spp.index',compact('spp'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.spp.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'tahun'=>'required',
            'amount'=>'required',
        ]);
        spp::create($data);
        return redirect()->route('spp.index')->with('delete','Data Ditambahkan !');
    }

    /**
     * Display the specified resource.
     */
    public function show(spp $spp)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(spp $spp)
    {
        return view('admin.spp.edit',compact('spp'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, spp $spp)
    {
         $data = $request->validate([
            'tahun'=>'required',
            'amount'=>'required',
        ]);

        $spp->update($data);
        return redirect()->route('spp.index')->with('add','Data Berhasil di Update');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(spp $spp)
    {
        $spp->delete();
        return redirect()->route('spp.index')->with('delete','Data telah Terhapus !');
    }


    public function spp(String $spp){
      
        $spps = Spp::where('tahun','like','%'.$spp.'%')->get();
        return response()->json($spps);
    }
}
