<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body stye='background:white;'>
    <div class="wraping">
        <h1>Rekap Pembayaran SPP</h1>
        <h2>{{request('month') ?? 'Semua Rekap'}}</h2>
 <div class="wrps">
      <table border='1'>
        <thead>
            <tr>
                <th>No</th>
                <th>Siswa</th>
                <th>SPP</th>
                <th>Petugas</th>
                <th>Pay Date</th>
                <th>Month</th>
                <th>Amount</th>
                



            </tr>
        </thead>
        <tbody>
            <?php $total = 0 ?>
           @forelse($pembayaran as $index => $pembayarans)
             <tr>
                <?php $total = $total + $pembayarans->amount ?>
                <td>{{$index + 1}}</td>
                <td>{{$pembayarans->siswa->nama}}</td>
                <td>Rp.{{number_format($pembayarans->spp->amount)}}</td>
                <td>{{$pembayarans->pengguna->nama}}</td>
                <td>{{$pembayarans->pay_date}}</td>
                <td>{{$pembayarans->month}}</td>
                <td>Rp.{{number_format($pembayarans->amount)}}</td>







            </tr>
           @empty
        <tr>
            <td colspan='7'>Not Found</td>
        </tr>
           @endforelse
     <tr class='tos'>
                <td>total </td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td>Rp <?php echo number_format($total) ?></td>
            </tr>
        </tbody>
     

    </table>
  </div>
    </div>
 <script>
    setTimeout(() => {
        window.print();
    }, 5000);
 </script>
</body>
</html>