@extends('layouts.main')

@section('content')
<section class="counts section-bg">
  <div class="section-title">
    <h2>Produk Hukum Desa</h2>
  </div>

  <div class="container">
    <div class="table-responsive">
      <table id="produkHukumTable" class="table table-striped align-middle">
        <thead>
          <tr>
            <th style="width:60px;">No</th>
            <th>Judul Informasi</th>
            <th style="width:100px;">Tahun</th>
            <th style="width:180px;">Kategori</th>
            <th style="width:180px;">Tanggal Upload</th>
            <th style="width:160px;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($items as $i => $item)
            <tr>
              <td>{{ $items->firstItem() + $i }}</td>
              <td>{{ $item->judul }}</td>
              <td>{{ $item->tahun }}</td>
              <td>{{ $item->kategori }}</td>
              <td>{{ optional($item->tanggal_upload)->format('Y-m-d H:i') }}</td>
              <td>
                @if ($item->file_path)
                 <a href="{{ route('produk-hukum-desa.file', $item->id) }}" target="_blank" class="btn btn-sm btn-primary">
  Lihat Dokumen
</a>

                @else
                  <span class="text-muted">Tidak ada file</span>
                @endif
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="text-center text-muted py-4">Belum ada data.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    {{-- Pagination --}}
    <div class="mt-3">
      {{ $items->links() }}
    </div>
  </div>
</section>
@endsection
