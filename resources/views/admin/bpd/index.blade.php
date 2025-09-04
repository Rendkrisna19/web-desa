@extends('admin.layouts.main')

@section('content')
<div class="row">
  <div class="col-lg-12 d-flex align-items-stretch">
    <div class="card w-100">
      <div class="card-header bg-primary d-flex justify-content-between align-items-center">
        <h5 class="card-title fw-semibold text-white mb-0">Daftar BPD</h5>
        <a href="{{ route('admin.bpd.create') }}" class="btn btn-light">+ Tambah</a>
      </div>

      <div class="card-body">
        @if(session('ok')) <div class="alert alert-success">{{ session('ok') }}</div> @endif

        <div class="table-responsive">
          <table class="table align-middle">
            <thead>
              <tr>
                <th>#</th>
                <th>Foto</th>
                <th>Judul</th>
                <th>Urutan</th>
                <th>Status</th>
                <th>Update</th>
                <th width="140">Aksi</th>
              </tr>
            </thead>
            <tbody>
              @forelse($items as $i => $row)
                <tr>
                  <td>{{ $items->firstItem() + $i }}</td>
                  <td>
                    @if($row->image_path)
                      <img src="{{ Storage::url($row->image_path) }}" alt="" style="height:48px;border-radius:6px;object-fit:cover">
                    @else
                      <span class="text-muted">-</span>
                    @endif
                  </td>
                  <td>{{ $row->title }}</td>
                  <td>{{ $row->sort_order }}</td>
                  <td>
                    <span class="badge {{ $row->is_active ? 'bg-success' : 'bg-secondary' }}">
                      {{ $row->is_active ? 'Aktif' : 'Nonaktif' }}
                    </span>
                  </td>
                  <td>{{ $row->updated_at->format('d M Y') }}</td>
                  <td>
                    <a href="{{ route('admin.bpd.edit', $row->id) }}" class="btn btn-warning btn-sm"><i class="ti ti-edit"></i></a>
                    <form action="{{ route('admin.bpd.destroy', $row->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data ini?')">
                      @csrf @method('DELETE')
                      <button class="btn btn-danger btn-sm"><i class="ti ti-trash"></i></button>
                    </form>
                  </td>
                </tr>
              @empty
                <tr><td colspan="7" class="text-center text-muted">Belum ada data.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>

        <div class="mt-3">{{ $items->links() }}</div>
      </div>
    </div>
  </div>
</div>
@endsection
