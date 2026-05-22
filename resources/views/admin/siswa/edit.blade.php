<x-dashboard>
<div class="navs">
    <div class="role">
      <h3>{{Auth::guard('petugas')->user()->level}}</h3>
    </div>
    <div class="profile">
      <div class="prof"></div>
      <h3></h3>{{Auth::guard('petugas')->user()->nama}}<h3 class='raq'>&raquo;</h3>
    <div class="navrol">
      <form action="{{route('logout')}}" method='post'>
      <ul>
        <li>
          
      @csrf  
      <i class="fa-solid fa-right-from-bracket"></i>
      <button type='submit'>
        Logout
      </button>
        </li>
    </ul>
    </form>
    </div>
    </div>
  </div>

<div class="wraped1">
 <div class="wrpas">
       <div class="head">
   <div>
     <h1>Siswa</h1>
    <p class='th1'>Admin \ <a href="{{route('siswa.index')}}" class='pos'>Siswa</a> \ Edit</p>
   </div>
  
 </div>

</div>













<div class="wrpas">

    <form action="{{route('siswa.update',$siswa->id)}}" method='post'>
        @csrf
        @method('put')
        <ul class='form-inp'>
            <li>
                <label for="">NIS</label>
                <input type="number" name='nis' value='{{old("nis",$siswa->nis)}}'>
                @error('nis')
                <p class='warn'>{{$message}}</p>
                @enderror
            </li>
             <li>
                <label for="">Nama</label>
                <input type="text" name='nama' value='{{old("nama",$siswa->nama)}}'>
                @error('nama')
                <p class='warn'>{{$message}}</p>
                @enderror
            </li>
            <li>
                <label for="">Kelas</label>
                <select name="kelas_id" class='selected' id="">
                    @forelse($kelas as $class)
                        <option value="{{$class->id}}" @selected($class->id === $siswa->kelas_id)>{{$class->nama}}</option>
                    @empty
                    <option disabled>Kelas Tidak Terdaftar</option>
                        
                    @endforelse
                </select>
                @error('nama')
                <p class='warn'>{{$message}}</p>
                @enderror
            </li>
            
             <li>
                <label for="">Address</label>
                <textarea name="address" class='textarea-form'>{{old('nama',$siswa->address)}}</textarea>
                @error('address')
                <p class='warn'>{{$message}}</p>
                @enderror
            </li>
             <li>
                <label for="">Phone</label>
                <input type="number" name='phone' value='{{old("phone",$siswa->phone)}}'>
                @error('phone')
                <p class='warn'>{{$message}}</p>
                @enderror
            </li>
            <li>
                <label for="">Password</label>
                <input type="text" name='password' value='{{old("password")}}'>
                @error('password')
                <p class='warn'>{{$message}}</p>
                @enderror
            </li>
            <li>
                <button type='submit'>Save</button>
            </li>
        </ul>
    </form>


</div>





</div>

</x-dashboard>