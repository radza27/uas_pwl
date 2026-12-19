@extends('layoutadmin.main')

@section('content')
  @if (session('success'))
    <div class="alert alert-success alert-dismissible fade show">
      {{ session('success') }}
      <button type="button" class="close" data-dismiss="alert">&times;</button>
    </div>
  @endif

  <a href="/buku/create" class="btn btn-success mb-3">
    <i class="fas fa-plus"></i> Tambah Buku
  </a>

  <table id="tabelBuku" class="table table-bordered table-striped">
    <thead>
      <tr>
        <th>Kode</th>
        <th>Judul Buku</th>
        <th>Tahun Terbit</th>
        <th>Kategori</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      @foreach ($dataBuku as $item)
        <tr>
          <td>{{ $item->kd_buku }}</td>
          <td>{{ $item->judul_buku }}</td>
          <td>{{ $item->tahun_terbit }}</td>
          <td>{{ $item->nama_kategori }}</td>
          <td>
            <a href="/buku/edit/{{ $item->kd_buku }}" class="btn btn-sm btn-warning">Edit</a>
            <a href="/buku/destroy/{{ $item->kd_buku }}" class="btn btn-sm btn-danger"
               onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
          </td>
        </tr>
      @endforeach
    </tbody>
  </table>
@endsection

@section('javascript')
<script>
  $(function () {
    $('#tabelBuku').DataTable({ responsive: true, autoWidth: false });
  });
</script>
@endsection
