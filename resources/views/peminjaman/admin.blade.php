<!DOCTYPE html>
<html>
<head>
    <title>Kelola Peminjaman Buku</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Kelola Peminjaman Buku</h4>
        </div>

        <div class="card-body">

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert">
                    </button>
                </div>
            @endif

            @if($peminjaman->count() > 0)

                <table class="table table-bordered table-hover">

                    <thead class="table-dark">

                        <tr>
                            <th>No</th>
                            <th>Nama Anggota</th>
                            <th>Judul Buku</th>
                            <th>Durasi</th>
                            <th>Biaya</th>
                            <th>Status</th>
                            <th width="250">Ubah Status</th>
                        </tr>

                    </thead>

                    <tbody>

                        @foreach($peminjaman as $item)

                        <tr>

                            <td>{{ $loop->iteration }}</td>

                            <td>{{ $item->user->name }}</td>

                            <td>{{ $item->buku->judul }}</td>

                            <td>{{ $item->durasi }} Hari</td>

                            <td>
                                Rp {{ number_format($item->biaya,0,',','.') }}
                            </td>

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

                            <td>

                                <form action="{{ route('admin.peminjaman.update', $item->id) }}"
                                      method="POST">

                                    @csrf
                                    @method('PUT')

                                    <select name="status"
                                            class="form-select mb-2">

                                        <option value="Menunggu Konfirmasi Pustakawan"
                                            {{ $item->status == 'Menunggu Konfirmasi Pustakawan' ? 'selected' : '' }}>
                                            Menunggu Konfirmasi
                                        </option>

                                        <option value="Sedang Dipinjam"
                                            {{ $item->status == 'Sedang Dipinjam' ? 'selected' : '' }}>
                                            Sedang Dipinjam
                                        </option>

                                        <option value="Sudah Dikembalikan"
                                            {{ $item->status == 'Sudah Dikembalikan' ? 'selected' : '' }}>
                                            Sudah Dikembalikan
                                        </option>

                                    </select>

                                    <button type="submit"
                                            class="btn btn-success btn-sm">
                                        Simpan
                                    </button>

                                </form>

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