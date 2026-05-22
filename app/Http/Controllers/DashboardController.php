<?php

namespace App\Http\Controllers;
use App\Models\kelas;
use App\Models\siswa;
use App\Models\spp;
use App\Models\dashboard;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
class DashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $countKelas = kelas::all()->count();
        $countSiswa = siswa::all()->count();
        $countSpp = spp::all()->count();
        $countTunggakan = Pembayaran::where('status','belum')->get()->count();
       

        // dd($countKelas);
        return view('admin.dashboard.index',compact('countTunggakan','countKelas','countSiswa','countSpp'));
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
    public function show(dashboard $dashboard)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(dashboard $dashboard)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, dashboard $dashboard)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(dashboard $dashboard)
    {
        //
    }
}
