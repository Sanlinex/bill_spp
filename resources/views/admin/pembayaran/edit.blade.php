<x-dashboard>

<div class="wraped1">
 <div class="wrpas">
       <div class="head">
   <div>
     <h1>Pembayaran Bulanan</h1>
    <p class='th1'>Admin \ <a href="{{route('pembayaran.index')}}" class='pos'>Pembayaran Bulanan</a> \ Edit</p>
   </div>
  
 </div>

</div>













<div class="wrpas">

    <form action="{{route('pembayaran.update',$pembayaran->id)}}" method='post'>
        @csrf
        @method('put')
        <ul class='form-inp'>
            <li>
                <label for="">Siswa</label>
                <input type="text" name="" id="siswa" placeholder='Cari Siswa' autocomplete='off'>
                <select name="siswa_id" id="sisopt">
                    <option value="">Pilih Siswa</option>
                    @foreach($siswa as $siswas)
                    <option value="{{$siswas->id}}" @selected($pembayaran->siswa_id === $siswas->id)>{{$siswas->nama}}</option>

                    @endforeach
                </select>
                @error('siswa_id')
                <p class='warn'>{{$message}}</p>
                @enderror
            </li>
             <li>
                <label for="">Tarif Spp</label>
                <input type="text" name="" id="tarif" placeholder='Cari Tarif' autocomplete='off'>
                <select name="spp_id" id="tarifopt">
                     <option value="">Pilih SPP</option>
                    @foreach($spp as $spps)
                    <option value="{{$spps->id}}" @selected($spps->id === $pembayaran->spp_id)>{{$spps->tahun}} | {{$spps->amount}}</option>

                    @endforeach
                </select>
                @error('spp_id')
                <p class='warn'>{{$message}}</p>
                @enderror
            </li>
             <li>
                <label for="">Pengguna</label>
                <input type="text" id="petugas" placeholder='Cari Petugas' autocomplete='off'>
                <!-- <input type="text" name="" id=""> -->
                <select name="pengguna_id" id="petugasopt">
                    <option value="">Pilih Petugas</option>
                    @foreach($petugas as $petgas)
                    <option value="{{$petgas->id}}" @selected($petgas->id === $pembayaran->pengguna_id)>{{$petgas->nama}}</option>
                    @endforeach
                </select>
                @error('spp_id')
                <p class='warn'>{{$message}}</p>
                @enderror
            </li>
             <li>
                <label for="">Pay Date</label>
                <input type="date" name="pay_date" id="" autocomplete='off'>
               
                @error('pay_date')
                <p class='warn'>{{$message}}</p>
                @enderror
            </li>
             <li>
                <label for="">Month</label>
                <input type="text" value='{{old("month",$pembayaran->month)}}' name="month" id="" autocomplete='off'>
               
                @error('month')
                <p class='warn'>{{$message}}</p>
                @enderror
            </li>
              <li>
                <label for="">Amount</label>
                <input type="number" name="amount" value='{{old("amount",$pembayaran->amount)}}' id="" autocomplete='off'>
               
                @error('amount')
                <p class='warn'>{{$message}}</p>
                @enderror
            </li>
             <li class='stat'>
                <label for="">Status</label>
                <div class="stl">
                    <label for="st1">

                <input type="radio" id='st1' name='status' value='lunas' @checked($pembayaran->status === 'lunas')> 
                <div class='nas'><div>Lunas</div></div>

                </label>
                <label for="st2">

                <input type="radio" id='st2' name='status' value='belum' @checked($pembayaran->status === 'belum')>
                <div class='lum'><span>Belum</span></div>

                </label>
                </div>


                <!-- <select name="status" id="">
                    <option value="" disabled selected>Pilih Status</option>
                    <option value="lunas">Lunas</option>
                    <option value="belum">Belum lunas</option>
                </select> -->
                @error('spp_id')
                <p class='warn'>{{$message}}</p>
                @enderror
            </li>
            <li>
                <button type='submit'>Save</button>
            </li>
        </ul>
    </form>


</div>
<script>
let siswa = document.querySelector('#siswa');
let sisopt = document.querySelector('#sisopt');
let tarif = document.querySelector('#tarif');
let tarifopt = document.querySelector('#tarifopt');
let petugas = document.querySelector('#petugas');
let petugasopt = document.querySelector('#petugasopt');

petugas.addEventListener('input',()=>{
    petugass(petugas.value);
})

 

async function petugass(nama){
    petugasopt.innerHTML = '';
    let data = await fetch(`/admin/petugas/${nama}`);
    data = await data.json();

    
    data.forEach(petgas =>{

        petugasopt.innerHTML += `<option value='${petgas.id}'>${petgas.nama}</option>`;
    })
    
}















siswa.addEventListener('input',()=>{
    siswas(siswa.value);
})

   async function siswas(key){
        sisopt.innerHTML = '';
        let data = await fetch(`/admin/siswale/${key}`);
        data = await data.json();
        data.forEach(datas => {
           sisopt.innerHTML += `<option value='${datas.id}'>${datas.nama}</option>` 
        });
    }


    tarif.addEventListener('input',()=>{
       spp(tarif.value);
    })


// console.log(tarifopt);


 async function spp(spp){
    tarifopt.innerHTML = '';
    let spps = await fetch(`/admin/spp/${spp}`);
    spps = await spps.json();
    // console.log(spps);
    spps.forEach(el => {
           tarifopt.innerHTML += `<option value='${el.id}'>${el.tahun} | ${el.amount}</option>`;
            
    });
   

 }

</script>




</div>

</x-dashboard>