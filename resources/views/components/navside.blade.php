<div class="navside">
    <div class="logoadmin">
        <h2>Dashboard</h2>
    <p>Management Web</p>
    </div>
    <div class="point">Master Data</div>
    <ul>
        
    <li class='{{Route::is("dashboard.index") ? "active" : ""}}'>
        <span class='grid-in'>
            <span></span>
            <span></span>
            <span></span>
            <span></span>
        </span>    
        <a href="{{route('dashboard.index')}}">Dashboad</a>
    </li>
        <li class='{{Route::is("kelas.index") ? "active" : "" }}'>
            <i class="fa-solid fa-landmark"></i>
            <a href="{{route('kelas.index')}}">Kelas</a>
        </li>
        <li class='{{Route::is("siswa.index") ? "active" : " " }}'>
            <i class="fa-solid fa-graduation-cap"></i>
            <a href="{{route('siswa.index')}}">Siswa</a>
        </li>
        
         <li class='{{Route::is("spp.index") ? "active" : ""}}'>
            <i class="fa-solid fa-file-invoice-dollar"></i>
            <a href="{{route('spp.index')}}">Tarif SPP</a>
        </li>
         <li class='{{Route::is("petgas.index") ? "active" : ""}}'>
                   <i class="fa-solid fa-user-tie"></i>
            <a href="{{route('petgas.index')}}">Petugas</a>
        </li>
    </ul>
    <div class="point">Pembayaran</div>
    <ul>
         <li class="{{Route::is('pembayaran.index') ? 'active' : ''}}">
          <i class="fa-solid fa-money-bill"></i>
            <a href="{{route('pembayaran.index')}}">Pembayaran Bulanan</a>
        </li>
       
    </ul>
    <div class="point">Laporan</div>
    <ul>
         <li class="{{Route::is('laporan.index') ? 'active' : ''}}">
            <i class="fa-solid fa-bell"></i>
            <a href="{{route('laporan.index')}}">Laporan Persiswa</a>
        </li>
         <li class="{{Route::is('rekap.index') ? 'active' : ''}}">
            <i class="fa-solid fa-book-open"></i>
            <a href="{{route('rekap.index')}}">Rekap</a>
        </li>

         <li class="{{Route::is('tunggakan.index') ? 'active' : ''}}">
                       <i class="fa-solid fa-hand-holding-dollar"></i>

            <a href="{{route('tunggakan.index')}}">Tunggakan</a>
        </li>
    </ul>

</div>