<?php

namespace App\Controllers;

class Dashboard extends BaseController
 {
    public function index()
 {
        // Cek apakah bukan admin
        if ( session()->get( 'role' ) != 'admin' ) {
            return redirect()->to( '/login' );
        }

        // Jika admin, tampilkan dashboard
        return view( 'dashboard/index' );
    }
}