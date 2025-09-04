@extends('admin.layouts.main')

@section('content')
<div class="row">
  <div class="col-lg-12 d-flex align-items-strech">
    <div class="card w-100">
      <div class="card-header bg-primary">
        <div class="row align-items-center">
          <div class="col-6">
            <h5 class="card-title fw-semibold text-white">Produk Hukum Desa</h5>
          </div>
          <div class="col-6 text-end">
            <a href="{{ route('admin.produk-hukum-desa.create') }}" class="btn btn-light">Tambah</a>
          </div>
        </div>
      </div>
      
      <div class="card-body">
        @if(session('ok'))
          <div class="alert alert-success">{{ session('ok') }}</div>
        @endif

        <div class="table-responsive">
          <table id="table_id" class="table display">
            <thead>
              <tr>
                <th>No</th>
                <th>Judul</th>
                <th>Tahun</th>
                <th>Kategori</th>
                <th>Tanggal Upload</th>
                <th>File</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              @foreach($items as $item)
                <tr>
                  <td>{{ $loop->iteration }}</td>
                  <td>{{ $item->judul }}</td>
                  <td>{{ $item->tahun }}</td>
                  <td>{{ $item->kategori }}</td>
                  <td>{{ optional($item->tanggal_upload)->format('d-m-Y') }}</td>
                  <td>
                    @if($item->file_path)
                      <a href="{{ asset('storage/'.$item->file_path) }}" target="_blank" class="btn btn-sm btn-info">Lihat</a>
                    @else
                      <span class="text-muted">Tidak ada file</span>
                    @endif
                  </td>
                  <td>
                    <a href="{{ route('admin.produk-hukum-desa.edit',$item->id) }}" class="btn btn-sm btn-warning"><i class="ti ti-edit"></i></a>
                    <form action="{{ route('admin.produk-hukum-desa.destroy',$item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data ini?')">
                      @csrf @method('DELETE')
                      <button class="btn btn-sm btn-danger"><i class="ti ti-trash"></i></button>
                    </form>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
  $(document).ready( function () {
    $('#table_id').DataTable();
  });
</script>
@endsection
