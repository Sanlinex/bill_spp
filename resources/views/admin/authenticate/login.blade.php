<x-layout>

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
<form action="{{route('login.store')}}" method='post'>
    @csrf
    <img class='txs' src="{{ asset('image/fr1.jpg') }}" alt="">
<div class="wraplog">
   <div class="wps">
     <div class="imge">
        <img src="{{ asset('image/fr1.jpg') }}" class='sts'  alt="">
        <div class="txts3">
            <p>Website Management &raquo</p>
        </div>
        <div class="txts2">
            <h1>Manage</h1>
            <h1>Your</h1>
            <h1>Bussiness</h1>
        </div>
    </div>
    <div class="log">
        <ul>
            <li class='csfine'>
                <h1>Admin-SPP</h1>
                <p>Enter Your Password and Name</p>
            </li>
            <li>
                <label for="">Nama</label>
                <input type="text" name="nama" id="name">
            </li>
            <li>
                <label for="">Password</label>
                <input type="password" name="password" id="password">
            </li>
             <li>
                <button type='submit'>Log in</button>
            </li>
        </ul>
    </div>
   </div>
</div>
</form>

</x-layout>