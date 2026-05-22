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
     <h1>Kelas</h1>
    <p class='th1'>Admin \ Kelas</p>
   </div>
   <div class="tright ples">
    <a href="{{route('kelas.create')}}">Add Manually+</a>
    
   </div>
 </div>

</div>



<div class="wrpas">
   <form action="{{route('kelas.index')}}" class='searchform'>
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
            <th>Years</th>
            <th>Action</th>
            
        </tr>
        
           </thead>
      <tbody class='tbody'>
 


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
       @forelse($kelas as $index => $class)
      
        <tr>
            <td>{{$index + 1}}</td>
            <td>{{$class->nama}}</td>
            <td>{{$class->year}}</td>
            <td class='act'>
                <a href="{{route('kelas.edit',$class->id)}}" class='edit'>
                <i class="fa-solid fa-pen-to-square"></i>
                </a>
              @if(Auth::guard('petugas')->user()->level === 'admin')

                <form action="{{route('kelas.destroy',$class->id)}}" method='POST'>
                    @csrf
                    @method('DELETE')
                    <button type='submit' class='delete'><i class="fa-solid fa-trash"></i></button>
                    
                </form>
              @endif

                
            </td>
           


        </tr>
        @empty
        <tr >
            <td colspan='4' class='les'>Not Found</td>
        </tr>
       @endforelse
      </tbody>
           
       
    </table>
   </div>
</div>





</div>

<script>

const tbody =  document.querySelector('.tbody');



  
</script>

</x-dashboard>