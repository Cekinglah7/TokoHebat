<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class AdminController extends Controller {

    public function showUser($id) {
        // KESALAHAN KEDUA: Percaya buta pada parameter URL ($id).
        // Yoga langsung nyari data user berdasarkan angka yang diketik di URL.
        $user = User::find($id);

        if ($user) {
            // Seluruh data user (termasuk password) langsung dikirim.
            return response()->json([
                'status' => 'sukses',
                'data' => $user 
            ]);
        }

        return response()->json(['message' => 'User tidak ada'], 404);
    }
}