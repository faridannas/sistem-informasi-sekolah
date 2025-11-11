<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $users = [
            ['id' => 1, 'nama' => 'Syafiq Rizky', 'email' => 'syafiq@example.com'],
            ['id' => 2, 'nama' => 'Dina Rahma', 'email' => 'dina@example.com'],
        ];

        return response()->json([
            'success' => true,
            'data' => $users
        ]);
    }

    public function show($id)
{
    $users = [
        ['id' => 1, 'nama' => 'Syafiq Rizky', 'email' => 'syafiq@example.com'],
        ['id' => 2, 'nama' => 'Dina Rahma', 'email' => 'dina@example.com'],
    ];

    $user = collect($users)->firstWhere('id', $id);

    if ($user) {
        return response()->json([
            'success' => true,
            'data' => $user
        ]);
    }

    return response()->json([
        'success' => false,
        'message' => 'User tidak ditemukan'
    ], 404);
}

public function store(Request $request)
{
    $nama = $request->input('nama');
    $email = $request->input('email');

    return response()->json([
        'success' => true,
        'message' => 'User baru berhasil dibuat',
        'data' => [
            'id' => rand(3, 100),
            'nama' => $nama,
            'email' => $email
        ]
    ], 201);
}
}

