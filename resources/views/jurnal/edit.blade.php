<!DOCTYPE html>
<html>
<head>
    <title>Edit Jurnal - PKL</title>
    <style>
        body { font-family: Arial; background: #667eea; padding: 20px; }
        .container { max-width: 600px; margin: 0 auto; background: white; border-radius: 20px; padding: 25px; }
        h1 { text-align: center; color: #2c3e50; }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; font-weight: bold; }
        textarea { width: 100%; padding: 10px; border-radius: 10px; border: 1px solid #ddd; }
        button { background: #f39c12; color: white; padding: 12px; border: none; border-radius: 10px; width: 100%; font-size: 16px; cursor: pointer; }
    </style>
</head>
<body>
    <div class="container">
        <h1>✏️ Edit Jurnal</h1>
        <p style="text-align: center;">📅 {{ $jurnal->tanggal }}</p>

        <form method="POST" action="{{ url('/jurnal/'.$jurnal->id_jurnal) }}">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>📋 Kegiatan</label>
                <textarea name="kegiatan" rows="4" required>{{ $jurnal->kegiatan }}</textarea>
            </div>

            <div class="form-group">
                <label>📊 Hasil / Output</label>
                <textarea name="hasil_kegiatan" rows="3">{{ $jurnal->hasil_kegiatan }}</textarea>
            </div>

            <button type="submit">🔄 Update Jurnal</button>
        </form>

        <a href="{{ url('/jurnal') }}" style="display: block; text-align: center; margin-top: 15px;">← Kembali</a>
    </div>
</body>
</html>