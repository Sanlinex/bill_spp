<x-dashboard>

    <div class="pl1"></div>
    <div class="pl2"></div>
  
@if(session()->has('delete'))
    <div class="flash-delete">
        {{session()->get('delete')}}

</div>
<script>
    let flash = document.querySelector('.flash-delete');
    setTimeout(() => {
        flash.style.display = 'none';
    }, 5000);
</script>
@endif
@if(session()->has('add'))
    <div class="flash">
    {{session()->get('add')}}
    <script>
    let flash = document.querySelector('.flash');
    setTimeout(() => {
        flash.style.display = 'none';
    }, 5000);
</script>
</div>
@endif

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
     <h1>Dashboad</h1>
    <p class='th1'>Admin \ Dashboard</p>
   </div>
  
 </div>

</div>



<div class="wrpas">



<div class="wrap-box">
  <a href='{{route("kelas.index")}}' class="dbox c1">
    <div class='sap'>
   

      <div class="aps">
        <h3>Kelas</h3>
        <h1>{{$countKelas}}</h1>
      </div>
    </div>
    <div>
            <i class="fa-solid fa-landmark tp"></i>

    </div>
  </a>
  <a href='{{route("siswa.index")}}' class="dbox c2">
     <div>
      <h3>Siswa</h3>
    <h1>{{$countSiswa}}</h1>
    </div>
    <div>
                        <i class="fa-solid fa-graduation-cap tp"></i>


    </div>
  </a>

  <a href='{{route("spp.index") }}' class="dbox c3">
     <div>
      <h3>Tarif SPP</h3>
    <h1>{{$countSpp}}</h1>
    </div>
    <div>
            <i class="fa-solid fa-landmark tp"></i>

    </div>
  </a>

  <a href='{{route("tunggakan.index")}}' class="dbox c4">
     <div>
      <h3>Tunggakan</h3>
    <h1>{{$countTunggakan}}</h1>
    </div>
    <div>
                        <i class="fa-solid fa-hand-holding-dollar tp"></i>


    </div>
  </a>

</div>


</div>
<script>

 

</script>









</div>

</x-dashboard>