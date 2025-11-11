<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class WelcomeController extends Controller
{
    public function index()
    {
        return response()->json([
        'success' => true,
        'message' => 'Data berhasil diambil'
    ], 200); // 200 artinya OK          
    }
}
