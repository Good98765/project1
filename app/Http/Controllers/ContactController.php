<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        // return 'selamat datang di halaman utama via controller';
        return view('pages.contact');
    }
}
