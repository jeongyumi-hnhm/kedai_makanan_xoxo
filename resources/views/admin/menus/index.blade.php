@extends('layouts.main')

@section('title', 'Kelola Menu')
@section('page-title', 'Daftar Menu Kedai XOXO')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <p class="text-muted mb-0">Kelola katalog makanan, minuman, dan status ketersediaan.</p>
    <a href="{{ route('admin.menus.create') }}" class="btn btn-brand px-3">
        <i class="bi bi-plus-circle me-1"></i> Tambah Menu Baru
    </a>
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Foto</th>
                        <th>Nama Menu</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Ketersediaan</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($menus as $menu)
                        <tr>
                            <td class="ps-4">
                                @if($menu->image)
                                    @php
                                        $menuImgUrl = \Illuminate\Support\Str::startsWith($menu->image, ['http://', 'https://'])
                                            ? $menu->image
                                            : (\Illuminate\Support\Str::startsWith($menu->image, 'images/') ? asset($menu->image) : asset('storage/' . $menu->image));
                                    @endphp
                                    <img src="{{ $menuImgUrl }}" alt="{{ $menu->name }}" class="rounded-3 object-fit-cover" width="54" height="54">
                                @else
                                    <div class="bg-light rounded-3 d-flex align-items-center justify-content-center text-muted" style="width: 54px; height: 54px;">
                                        <i class="bi bi-image"></i>
                                    </div>
                                @endif
                            </td>
                            <td>
                                <strong class="d-block">{{ $menu->name }}</strong>
                                <small class="text-muted text-truncate d-inline-block" style="max-width: 250px;">
                                    {{ $menu->description ?? 'Tidak ada deskripsi' }}
                                </small>
                            </td>
                            <td>
                                <span class="badge bg-secondary-subtle text-secondary px-2 py-1">
                                    {{ $menu->category->name }}
                                </span>
                            </td>
                            <td><strong>Rp {{ number_format($menu->price, 0, ',', '.') }}</strong></td>
                            <td>
                                <form action="{{ route('admin.menus.toggle', $menu->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm rounded-pill px-3 {{ $menu->is_available ? 'btn-success-subtle text-success border-success-subtle' : 'btn-danger-subtle text-danger border-danger-subtle' }}">
                                        ● {{ $menu->is_available ? 'Tersedia' : 'Habis' }}
                                    </button>
                                </form>
                            </td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-1">
                                    <a href="{{ route('admin.menus.edit', $menu->id) }}" class="btn btn-sm btn-outline-primary rounded-3">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <form action="{{ route('admin.menus.destroy', $menu->id) }}" method="POST" onsubmit="return confirm('Hapus menu {{ $menu->name }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-3">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="bi bi-cup-straw fs-2 d-block mb-2"></i>
                                Belum ada data menu. Silakan klik "Tambah Menu Baru".
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($menus->hasPages())
        <div class="card-footer bg-white border-0 py-3">
            {{ $menus->links() }}
        </div>
    @endif
</div>
@endsection