<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        $data = [
            'title'      => 'Dashboard',
            'activeMenu' => 'dashboard',
            'nama'       => 'Achmad Nur Arifin',
            'nim'        => '25.230.0029',
        ];

        return view('pages/dashboard', $data);
    }

    public function profil(): string
    {
        $data = [
            'title'      => 'Profil Mahasiswa',
            'activeMenu' => 'profil',
            'mahasiswa'  => [
                'nama'     => 'Achmad Nur Arifin',
                'nim'      => '25.230.0029',
                'prodi'    => 'Sistem Informasi',
                'kelas'    => '3P51',
                'kampus'   => 'Institut Widya Pratama Pekalongan',
                'semester' => '3',
                'status'   => 'Aktif',
            ]
        ];

        return view('pages/profil', $data);
    }
}