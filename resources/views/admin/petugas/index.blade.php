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
    <p class='th1'>Admin \ Petugas</p>
   </div>
   <div class="tright ples">
    <a href="{{route('spp.create')}}">Add Manually+</a>
    
   </div>
 </div>

</div>



<div class="wrpas">
   <form action="{{route('spp.index')}}" class='searchform'>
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
            <th>Email</th>
            <th>Username</th>
            <th>Level</th>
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
       @forelse($petugas as $index => $petugass)
      
        <tr>
            <td>{{$index + 1}}</td>
            <td>{{$petugass->nama}}</td>
            <td>{{$petugass->email}}</td>
            <td>{{$petugass->username}}</td>
            <td>{{$petugass->level}}</td>



            

            <td class='act'>
                <a href="{{route('spp.edit',$petugass->id)}}" class='edit'>
                <i class="fa-solid fa-pen-to-square"></i>
                </a>
              @if(Auth::guard('petugas')->user()->level === 'admin')

                <form action="{{route('spp.destroy',$petugass->id)}}" method='POST'>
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