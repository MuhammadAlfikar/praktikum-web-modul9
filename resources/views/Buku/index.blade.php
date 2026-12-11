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

    {{-- Form pencarian dan filter kategori --}}
    <form method="GET" action="{{ route('buku.index') }}">
        <p>
            Cari judul:
            <input type="text" name="cari" value="{{ $cari }}">
        </p>

        <p>
            Kategori:
            <select name="kategori_id">
                <option value="">Semua</option>

                @foreach ($kategoris as $kategori)
                    <option
                        value="{{ $kategori->id }}"
                        @selected((string) $kategoriId === (string) $kategori->id)
                    >
                        {{ $kategori->nama }}
                    </option>
                @endforeach
            </select>
        </p>

        <button type="submit">Terapkan</button>
    </form>

    @if(session('success'))
        <p>{{ session('success') }}</p>
    @endif

    @can('kelola-buku')
        <p>
            <a href="{{ route('buku.create') }}">Tambah Buku</a>
        </p>
    @endcan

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
            @forelse($bukus as $buku)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $buku->kode }}</td>
                    <td>{{ $buku->judul }}</td>
                    <td>{{ $buku->kategori->nama }}</td>

                    @can('kelola-buku')
                        <td>
                            <a href="{{ route('buku.edit', $buku->id) }}">
                                Ubah
                            </a>

                            <form
                                action="{{ route('buku.destroy', $buku->id) }}"
                                method="POST"
                            >
                                @csrf
                                @method('DELETE')

                                <button type="submit">Hapus</button>
                            </form>
                        </td>
                    @endcan
                </tr>
            @empty
                <tr>
                    <td colspan="{{ auth()->user()->can('kelola-buku') ? 5 : 4 }}">
                        Buku tidak ditemukan.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>
