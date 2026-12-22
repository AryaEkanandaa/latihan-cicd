<?php

namespace App\Http\Controllers;

use App\Services\KalkulatorBmi;
use Illuminate\Http\Request;

class BmiController extends Controller
{
    public function index()
    {
        return view('bmi', ['bmi' => null, 'kategori' => null]);
    }

    public function hitung(Request $request)
    {
        $data = $request->validate([
            'berat' => ['required', 'numeric', 'gt:0'],
            'tinggi' => ['required', 'numeric', 'gt:0'],
        ]);

        $bmi = KalkulatorBmi::hitung((float) $data['berat'], (float) $data['tinggi']);

        return view('bmi', [
            'bmi' => $bmi,
            'kategori' => KalkulatorBmi::kategori($bmi),
        ]);
    }
}