<!DOCTYPE html>
<html>
<head>
    <title>Form Peminjaman Buku</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Form Peminjaman Buku</h4>
        </div>

        <div class="card-body">

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('peminjaman.store') }}" method="POST">

                @csrf

                <div class="mb-3">
                    <label class="form-label">
                        Pilih Buku
                    </label>

                    <select name="buku_id" class="form-select" required>

                        <option value="">
                            -- Pilih Buku --
                        </option>

                        @foreach($bukus as $buku)

                            <option value="{{ $buku->id }}">
                                {{ $buku->judul }} - {{ $buku->pengarang }}
                            </option>

                        @endforeach

                    </select>

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Durasi Peminjaman (Hari)
                    </label>

                    <input
                        type="number"
                        name="durasi"
                        class="form-control"
                        min="1"
                        required>

                </div>

                <div class="alert alert-info">

                    <strong>Ketentuan :</strong>

                    <ul class="mb-0">
                        <li>1 - 3 Hari : Gratis</li>
                        <li>Lebih dari 3 Hari : Rp2.000 / hari tambahan</li>
                    </ul>

                </div>

                <button class="btn btn-success">
                    Simpan Peminjaman
                </button>

                <a href="{{ route('peminjaman.index') }}"
                   class="btn btn-secondary">

                    Kembali

                </a>

            </form>

        </div>

    </div>

</div>

</body>
</html>