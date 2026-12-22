<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kalkulator BMI</title>
</head>
<body>
    <h1>Kalkulator BMI</h1>

    @if ($errors->any())
        <p style="color: red">{{ $errors->first() }}</p>
    @endif

    <form method="POST" action="/bmi">
        @csrf
        <label>Berat (kg) <input type="text" name="berat" value="{{ old('berat') }}"></label>
        <label>Tinggi (cm) <input type="text" name="tinggi" value="{{ old('tinggi') }}"></label>
        <button type="submit">Hitung</button>
    </form>

    @if ($bmi !== null)
        <p>BMI: {{ $bmi }}</p>
        <p>Kategori: {{ $kategori }}</p>
    @endif
</body>
</html>