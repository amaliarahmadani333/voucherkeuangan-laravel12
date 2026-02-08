@extends('layouts.app')
@section('title', 'Approval')

@section('content')
<div class="row">
  <div class="col-12">
    <div class="card card-soft mb-4">
      <div class="card-body p-4">
        <h4 class="mb-1">Daftar Tugas: Persetujuan Voucher</h4>
        <div class="text-muted">Menampilkan voucher status Pending yang butuh review.</div>
      </div>
    </div>

    @php
      $pending = [
        ['tgl'=>'2026-01-22','no'=>'V-OUT/2026/01/006','user'=>'Andi R','nominal'=>75000],
        ['tgl'=>'2026-01-22','no'=>'V-OUT/2026/01/007','user'=>'Budi S','nominal'=>200000],
      ];
    @endphp

    <div class="card card-soft">
      <div class="table-responsive">
        <table class="table mb-0 align-middle">
          <thead class="table-light">
            <tr>
              <th>Tanggal</th>
              <th>No Voucher</th>
              <th>User</th>
              <th class="text-end">Nominal</th>
              <th class="text-end">Aksi</th>
            </tr>
          </thead>
          <tbody>
            @foreach($pending as $p)
              <tr>
                <td>{{ $p['tgl'] }}</td>
                <td class="text-mono">{{ $p['no'] }}</td>
                <td>{{ $p['user'] }}</td>
                <td class="text-end">Rp {{ number_format($p['nominal'],0,',','.') }}</td>
                <td class="text-end">
                  <button class="btn btn-sm btn-primary" type="button">Review / Edit</button>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>

  </div>
</div>
@endsection
