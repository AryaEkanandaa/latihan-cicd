<?php

namespace Tests\Feature;

use Tests\TestCase;

class BmiTest extends TestCase
{
    public function test_halaman_bmi_bisa_dibuka(): void
    {
        $this->get('/bmi')->assertOk()->assertSee('Kalkulator BMI');
    }

    public function test_70_kg_175_cm_menghasilkan_bmi_normal(): void
    {
        $this->post('/bmi', ['berat' => 70, 'tinggi' => 175])
            ->assertOk()
            ->assertSee('BMI: 22.86')
            ->assertSee('Kategori: Normal');
    }

    public function test_bmi_tepat_25_masuk_gemuk(): void
    {
        $this->post('/bmi', ['berat' => 100, 'tinggi' => 200])
            ->assertOk()
            ->assertSee('Kategori: Gemuk');
    }

    public function test_tinggi_nol_ditolak(): void
    {
        $this->post('/bmi', ['berat' => 70, 'tinggi' => 0])
            ->assertSessionHasErrors('tinggi');
    }

    public function test_berat_bukan_angka_ditolak(): void
    {
        $this->post('/bmi', ['berat' => 'abc', 'tinggi' => 175])
            ->assertSessionHasErrors('berat');
    }
}