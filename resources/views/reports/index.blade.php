@extends('layouts.app')
@section('title', 'Laporan')

@section('content')
<div class="row">
  <div class="col-12">
    <div class="card card-soft mb-4">
      <div class="card-body p-4">
        <h4 class="mb-1">Laporan Transaksi</h4>
        <div class="text-muted">Filter data dan lihat bukti transaksi dalam popup.</div>

        <div class="row g-3 mt-2 align-items-end">
          <div class="col-md-3">
            <label class="form-label">Periode (Mulai)</label>
            <input type="date" class="form-control" value="2026-01-01">
          </div>
          <div class="col-md-3">
            <label class="form-label">Periode (Selesai)</label>
            <input type="date" class="form-control" value="2026-01-31">
          </div>
          <div class="col-md-3">
            <label class="form-label">User</label>
            <select class="form-select">
              <option selected>Semua User</option>
              <option>Budi Santoso</option>
              <option>Andi R</option>
            </select>
          </div>
          <div class="col-md-3">
            <label class="form-label">Status</label>
            <select class="form-select">
              <option selected>Semua Status</option>
              <option>Pending</option>
              <option>Approved</option>
              <option>Rejected</option>
            </select>
          </div>

          <div class="col-12 d-flex flex-wrap gap-2 mt-2">
            <button class="btn btn-primary" type="button">Tampilkan Data</button>
            <button class="btn btn-outline-success" type="button">Export Excel</button>
            <button class="btn btn-outline-danger" type="button">Cetak PDF</button>
          </div>
        </div>
      </div>
    </div>

    @php
      $rows = [
        ['tgl'=>'2026-01-21','no'=>'V-OUT/2026/01/005','ket'=>'Grab ke Pajak','nominal'=>150000,'file'=>'/dummy/struk_grab.jpg','type'=>'image'],
        ['tgl'=>'2026-01-20','no'=>'V-OUT/2026/01/003','ket'=>'Beli Kertas A4','nominal'=>45000,'file'=>'/dummy/invoice.pdf','type'=>'pdf'],
      ];
      $total = array_sum(array_column($rows,'nominal'));
    @endphp

    <div class="card card-soft">
      <div class="card-body p-0">
        <div class="p-4 border-bottom">
          <div class="fw-semibold">Hasil Pencarian</div>
          <div class="text-muted small">{{ count($rows) }} transaksi</div>
        </div>

        <div class="table-responsive">
          <table class="table mb-0 align-middle">
            <thead class="table-light">
              <tr>
                <th>Tanggal</th>
                <th>No Voucher</th>
                <th>Keterangan</th>
                <th class="text-end">Nominal</th>
                <th class="text-end">Aksi</th>
              </tr>
            </thead>
            <tbody>
              @foreach($rows as $r)
                <tr>
                  <td>{{ $r['tgl'] }}</td>
                  <td class="text-mono">{{ $r['no'] }}</td>
                  <td>{{ $r['ket'] }}</td>
                  <td class="text-end">Rp {{ number_format($r['nominal'],0,',','.') }}</td>
                  <td class="text-end">
                    <button
                      class="btn btn-sm btn-outline-primary"
                      data-bs-toggle="modal"
                      data-bs-target="#detailModal"
                      data-no="{{ $r['no'] }}"
                      data-ket="{{ $r['ket'] }}"
                      data-tgl="{{ $r['tgl'] }}"
                      data-file="{{ $r['file'] }}"
                      data-type="{{ $r['type'] }}"
                    >
                      Lihat Bukti
                    </button>
                  </td>
                </tr>
              @endforeach
            </tbody>
            <tfoot class="table-light">
              <tr>
                <td colspan="3" class="fw-semibold">TOTAL PERIODE INI</td>
                <td class="text-end fw-semibold">Rp {{ number_format($total,0,',','.') }}</td>
                <td></td>
              </tr>
            </tfoot>
          </table>
        </div>

      </div>
    </div>
  </div>
</div>

<!-- Modal Detail -->
<div class="modal fade" id="detailModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <div>
          <div class="text-muted small">Detail Voucher</div>
          <div class="fw-semibold" id="mNo">-</div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <div class="row g-2">
            <div class="col-md-4"><div class="text-muted small">Tanggal</div><div id="mTgl">-</div></div>
            <div class="col-md-8"><div class="text-muted small">Keterangan</div><div id="mKet">-</div></div>
          </div>
        </div>

        <div class="card">
          <div class="card-body">
            <div class="fw-semibold mb-2">Bukti Transaksi</div>
            <div id="mPreview" class="text-muted">-</div>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-outline-secondary" data-bs-dismiss="modal">Tutup</button>
        <button class="btn btn-primary" type="button">Download</button>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
  const detailModal = document.getElementById('detailModal');
  const mNo = document.getElementById('mNo');
  const mTgl = document.getElementById('mTgl');
  const mKet = document.getElementById('mKet');
  const mPreview = document.getElementById('mPreview');

  detailModal.addEventListener('show.bs.modal', (event) => {
    const btn = event.relatedTarget;
    const no = btn.getAttribute('data-no');
    const tgl = btn.getAttribute('data-tgl');
    const ket = btn.getAttribute('data-ket');
    const file = btn.getAttribute('data-file');
    const type = btn.getAttribute('data-type');

    mNo.textContent = no;
    mTgl.textContent = tgl;
    mKet.textContent = ket;

    if (type === 'image') {
      mPreview.innerHTML = `<img src="${file}" alt="Bukti" style="max-width:100%; border-radius:12px;">`;
    } else {
      mPreview.innerHTML = `<div>File PDF: <span class="text-mono">${file}</span></div>
        <div class="small text-muted mt-1">Preview PDF bisa pakai iframe/embed setelah file storage siap.</div>`;
    }
  });
</script>
@endpush
