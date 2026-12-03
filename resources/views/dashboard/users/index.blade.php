@extends('dashboard.layout')

@section('title', 'Kelola Pengguna | GoGreen')
@section('heading', 'Pengguna')

@section('content')
<div class="page-title">
    <h2>Kelola Pengguna</h2>
    <p>Atur akun admin dan pembeli, termasuk role akses masing-masing.</p>
</div>

<div class="filter-tabs">
    <a href="{{ route('dashboard.users.index', ['q' => request('q')]) }}"
       class="{{ ! request('role') ? 'active' : '' }}">Semua ({{ $counts['all'] }})</a>
    <a href="{{ route('dashboard.users.index', ['role' => 'admin', 'q' => request('q')]) }}"
       class="{{ request('role') === 'admin' ? 'active' : '' }}">Admin ({{ $counts['admin'] }})</a>
    <a href="{{ route('dashboard.users.index', ['role' => 'buyer', 'q' => request('q')]) }}"
       class="{{ request('role') === 'buyer' ? 'active' : '' }}">Pembeli ({{ $counts['buyer'] }})</a>
</div>

<div class="panel">
    <div class="toolbar">
        <form method="GET" class="search-form">
            @if (request('role'))
                <input type="hidden" name="role" value="{{ request('role') }}">
            @endif
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama atau email...">
            <button type="submit" class="btn btn-light">Cari</button>
        </form>

        <a href="{{ route('dashboard.users.create') }}" class="btn">+ Tambah Pengguna</a>
    </div>

    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Pengguna</th>
                    <th>Role</th>
                    <th>Pesanan</th>
                    <th>Terdaftar</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $user)
                    <tr>
                        <td>
                            <div class="product-cell">
                                <div class="mini-avatar">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
                                <div>
                                    <strong>
                                        {{ $user->name }}
                                        @if ($user->id === auth()->id()) <small>(Kamu)</small> @endif
                                    </strong>
                                    <small>{{ $user->email }}</small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge {{ $user->role }}">
                                {{ $user->role === 'admin' ? 'Admin' : 'Pembeli' }}
                            </span>
                        </td>
                        <td>{{ $user->orders_count }}</td>
                        <td>{{ $user->created_at->format('d M Y') }}</td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('dashboard.users.edit', $user) }}" class="btn btn-light btn-sm">Edit</a>

                                @if ($user->id !== auth()->id())
                                    <form method="POST" action="{{ route('dashboard.users.destroy', $user) }}"
                                          onsubmit="return confirm('Hapus pengguna {{ $user->name }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">
                            <div class="empty-state">
                                <span class="emoji">👥</span>
                                Tidak ada pengguna yang cocok.
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($users->hasPages())
        <div class="pagination-simple">
            <a href="{{ $users->previousPageUrl() }}" class="btn btn-light btn-sm {{ $users->onFirstPage() ? 'disabled' : '' }}">← Sebelumnya</a>
            <span>Halaman {{ $users->currentPage() }} dari {{ $users->lastPage() }}</span>
            <a href="{{ $users->nextPageUrl() }}" class="btn btn-light btn-sm {{ $users->hasMorePages() ? '' : 'disabled' }}">Berikutnya →</a>
        </div>
    @endif
</div>
@endsection