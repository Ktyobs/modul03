<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
public function index()
{
    $data = [
        'nama' => 'Priscillia Angelica Natasya Sihite',
        'nim'  => '09020282428055'
    ];

    return view('mahasiswa.index', $data);

}

}
