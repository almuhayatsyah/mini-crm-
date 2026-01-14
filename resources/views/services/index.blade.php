@extends('layouts.app')

@section('title', 'Paket Layanan')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Paket Layanan</h1>
        <p class="page-subtitle">Kelola paket layanan yang ditawarkan.</p>
    </div>
    <a href="{{ route('services.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Tambah Layanan
    </a>
</div>

<div class="card">
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Nama Layanan</th>
                    <th>Harga</th>
                    <th>Tipe</th>
                    <th>Subscription Aktif</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($services as $service)
                    <tr>
                        <td style="font-weight: 500;">{{ $service->name }}</td>
                        <td>{{ $service->formatted_price }}</td>
                        <td>
                            <span class="badge badge-{{ $service->type == 'recurring' ? 'primary' : 'info' }}">
                                {{ $service->type == 'recurring' ? 'Berlangganan' : 'Sekali Bayar' }}
                            </span>
                        </td>
                        <td>{{ $service->subscriptions_count }}</td>
                        <td>
                            <div class="action-buttons">
                                <a href="{{ route('services.edit', $service) }}" class="btn btn-sm btn-primary btn-icon" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('services.destroy', $service) }}" method="POST" onsubmit="return confirm('Yakin hapus layanan ini?')" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger btn-icon" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">
                            <div class="empty-state">
                                <i class="fas fa-box"></i>
                                <h3>Belum ada layanan</h3>
                                <p>Tambahkan paket layanan yang Anda tawarkan.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
