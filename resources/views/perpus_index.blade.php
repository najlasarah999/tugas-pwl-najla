<h1>Daftar Judul Buku</h1>
<ul>
    @foreach($data_buku as $key => $buku)
        <li>
            <a href="{{ url('/koleksi/' . ($key + 101)) }}">
                {{ $buku }}
            </a>
        </li>
    @endforeach
</ul>