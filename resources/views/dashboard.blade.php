@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-droplet-half" style="color: #07ddf5"></i> Dashboard</h2>
    <span class="text-muted">{{ date('d F Y') }}</span>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card text-white" style="background: linear-gradient(135deg, #07f5a6 0%, #56c2f8 100%);">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-subtitle mb-2">Total Pelanggan</h6>
                        <h2 class="card-title mb-0">{{ $totalCustomers }}</h2>
                    </div>
                    <i class="bi bi-people" style="font-size: 3rem; opacity: 0.3;"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-white bg-success" style="background: linear-gradient(135deg, #0990ae 0%, #2db304 100%);">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-subtitle mb-2">Total Layanan</h6>
                        <h2 class="card-title mb-0">{{ $totalServices }}</h2>
                    </div>
                    <i class="bi bi-list-check" style="font-size: 3rem; opacity: 0.3;"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-white bg-info" style="background: linear-gradient(135deg, #0cd55d 0%, #ec0c87 100%);">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-subtitle mb-2">Total Transaksi</h6>
                        <h2 class="card-title mb-0">{{ $totalTransactions }}</h2>
                    </div>
                    <i class="bi bi-cart" style="font-size: 3rem; opacity: 0.3;"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-white bg-warning" style="background: linear-gradient(135deg, #09afd8 0%, #def704 100%);">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-subtitle mb-2">Transaksi Pending</h6>
                        <h2 class="card-title mb-0">{{ $pendingTransactions }}</h2>
                    </div>
                    <i class="bi bi-clock-history" style="font-size: 3rem; opacity: 0.3;"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header bg-white">
        <h5 class="mb-0"><i class="bi bi-clock-history"></i> Transaksi Terbaru</h5>
    </div>
    <div class="card-body">
        @if($recentTransactions->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Pelanggan</th>
                            <th>Layanan</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentTransactions as $transaction)
                        <tr>
                            <td><strong>{{ $transaction->transaction_code }}</strong></td>
                            <td>{{ $transaction->customer->name }}</td>
                            <td>{{ $transaction->service->name }}</td>
                            <td>Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</td>
                            <td>
                                @if($transaction->status == 'pending')
                                    <span class="badge bg-warning">Pending</span>
                                @elseif($transaction->status == 'process')
                                    <span class="badge bg-info">Proses</span>
                                @elseif($transaction->status == 'done')
                                    <span class="badge bg-success">Selesai</span>
                                @else
                                    <span class="badge bg-secondary">Diambil</span>
                                @endif
                            </td>
                            <td>{{ $transaction->order_date->format('d/m/Y') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-muted text-center py-4">Belum ada transaksi</p>
        @endif
    </div>
</div>
@endsection