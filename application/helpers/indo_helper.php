<?php
defined('BASEPATH') or exit('No direct script access allowed');

function bulan_indonesia($bulan)
{
  $namaBulan = [
    1 => 'Januari',
    2 => 'Februari',
    3 => 'Maret',
    4 => 'April',
    5 => 'Mei',
    6 => 'Juni',
    7 => 'Juli',
    8 => 'Agustus',
    9 => 'September',
    10 => 'Oktober',
    11 => 'November',
    12 => 'Desember'
  ];

  $bulan = (int)$bulan;
  return $namaBulan[$bulan] ?? 'Tidak Diketahui';
}