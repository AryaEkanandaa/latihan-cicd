<?php

namespace Tests\Feature;

use Tests\TestCase;

class SuhuTest extends TestCase
{
    public function test_halaman_suhu_bisa_dibuka(): void
    {
        $this->get('/suhu')->assertOk()->assertSee('Konversi Suhu');
    }

    public function test_100_celsius_menjadi_212_fahrenheit(): void
    {
        $this->post('/suhu', ['nilai' => 100, 'arah' => 'c_ke_f'])
            ->assertOk()
            ->assertSee('Hasil: 212');
    }

    public function test_input_bukan_angka_ditolak(): void
    {
        $this->post('/suhu', ['nilai' => 'abc', 'arah' => 'c_ke_f'])
            ->assertSessionHasErrors('nilai');
    }
}