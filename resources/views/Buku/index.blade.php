<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Buku</title>
</head>
<body>

    <h1>Daftar Buku</h1>

    <p>
        Masuk sebagai {{ auth()->user()->name }}
        ({{ auth()->user()->role }})
    </p>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">Keluar</button>
    </form>

    @if(session('success'))
        <p>{{ session('success') }}</p>
    @endif

    @can('kelola-buku')
        <a href="{{ route('buku.create') }}">Tambah Buku</a>
    @endcan

    <br><br>

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Judul</th>
                <th>Kategori</th>

                @can('kelola-buku')
                    <th>Aksi</th>
                @endcan
            </tr>
        </thead>

        <tbody>
            @foreach($bukus as $buku)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $buku->kode }}</td>
                    <td>{{ $buku->judul }}</td>
                    <td>{{ $buku->kategori->nama }}</td>

                    @can('kelola-buku')
                        <td>
                            <a href="{{ route('buku.edit', $buku->id) }}">
                                Edit
                            </a>

                            <form action="{{ route('buku.destroy', $buku->id) }}"
                                  method="POST">
                                @csrf
                                @method('DELETE')

                                <button type="submit">Hapus</button>
                            </form>
                        </td>
                    @endcan
                </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>
