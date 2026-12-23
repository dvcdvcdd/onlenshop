@extends('layouts.admin')
@section('title', 'dashboard')

@section('content')
<h4 class="fw-bold mb-4">Dashboard</h4>
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card text-bg-primary">
            <div class="card-body">
                <div class="small">Produk</div>
                <div class="fs-3 fw-bold">{{ $totalProducts }}</div>

            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card text-bg-success">
            <div class="card-body">
                <div class="small">Pelanggan</div>
                <div class="fs-3 fw-bold">{{$totalCustomers}}</div>
            </div>
        </div>
    </div>

    <div class="col-6 col-md-3">
        <div class="card text-bg-dark">
            <div class="card-body">
                <div class="small">Total Pesanan</div>
                <div class="fs-3 fw-bold">{{ $totalOrders }}</div>

            </div>
        </div>
    </div>

    <div class="col-6 col-md-3">
        <div class="card text-bg-warning">
            <div class="card-body">
            <div class="small">Menunggu Pembayaran</div>
            <div class="fs-3 fw-bold">{{ $waitingOrders }}</div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header fw-semibold">5 Pesanan Terbaru</div>
        <div class="table-responsive">
            <table class="table mb-0 align-middle">
                <thead>
                    <tr>
                        <th>Kode Invoice</th>
                        <th>Pelanggan</th>
                        <th>Total</th>
                        <th>status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($latestOrders as $order )
                    <tr>
                        <td><a href="{{ route('admin.orders.show', $order) }}">{{ $order->invoice_code }}</a></td>
                        <td>{{ $order->user->name }}</td>
                        <td>Rp {{ number_format($order->total_price, 0, ',','.') }}</td>
                        <td><span class="badge text-bg-{{$order->statusBadge()}}">{{ $order->statusLabel() }}</span></td>
                    </tr>

                    @empty
                    <tr><td colspan="4" class="text-center text-muted py-4">Belum ada Pesanan.</td></tr>

                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
