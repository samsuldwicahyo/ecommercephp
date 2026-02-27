{{-- File: resources/views/admin/users/partials/delete-modal.blade.php --}}

<div class="modal fade" id="deleteUserModal{{ $user->id }}" tabindex="-1" aria-labelledby="deleteUserModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="deleteUserModalLabel">Konfirmasi Hapus Pengguna</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin menghapus pengguna:</p>
                <p class="fw-bold fs-5 text-danger">{{ $user->name }} (ID: #{{ $user->id }})</p>
                <p class="small text-muted">Aksi ini tidak dapat dibatalkan. Semua data terkait pengguna ini akan dihapus.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                
                {{-- Form Penghapusan (Menggunakan route destroy) --}}
                <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger fw-bold">
                        Ya, Hapus Permanen
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>