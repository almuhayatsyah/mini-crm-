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

<!-- Filter Tabs -->
<div style="margin-bottom: 1.5rem; display: flex; gap: 0.5rem; flex-wrap: wrap;">
    <a href="{{ route('services.index') }}" class="btn {{ !request('category') ? 'btn-primary' : 'btn-secondary' }}" style="border-radius: 20px;">
        <i class="fas fa-th-large"></i> Semua
    </a>
    <a href="{{ route('services.index', ['category' => 'web_development']) }}" class="btn {{ request('category') == 'web_development' ? 'btn-primary' : 'btn-secondary' }}" style="border-radius: 20px;">
        <i class="fas fa-laptop-code"></i> Web Development
    </a>
    <a href="{{ route('services.index', ['category' => 'photography']) }}" class="btn {{ request('category') == 'photography' ? 'btn-primary' : 'btn-secondary' }}" style="border-radius: 20px;">
        <i class="fas fa-camera"></i> Fotografi
    </a>
</div>

<div class="card">
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Nama Layanan</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Tipe</th>
                    <th>Deskripsi</th>
                    <th>Subscription Aktif</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($services as $service)
                    <tr>
                        <td style="font-weight: 500;">{{ $service->name }}</td>
                        <td>
                            <span class="badge badge-{{ $service->category == 'photography' ? 'success' : 'primary' }}">
                                <i class="fas fa-{{ $service->category == 'photography' ? 'camera' : 'laptop-code' }}"></i>
                                {{ $service->formatted_category }}
                            </span>
                        </td>
                        <td>{{ $service->formatted_price }}</td>
                        <td>
                            <span class="badge badge-{{ $service->type == 'recurring' ? 'primary' : 'info' }}">
                                {{ $service->type == 'recurring' ? 'Berlangganan' : 'Sekali Bayar' }}
                            </span>
                        </td>
                        <td style="max-width: 300px;">
                            @if($service->description)
                                <div style="font-size: 0.85rem; color: var(--text-secondary); white-space: pre-line; line-height: 1.6;">
                                    {{ Str::limit($service->description, 100) }}
                                </div>
                            @else
                                <span style="color: var(--text-tertiary); font-style: italic;">-</span>
                            @endif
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
                        <td colspan="7">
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
