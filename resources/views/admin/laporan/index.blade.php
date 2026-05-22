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
     <h1>Laporan Persiswa</h1>
    <p class='th1'>Admin \ Laporan Persiswa</p>
   </div>
   <!-- <div class="tright tcolor">
    <a href="{{route('pembayaran.create')}}">Bayar</a>
    
   </div> -->
 </div>

</div>



<div class="wrpas">
   <form action="{{route('laporan.index')}}" class='searchform'>
     <p>Search</p>
     <div>
        
           
        <input type="text" name='search'>
    
    <button>   
          <i class="fa-solid fa-magnifying-glass"></i>
    </button>
     </div>
   </form>
</div>











<div class="wrpas">
   <div class="wp">
     <table >
      
           <thead>
             <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Kelas</th>
        
            <th>Action</th>
            
        </tr>
        
           </thead>
      <tbody>
 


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
       @forelse($siswa as $index => $siswas)
      
        <tr>
            <td>{{$index + 1}}</td>
            <td>{{$siswas->nama}}</td>
            <td>{{$siswas->kelas->nama ?? '-'}}</td>





            

            <td class='act'>
                <a href="{{route('laporan.detail',$siswas->id)}}" class='edit'>
               <i class="fa-solid fa-eye"></i>
                </a>
               
                
            </td>
           


        </tr>
        @empty
        <tr >
            <td colspan='8' class='les'>Not Found</td>
        </tr>
       @endforelse
      </tbody>
           
       
    </table>
   </div>
</div>





</div>

</x-dashboard>




