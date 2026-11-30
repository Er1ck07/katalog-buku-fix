<?php

namespace App\Http\Controllers\mahasiswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index(){
        $judul = 'Daftar Mahasiswa';
        $data = ['Dyo','Anggara','Daksana','Prayugo'];
        $nilai = [80, 90, 50, 60];

        return view('mahasiswa.index', compact('judul','data','nilai'));
    }

}
