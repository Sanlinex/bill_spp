<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\petugas;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
// use Ilumminate\Support\Facades\Hash

class Authenticate extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

      
            petugas::create([
                'nama'=>'ichsan',
                'username'=>'ichsan',
                'email'=>'san@gmail.com',
                'password'=>Hash::make('123'),
                'level'=>'admin'
            ]);
        return view('admin.authenticate.login');
    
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
    public function logout(){
        Auth::guard('petugas')->logout();
        session()->invalidate();
        return redirect()->route('login');
    }
    public function login(Request $request){
        // $data = $request->validate([
        //     'name',
        //     'password',
        // ]);
        if(Auth::guard('petugas')->attempt([
            'nama'=>$request->nama,
            'password'=>$request->password
        ])){
            return redirect()->route('dashboard.index')->with('add','Anda Berhasil Login');
        }
            return back()->with('delete','Login Gagal');


        // Illuminate\Foundation\Auth\User as Authenticatable

        
    }


    public function regindex(){
        return view('admin.authenticate.register');
    }

    public function register(Request $request){
        $data = $request->validate([
            'nama'=>'required',
            'username'=>'required',
            'email'=>'required',
            'password'=>'required',
            'level'=>'required'
        ]);
    //    IlluminPrp
    // Illuminate\Foundation\Auth\User as Authenticate
        $data['password'] = Hash::make($data['password']);
        petugas::create($data);
        return redirect()->route('register.index');
    }
}
