<div class="modal fade" id="confirmationDelete-{{ $resident->id }}" tabindex="-1"
     aria-labelledby="deleteModalLabel-{{ $resident->id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h3 class="modal-title" id="deleteModalLabel-{{ $resident->id }}">
                    Konfirmasi Hapus
                </h3>
                <button type="button" class="btn btn-default" data-bs-dismiss="modal" aria-label="Tutup">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                Apakah kamu yakin ingin menghapus data penduduk
                <strong>{{ $resident->name }}</strong> (NIK: {{ $resident->nik }})?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <form action="/resident/{{ $resident->id }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>
