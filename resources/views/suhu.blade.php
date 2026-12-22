<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Konversi Suhu</title>
</head>
<body>
    <h1>Konversi Suhu</h1>

    @if ($errors->any())
        <p style="color: red">{{ $errors->first() }}</p>
    @endif

    <form method="POST" action="/suhu">
        @csrf
        <input type="text" name="nilai" value="{{ old('nilai') }}">
        <select name="arah">
            <option value="c_ke_f">Celsius ke Fahrenheit</option>
            <option value="f_ke_c">Fahrenheit ke Celsius</option>
            <option value="c_ke_k">Celsius ke Kelvin</option>
        </select>
        <button type="submit">Hitung</button>
    </form>

    @if ($hasil !== null)
        <p>Hasil: {{ $hasil }}</p>
    @endif
</body>
</html>