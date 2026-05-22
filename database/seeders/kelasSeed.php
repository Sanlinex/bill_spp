<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\kelas;
use Illuminate\Support\Facades\DB;
class kelasSeed extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('kelas')->insert([
            [
                'nama'=>'FK INFORMATIC CF1',
                'year'=>'2026'
            ],
              [
                'nama'=>'FK INFORMATIC CF6',
                'year'=>'2026'
              ],
              [
                'nama'=>'FK SP.DOCTOR CF19',
                'year'=>'2026'
              ],
                   [
                'nama'=>'FK SP.DOCTOR C21',
                'year'=>'2026'
              ],
                [
                'nama'=>'FK PSIKOLOGY P2',
                'year'=>'2026'
              ],
                [
                'nama'=>'FK PSIKOLOGY P9',
                'year'=>'2026'
              ],
               [
                'nama'=>'FK PSIKOLOGY P36',
                'year'=>'2026'
              ],
                    [
                'nama'=>'FK SASTRA JERMAN SJ10',
                'year'=>'2026'
              ],
                     [
                'nama'=>'FK SASTRA JEPANG SJ8',
                'year'=>'2026'
              ],
                     [
                'nama'=>'FK MAGISTER DOCTOR MD182',
                'year'=>'2026'
              ],
                      [
                'nama'=>'FK MAGISTER DOCTOR MD12',
                'year'=>'2026'
              ],
            ]);
    }
}
