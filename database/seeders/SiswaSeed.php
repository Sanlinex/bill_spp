<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\siswa;
use Illuminate\Support\Facades\DB;

class SiswaSeed extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('siswas')->insert([
            [
                'nis'=>'88839263',
                'nama'=>'Muh Rafli Ichsan',
                'kelas_id'=>'2',
                'address'=>'Kota Tangerang,Banten',
                'phone'=>'02388837',
                'password'=>'readme'
            ],
            [
                'nis'=>'3774882666',
                'nama'=>'Velicia marcen',
                'kelas_id'=>'6',
                'address'=>'Tangerang Selatan',
                'phone'=>'083777362',
                'password'=>'readme'
            ],
            [
                'nis'=>'399388477',
                'nama'=>'Noveli senoo',
                'kelas_id'=>'8',
                'address'=>'Kota Tangerang,Banten',
                'phone'=>'003883773',
                'password'=>'readme'
            ],
            [
                'nis'=>'58884993',
                'nama'=>'Nother Funny',
                'kelas'=>'2',
                'address'=>'Jawa Tengah',
                'phone'=>'092888377',
                'password'=>'readme'
            ],
            [
                'nis'=>'5536648326',
                'nama'=>'Pivotly sean',
                'kelas'=>'2',
                'address'=>'Kalimantan Tengah',
                'phone'=>'08888255536',
                'password'=>'readme'
            ],
            [
                'nis'=>'37747299',
                'nama'=>'Entigo vernando',
                'kelas'=>'10',
                'address'=>'Sulawesi Tengah',
                'phone'=>'03994888327',
                'password'=>'readme'
            ],
            [
                'nis'=>'6673555376',
                'nama'=>'El Devega north',
                'kelas'=>'9',
                'address'=>'Nusantara',
                'phone'=>'0727766463',
                'password'=>'readme'
            ],
            [
                'nis'=>'37646636',
                'nama'=>'Neo Vyn',
                'kelas'=>'9',
                'address'=>'Kota Bekasi',
                'phone'=>'02388837',
                'password'=>'readme'
            ],
                [
                'nis'=>'77255536',
                'nama'=>'Virly Eno',
                'kelas'=>'7',
                'address'=>'Jakarta Selatan',
                'phone'=>'0948885736',
                'password'=>'readme'
            ],
        ]);
    }
}
