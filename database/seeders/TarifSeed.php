<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TarifSeed extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('spps')->insert([
            [
                'tahun'=>'2010',
                'amount'=>150000,
            ],
            [
                'tahun'=>'2011',
                'amount'=>250000,
            ],
            [
                'tahun'=>'2012',
                'amount'=>300000,
            ],
            [
                'tahun'=>'2013',
                'amount'=>250000,
            ],
            [
                'tahun'=>'2014',
                'amount'=>500000,
            ],
            [
                'tahun'=>'2015',
                'amount'=>550000,
            ],
            [
                'tahun'=>'2016',
                'amount'=>600000,
            ],
            [
                'tahun'=>'2017',
                'amount'=>800000,
            ],
            [
                'tahun'=>'2018',
                'amount'=>300000,
            ],
             [
                'tahun'=>'2019',
                'amount'=>600000,
            ],
             [
                'tahun'=>'2020',
                'amount'=>300000,
            ],
             [
                'tahun'=>'2021',
                'amount'=>350000,
            ],
               [
                'tahun'=>'2022',
                'amount'=>350000,
            ],
               [
                'tahun'=>'2023',
                'amount'=>450000,
            ],
               [
                'tahun'=>'2024',
                'amount'=>650000,
            ],
               [
                'tahun'=>'2025',
                'amount'=>850000,
            ],


        ]);
    }
}
