@extends('layoutadmin.main')

@section('content')
  <h2>Update Buku</h2>

  @if ($errors->any())
    <div class="alert alert-danger">
      <ul class="mb-0">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <form method="POST" action="/buku/update/{{ $dataBuku->kd_buku }}">
    @csrf
    <div class="mb-3">
      <label class="form-label">KODE BUKU</label>
      <input type="text" class="form-control" value="{{ $dataBuku->kd_buku }}" disabled>
    </div>
    <div class="mb-3">
      <label class="form-label">JUDUL BUKU</label>
      <input type="text" name="judul_buku" class="form-control"
             value="{{ old('judul_buku', $dataBuku->judul_buku) }}" required>
    </div>
    <div class="mb-3">
      <label class="form-label">TAHUN TERBIT</label>
      <input type="number" name="tahun_terbit" class="form-control" min="1900" max="2100"
             value="{{ old('tahun_terbit', $dataBuku->tahun_terbit) }}" required>
    </div>
    <div class="mb-3">
      <label class="form-label">KATEGORI</label>
      <select name="kd_kategori" class="form-control" required>
        @foreach ($dataKategori as $item)
          <option value="{{ $item->kd_kategori }}"
            {{ old('kd_kategori', $dataBuku->kd_kategori) == $item->kd_kategori ? 'selected' : '' }}>
            {{ $item->nama_kategori }}
          </option>
        @endforeach
      </select>
    </div>
    <a href="/buku" class="btn btn-secondary">KEMBALI</a>
    <button type="submit" class="btn btn-primary">UPDATE</button>
  </form>
@endsection
