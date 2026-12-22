<?php

namespace App\Http\Controllers;

use App\Services\KonversiSuhu;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SuhuController extends Controller
{
    public function index()
    {
        return view('suhu', ['hasil' => null]);
    }

    public function hitung(Request $request)
    {
        $data = $request->validate([
            'nilai' => ['required', 'numeric'],
            'arah' => ['required', Rule::in(KonversiSuhu::ARAH)],
        ]);

        $hasil = KonversiSuhu::hitung((float) $data['nilai'], $data['arah']);

        return view('suhu', ['hasil' => $hasil]);
    }
}