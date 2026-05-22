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
    <p class='th1'>Admin \ <a href="{{route('laporan.index')}}">Laporan Persiswa</a> \ Detail Laporan Siswa <b>{{$siswa->nama}}</b></p>
   </div>
   <!-- <div class="tright tcolor">
    <a href="{{route('pembayaran.create')}}">Bayar</a>
    
   </div> -->
 </div>

</div>













<div class="wrpas">
   <div class="wp">
     <table >
      
           <thead>
             <tr>
            <th>No</th>
            <th>Nama</th>
            <!-- <th>Penggun</th> -->
             <th>SPP</th>
            <th>Pay Date</th>
            <th>Month</th>
            <th>Amount</th>
            <th>Status</th>

            <!-- <th>Action</th> -->
            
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
       @forelse($detail as $index => $details)
      
        <tr>
            <td class='pad'>{{$index + 1}}</td>
            <td>{{$details->siswa->nama}}</td>
            <td>{{number_format($details->spp->amount)}}</td>
            <td>{{$details->pay_date}}</td>

            <td>{{$details->month}}</td>
            <td>{{number_format($details->amount)}}</td>



            <td>
                 @if($details->status === 'lunas')
              <button class='blun'>{{$details->status}}</button>
              @else
              <button class='blum'>{{$details->status}}</button>

              @endif
            </td>
            

            <!-- <td class='act'>
                <a href="" class='delete'>
               <i class="fa-solid fa-print"></i>
                </a>
               
                
            </td> -->
           


        </tr>
        @empty
        <tr >
            <td colspan='8' class='les'>Laporan Belum Tersedia</td>
        </tr>
       @endforelse
      </tbody>
           
       
    </table>
   </div>
</div>





</div>

</x-dashboard>




