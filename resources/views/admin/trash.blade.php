@extends('admin.layout')

@section('content')
<div class="container">
    <h4 class="mt-5">Trash🚮🗑️</h4>
    
    <div class="mb-3">
        <a href="{{ route('admin.index') }}" class="btn btn-secondary">Kembali ke Data Utama</a>
        
        @if(count($datas) > 0)
            <form action="{{ route('admin.restore_all') }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit" class="btn btn-primary" onclick="return confirm('Kembalikan semua data?')">
                    Undo All
                </button>
            </form>
        @endif
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Alamat</th>
                <th>Username</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($datas as $data)
            <tr>
                <td>{{ $data->id_admin }}</td>
                <td>{{ $data->nama }}</td>
                <td>{{ $data->alamat }}</td>
                <td>{{ $data->username }}</td>
                <td>
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                        data-bs-target="#undoModal{{ $data->id_admin }}">
                        Undo
                    </button>
                    <div class="modal fade" id="undoModal{{ $data->id_admin }}" tabindex="-1"
                        aria-labelledby="hapusModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">                                        
                                    <h5 class="modal-title" id="hapusModalLabel">Konfirmasi</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <form action="{{ route('admin.restore', $data->id_admin) }}" method="POST" style="display:inline;">                                    @csrf
                                    <div class="modal-body">
                                        Apakah anda yakin ingin
                                        Mengembalikan data ini? 
                                    </div>
                                    <div class="modal-footer">
                                       <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                       <button type="submit" class="btn btn-primary">Ya</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    
                    <button type="button" class="btn btn-danger" data-bs-toggle="modal"
                        data-bs-target="#hapusModal{{ $data->id_admin }}">
                        Hapus
                    </button>
                    <!-- Modal -->
                    <div class="modal fade" id="hapusModal{{ $data->id_admin }}" tabindex="-1"
                        aria-labelledby="hapusModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">                                        <h5 class="modal-title" id="hapusModalLabel">Konfirmasi</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <form action="{{ route('admin.force_delete', $data->id_admin) }}" method="POST">
                                    @csrf
                                    <div class="modal-body">
                                        Apakah anda yakin ingin
                                        menghapus data ini secara permanen?
                                    </div>
                                    <div class="modal-footer">
                                       <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                       <button type="submit" class="btn btn-primary">Ya</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </td>
                </tr>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center">Trash kosong.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection