<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthYogaController extends Controller
{
        // --- FITUR REGISTER ALA YOGA ---
    public function register(Request $request) {
        // 1. Validasi menumpuk di Controller
        $request->validate([
            'name' => 'required',
            'email' => 'required',
            'password' => 'required'
        ]);

        // 2. KESALAHAN KASUS 3: Password disimpan apa adanya!
        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = $request->password; // Sangat fatal!
        $user->save();

        // 3. Me-return model User secara langsung.
        // Artinya, password plaintext tadi ikut terkirim ke response API Frontend!
        return response()->json([
            'status' => 'sukses',
            'data' => $user 
        ]);
    }

    // --- FITUR LOGIN ALA YOGA ---
    public function login(Request $request) {
        // 1. KESALAHAN KASUS 1: Cuma nyari email, tidak mempedulikan password
        $user = User::where('email', $request->email)->first();

        if ($user) {
            // Karena cuma cek email, siapapun yang tahu email orang lain bisa masuk!
            $token = $user->createToken('token')->plainTextToken;
            
            return response()->json([
                'status' => 'sukses',
                'token' => $token,
                'user' => $user // Lagi-lagi, ngirim seluruh isi tabel user tanpa disaring
            ]);
        }

        return response()->json(['message' => 'Gagal login'], 401);
    }
}
