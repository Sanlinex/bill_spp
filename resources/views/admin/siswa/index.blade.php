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
    <p class='th1'>Admin \ Siswa</p>
   </div>
   <div class="tright ples">
    <a href="{{route('siswa.create')}}">Add Manually+</a>
    
   </div>
 </div>

</div>



<div class="wrpas">
   <form action="{{route('siswa.index')}}" class='searchform'>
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
            <th>NIS</th>
            <th>Nama</th>
            <th>Kelas</th>
            <th>Address</th>
            <th>Phone</th>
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
            <td>{{$siswas->nis}}</td>
            <td>{{$siswas->nama}}</td>
            <td>{{$siswas->kelas->nama ?? '-'}}</td>
            <td>{{$siswas->address}}</td>
            <td>{{$siswas->phone}}</td>
            

            <td class='act'>
                <a href="{{route('siswa.edit',$siswas->id)}}" class='edit'>
                <i class="fa-solid fa-pen-to-square"></i>
                </a>
              @if(Auth::guard('petugas')->user()->level === 'admin')

                <form action="{{route('siswa.destroy',$siswas->id)}}" method='POST'>
                    @csrf
                    @method('DELETE')
                    <button type='submit' class='delete'><i class="fa-solid fa-trash"></i></button>
                    
                </form>
                @endif
                
            </td>
           


        </tr>
        @empty
        <tr >
            <td colspan='6' class='les'>Not Found</td>
        </tr>
       @endforelse
      </tbody>
           
       
    </table>
   </div>
</div>





</div>

</x-dashboard>