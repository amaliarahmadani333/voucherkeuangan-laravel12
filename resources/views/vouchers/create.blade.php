@extends('layouts.app')
@section('title', 'Input Voucher')

@section('content')
<div class="row justify-content-center">
    <div class="col-xl-9">
        <div class="card card-soft">
            <div class="card-body p-4 p-md-5">
                <div class="d-flex justify-content-between align-items-start gap-3 mb-4">
                    <div>
                        <h4 class="mb-1">Input Voucher Kas Kecil</h4>
                        <div class="text-muted">Isi transaksi masuk/keluar dan lampirkan bukti.</div>
                    </div>
                    <div class="text-end">
                        <div class="text-muted small">No Voucher</div>
                        <div class="text-mono fw-semibold">V-OUT/2026/01/001</div>
                    </div>
                </div>

                <form method="post" action="#" enctype="multipart/form-data" id="voucherForm">
                    @csrf

                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Tanggal</label>
                            <input type="date" class="form-control" value="{{ date('Y-m-d') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">User Input</label>
                            <input type="text" class="form-control" value="Budi Santoso (Auto)" disabled>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Tipe Voucher</label>
                            <div class="d-flex gap-3 mt-2">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="type" id="expense" checked>
                                    <label class="form-check-label" for="expense">Pengeluaran</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="type" id="income">
                                    <label class="form-check-label" for="income">Pemasukan</label>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Kategori Akun (COA)</label>
                            <select class="form-select">
                                <option selected>6001 - Biaya Perjalanan</option>
                                <option>6002 - Biaya Makan</option>
                                <option>6003 - ATK</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Nominal</label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" class="form-control" placeholder="150000" min="0" step="1000">
                            </div>
                            <div class="form-text">Angka tanpa titik/koma. (Validasi mata uang nanti di backend)</div>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Keterangan</label>
                            <textarea class="form-control" rows="3"
                                placeholder="Contoh: Grab ke Kantor Pajak"></textarea>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Bukti Transaksi <span class="text-danger">*</span></label>

                            <input type="file" class="d-none" id="proofFile" accept=".jpg,.jpeg,.png,.pdf">

                            <div class="dropzone" id="dropzone">
                                <div class="icon">⬆</div>
                                <div class="flex-grow-1">
                                    <div class="fw-semibold">Drag & drop atau klik untuk upload</div>
                                    <div class="text-muted small">Support: JPG/PNG/PDF • Maks 2MB</div>
                                </div>
                                <button class="btn btn-outline-secondary btn-sm" type="button">Pilih File</button>
                            </div>

                            <div class="mt-3 d-none" id="fileMeta">
                                <div
                                    class="alert alert-secondary mb-0 d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="fw-semibold" id="fileName">-</div>
                                        <div class="small text-muted" id="fileSize">-</div>
                                    </div>
                                    <button type="button" class="btn btn-sm btn-outline-danger"
                                        id="removeFile">Hapus</button>
                                </div>
                            </div>

                            <div class="mt-3 d-none" id="filePreviewWrap">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="fw-semibold mb-2">Preview</div>
                                        <div id="filePreview"></div>
                                    </div>
                                </div>
                            </div>

                            <div class="form-text mt-2">
                                Voucher tidak boleh disimpan jika belum upload bukti (akan ditegakkan di backend).
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <button type="button" class="btn btn-outline-secondary">Batal</button>
                        <button type="submit" class="btn btn-primary" id="saveBtn" disabled>Simpan Voucher</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const dropzone = document.getElementById('dropzone');
    const fileInput = document.getElementById('proofFile');
    const fileMeta = document.getElementById('fileMeta');
    const fileName = document.getElementById('fileName');
    const fileSize = document.getElementById('fileSize');
    const removeFile = document.getElementById('removeFile');
    const saveBtn = document.getElementById('saveBtn');

    const previewWrap = document.getElementById('filePreviewWrap');
    const preview = document.getElementById('filePreview');

    function humanSize(bytes) {
        const units = ['B', 'KB', 'MB', 'GB'];
        let i = 0; let b = bytes;
        while (b >= 1024 && i < units.length - 1) { b /= 1024; i++; }
        return `${b.toFixed(i === 0 ? 0 : 1)} ${units[i]}`;
    }

    function clearFile() {
        fileInput.value = '';
        fileMeta.classList.add('d-none');
        previewWrap.classList.add('d-none');
        preview.innerHTML = '';
        saveBtn.disabled = true;
    }

    function renderPreview(file) {
        preview.innerHTML = '';
        const ext = (file.name.split('.').pop() || '').toLowerCase();

        if (['jpg', 'jpeg', 'png'].includes(ext)) {
            const img = document.createElement('img');
            img.style.maxWidth = '100%';
            img.style.borderRadius = '12px';
            img.src = URL.createObjectURL(file);
            preview.appendChild(img);
            previewWrap.classList.remove('d-none');
            return;
        }

        if (ext === 'pdf') {
            const info = document.createElement('div');
            info.className = 'text-muted';
            info.innerHTML = 'File PDF terpilih. Preview PDF biasanya ditampilkan via embed/iframe (nanti saat backend storage siap).';
            preview.appendChild(info);
            previewWrap.classList.remove('d-none');
            return;
        }
    }

    function setFile(file) {
        // Validasi ringan UI (backend tetap wajib)
        const allowed = ['image/jpeg', 'image/png', 'application/pdf'];
        if (!allowed.includes(file.type)) {
            alert('Format tidak didukung. Pilih JPG/PNG/PDF.');
            return;
        }
        if (file.size > 2 * 1024 * 1024) {
            alert('Maksimum ukuran file 2MB.');
            return;
        }

        fileName.textContent = file.name;
        fileSize.textContent = humanSize(file.size);
        fileMeta.classList.remove('d-none');
        saveBtn.disabled = false;

        renderPreview(file);
    }

    dropzone.addEventListener('click', () => fileInput.click());

    dropzone.addEventListener('dragover', (e) => {
        e.preventDefault();
    });

    dropzone.addEventListener('drop', (e) => {
        e.preventDefault();
        const f = e.dataTransfer.files?.[0];
        if (!f) return;
        // set input file (tidak semua browser izinkan programmatic set, jadi kita hanya pakai untuk UI)
        setFile(f);
    });

    fileInput.addEventListener('change', () => {
        const f = fileInput.files?.[0];
        if (!f) return clearFile();
        setFile(f);
    });

    removeFile.addEventListener('click', clearFile);
</script>
@endpush