<!DOCTYPE html>
<html>
<head>
    <title>Data Peminjaman</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">

            <h4 class="mb-0">
                Data Peminjaman Buku
            </h4>

            <a href="{{ route('peminjaman.create') }}"
               class="btn btn-light">
                + Pinjam Buku
            </a>

        </div>

        <div class="card-body">

            @if(session('success'))

                <div class="alert alert-success">
                    {{ session('success') }}
                </div>

            @endif

            @if($peminjaman->count() > 0)

                <table class="table table-bordered">

                    <thead class="table-dark">

                        <tr>
                            <th>No</th>
                            <th>Judul Buku</th>
                            <th>Durasi</th>
                            <th>Biaya</th>
                            <th>Status</th>
                        </tr>

                    </thead>

                    <tbody>

                        @foreach($peminjaman as $item)

                        <tr>

                            <td>{{ $loop->iteration }}</td>

                            <td>{{ $item->buku->judul }}</td>

                            <td>{{ $item->durasi }} Hari</td>

                            <td>Rp {{ number_format($item->biaya,0,',','.') }}</td>

                            <td>

                                @if($item->status == 'Menunggu Konfirmasi Pustakawan')

                                    <span class="badge bg-warning text-dark">
                                        {{ $item->status }}
                                    </span>

                                @elseif($item->status == 'Sedang Dipinjam')

                                    <span class="badge bg-primary">
                                        {{ $item->status }}
                                    </span>

                                @else

                                    <span class="badge bg-success">
                                        {{ $item->status }}
                                    </span>

                                @endif

                            </td>

                        </tr>

                        @endforeach

                    </tbody>

                </table>

            @else

                <div class="alert alert-info text-center">

                    Belum ada data peminjaman.

                </div>

            @endif

        </div>

    </div>

</div>

</body>
</html>