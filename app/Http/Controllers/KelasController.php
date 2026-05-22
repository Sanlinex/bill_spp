<?php

namespace App\Http\Controllers;

use App\Models\kelas;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if(request('search')){
            $kelas = kelas::where('nama','like','%'.request('search').'%')->get();
        }else{
            $kelas = kelas::lazy();
        }
         return view('admin.kelas.index',compact('kelas'));

    

    }

    public function getKelas(){
            $kelas = kelas::lazy();
            return response()->json($kelas);
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
              return view('admin.kelas.create');

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'nama'=>'required',
            'year'=>'required'
        ]);
        kelas::create($data);
        return redirect()->route('kelas.index')->with('add','Data Telah Ditambahkan !');
    }

    /**
     * Display the specified resource.
     */
    public function show(kelas $kelas)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(kelas $kela)
    {
        // dd($kelas);

        return view('admin.kelas.edit',compact('kela'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, kelas $kela)
    {
      
        $data = $request->validate([
           'nama'=>'required',
            'year'=>'required'
        ]);

        $kela->update($data);
        return redirect()->route('kelas.index')->with('add','Data Telah di Update');
        
       


    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(kelas $kela)
    {
        // dd($kelas->id);
        kelas::where('id',$kela->id)->delete();
        return redirect()->route('kelas.index')->with('delete','Data Telah Dihapus !');
    }
    function test(String $nama){
        $kelas = kelas::where('nama','like','%'.$nama.'%')->get();
        return response()->json($kelas);
    }
}
