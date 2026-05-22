<x-dashboard>


<div class="wraped1">
 <div class="wrpas">
       <div class="head">
   <div>
     <h1>Tarif SPP</h1>
    <p class='th1'>Admin \ <a href="{{route('spp.index')}}" class='pos'>Tarif SPP</a> \ Edit</p>
   </div>
  
 </div>

</div>













<div class="wrpas">

    <form action="{{route('spp.update',$spp->id)}}" method='post'>
        @csrf
        @method('put')
        <!-- @method('') -->
        <ul class='form-inp'>
            <li>
                <label for="">Tahun</label>
                <input type="text" name='tahun' value='{{old("tahun",$spp->tahun)}}'>
                @error('tahun')
                <p class='warn'>{{$message}}</p>
                @enderror
            </li>
             <li>
                <label for="">Amount</label>
                <input type="number" name='amount' value='{{old("amount",$spp->amount)}}'>
                @error('amount')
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