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
     <h1>Petugas</h1>
    <p class='th1'>Admin \ <a href="{{route('siswa.index')}}" class='pos'>Petugas</a> \ Edit</p>
   </div>
  
 </div>

</div>













<div class="wrpas">

    <form action="{{route('siswa.store')}}" method='post'>
        @csrf
        <!-- @method('') -->
        <ul class='form-inp'>
            <li>
                <label for="">Nama</label>
                <input type="text" name='nis' value='{{old("nis")}}'>
                @error('nis')
                <p class='warn'>{{$message}}</p>
                @enderror
            </li>
             <li>
                <label for="">Email</label>
                <input type="text" name='nama' value='{{old("nama")}}'>
                @error('nama')
                <p class='warn'>{{$message}}</p>
                @enderror
            </li>
             <li>
                <label for="">Username</label>
                <input type="text" name='nama' value='{{old("nama")}}'>
                @error('nama')
                <p class='warn'>{{$message}}</p>
                @enderror
            </li>
                 <li>
                <label for="">Level</label>
                <select name="kelas_id" class='selected' id="">
                   <option value="">Administrator</option>
                        
                 
                </select>
                @error('nama')
                <p class='warn'>{{$message}}</p>
                @enderror
            </li>
           
            
            <li>
                <label for="">Password</label>
                <input type="password" name='password' value='{{old("password")}}'>
                @error('password')
                <p class='warn'>{{$message}}</p>
                @enderror
            </li>
            <li>
                <button type='submit'>add</button>
            </li>
        </ul>
    </form>


</div>





</div>

</x-dashboard>