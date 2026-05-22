<?php

namespace App\Http\Controllers;

use App\Models\siswa;
use App\Models\kelas;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
       if(request('search')){
        $siswa = siswa::where('nama','like','%'. request('search') .'%')->get();
       }else{
         $siswa = siswa::all();
       }
        return view('admin.siswa.index',compact('siswa'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $kelas = kelas::all();

        return view('admin.siswa.create',compact('kelas'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'nis'=>'required',
            'nama'=>'required',
            'kelas_id'=>'required',
            'address'=>'required',
            'phone'=>'required',
            'password'=>'required'
        ]);

        siswa::create($data);
        return redirect()->route("siswa.index")->with('add',"Data Berhasil ditambahkan");
    }

    /**
     * Display the specified resource.
     */
    public function show(siswa $siswa)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(siswa $siswa)
    {
        $kelas = Kelas::all();
        return view('admin.siswa.edit',compact('siswa','kelas'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, siswa $siswa)
    {
          $data = $request->validate([
            'nis'=>'required',
            'nama'=>'required',
            'kelas_id'=>'required',
            'address'=>'required',
            'phone'=>'required',
            'password'=>'required'
        ]);
        $siswa->update($data);
        return redirect()->route('siswa.index')->with('add','Data Berhasil di Update');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(siswa $siswa)
    {
        $siswa->delete();
        return redirect()->route('siswa.index')->with('delete','Data telah dihapus!');
    } 



    public function siswa(String $nama){
        $siswa = siswa::where('nama','like','%'.$nama.'%')->get();
        return response()->json($siswa);
    }
}


