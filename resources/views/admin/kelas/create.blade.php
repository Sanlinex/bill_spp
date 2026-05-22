<x-dashboard>

<div class="wraped1">
 <div class="wrpas">
       <div class="head">
   <div>
     <h1>Kelas</h1>
    <p class='th1'>Admin \ <a href="{{route('kelas.index')}}" class='pos'>Kelas</a> \ Create</p>
   </div>
  
 </div>

</div>













<div class="wrpas">

    <form action="{{route('kelas.store')}}" method='post'>
        @csrf
        <!-- @method('') -->
        <ul class='form-inp'>
            <li>
                <label for="">Nama</label>
                <input type="text" name='nama' value='{{old("nama")}}'>
                @error('nama')
                <p class='warn'>{{$message}}</p>
                @enderror
            </li>
             <li>
                <label for="">Years</label>
                <input type="text" name='year' value='{{old("year")}}'>
                @error('year')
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