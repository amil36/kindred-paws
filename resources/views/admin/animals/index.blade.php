@extends('layouts.admin')

@section('title', 'Katalog Hewan - Kindred Paws Admin')

@section('content')
<div class="max-w-container-max mx-auto">
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-gutter mb-stack-lg">
        <div class="space-y-2">
            <h2 class="font-headline-lg text-headline-lg text-primary">Katalog Hewan</h2>
            <p class="text-body-lg text-on-surface-variant max-w-2xl">Kelola daftar hewan peliharaan yang siap diadopsi. Pastikan informasi umur, ras, dan status selalu mutakhir.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.animals.index') . '?' . http_build_query(array_merge(request()->query(), ['filter' => 1])) }}" class="flex items-center gap-2 px-6 py-3 border-2 border-secondary text-secondary font-label-md rounded-full hover:bg-secondary/5 transition-all">
                <span class="material-symbols-outlined">filter_list</span>
                Filter Lanjutan
            </a>
            <a href="{{ route('admin.animals.create') }}" class="flex items-center gap-2 px-8 py-3 bg-primary text-on-primary font-label-md rounded-full shadow-lg shadow-primary/20 hover:scale-105 active:scale-95 transition-all">
                <span class="material-symbols-outlined">add</span>
                Tambah Hewan Baru
            </a>
        </div>
    </div>

    <!-- Stats Overview (calculated on the fly) -->
    @php
        $totalAnimals = \App\Models\Animal::withTrashed()->count();
        $availableCount = \App\Models\Animal::available()->count();
        $pendingCount = \App\Models\Animal::where('status', 'pending')->count();
        $adoptedThisMonth = \App\Models\Animal::where('status', 'adopted')
            ->whereMonth('updated_at', now()->month)->count();
    @endphp

    <div class="grid grid-cols-1 md:grid-cols-4 gap-gutter mb-stack-lg">
        <div class="bg-surface-container-low p-6 rounded-3xl border border-outline-variant/20 hover:shadow-xl transition-shadow group">
            <div class="flex items-center justify-between mb-4">
                <div class="p-3 bg-primary-container/20 rounded-2xl text-primary group-hover:scale-110 transition-transform">
                    <span class="material-symbols-outlined">pets</span>
                </div>
                <span class="text-label-sm font-bold text-secondary bg-secondary-container/30 px-2 py-1 rounded-lg">Total</span>
            </div>
            <p class="text-label-md text-on-surface-variant">Total Hewan</p>
            <h3 class="text-headline-md font-bold text-on-surface">{{ $totalAnimals }}</h3>
        </div>
        <div class="bg-surface-container-low p-6 rounded-3xl border border-outline-variant/20 hover:shadow-xl transition-shadow group">
            <div class="flex items-center justify-between mb-4">
                <div class="p-3 bg-secondary-container/20 rounded-2xl text-secondary group-hover:scale-110 transition-transform">
                    <span class="material-symbols-outlined">check_circle</span>
                </div>
                <span class="text-label-sm font-bold text-secondary bg-secondary-container/30 px-2 py-1 rounded-lg">Aktif</span>
            </div>
            <p class="text-label-md text-on-surface-variant">Tersedia</p>
            <h3 class="text-headline-md font-bold text-on-surface">{{ $availableCount }}</h3>
        </div>
        <div class="bg-surface-container-low p-6 rounded-3xl border border-outline-variant/20 hover:shadow-xl transition-shadow group">
            <div class="flex items-center justify-between mb-4">
                <div class="p-3 bg-tertiary-container/20 rounded-2xl text-tertiary group-hover:scale-110 transition-transform">
                    <span class="material-symbols-outlined">pending</span>
                </div>
                <span class="text-label-sm font-bold text-tertiary bg-tertiary-container/30 px-2 py-1 rounded-lg">{{ $pendingCount }} Pending</span>
            </div>
            <p class="text-label-md text-on-surface-variant">Proses Adopsi</p>
            <h3 class="text-headline-md font-bold text-on-surface">{{ $pendingCount }}</h3>
        </div>
        <div class="bg-surface-container-low p-6 rounded-3xl border border-outline-variant/20 hover:shadow-xl transition-shadow group">
            <div class="flex items-center justify-between mb-4">
                <div class="p-3 bg-error-container/20 rounded-2xl text-error group-hover:scale-110 transition-transform">
                    <span class="material-symbols-outlined">favorite</span>
                </div>
                <span class="text-label-sm font-bold text-error bg-error-container/30 px-2 py-1 rounded-lg">Bulan Ini</span>
            </div>
            <p class="text-label-md text-on-surface-variant">Berhasil Teradopsi</p>
            <h3 class="text-headline-md font-bold text-on-surface">{{ $adoptedThisMonth }}</h3>
        </div>
    </div>

    <!-- Filter bar (type and search) -->
    <div class="bg-white rounded-[32px] shadow-[0_8px_40px_rgba(142,78,20,0.06)] border border-outline-variant/20 overflow-hidden mb-gutter">
        <div class="p-6 border-b border-outline-variant/20 flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <div class="flex bg-surface-container rounded-xl p-1">
                    <a href="{{ route('admin.animals.index', array_merge(request()->except('type'), ['type' => null])) }}" class="px-4 py-1.5 {{ !request('type') ? 'bg-white text-primary font-label-md rounded-lg shadow-sm' : 'text-on-surface-variant font-label-md hover:text-primary' }} transition-colors">Semua</a>
                    <a href="{{ route('admin.animals.index', array_merge(request()->except('type'), ['type' => 'dog'])) }}" class="px-4 py-1.5 {{ request('type') == 'dog' ? 'bg-white text-primary font-label-md rounded-lg shadow-sm' : 'text-on-surface-variant font-label-md hover:text-primary' }} transition-colors">Anjing</a>
                    <a href="{{ route('admin.animals.index', array_merge(request()->except('type'), ['type' => 'cat'])) }}" class="px-4 py-1.5 {{ request('type') == 'cat' ? 'bg-white text-primary font-label-md rounded-lg shadow-sm' : 'text-on-surface-variant font-label-md hover:text-primary' }} transition-colors">Kucing</a>
                    <a href="{{ route('admin.animals.index', array_merge(request()->except('type'), ['type' => 'other'])) }}" class="px-4 py-1.5 {{ request('type') == 'other' ? 'bg-white text-primary font-label-md rounded-lg shadow-sm' : 'text-on-surface-variant font-label-md hover:text-primary' }} transition-colors">Lainnya</a>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <form method="GET" action="{{ route('admin.animals.index') }}" class="relative">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau ras..." class="bg-surface-container-low border-none rounded-xl text-label-md px-4 py-2 pl-10 focus:ring-2 focus:ring-primary/20 w-64">
                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant text-lg">search</span>
                </form>
                <select id="sort-select" class="bg-surface-container-low border-none rounded-xl text-label-md text-on-surface px-4 py-2 focus:ring-2 focus:ring-primary/20">
                    <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Terbaru</option>
                    <option value="name_asc" {{ request('sort') == 'name_asc' ? 'selected' : '' }}>Nama (A-Z)</option>
                    <option value="name_desc" {{ request('sort') == 'name_desc' ? 'selected' : '' }}>Nama (Z-A)</option>
                    <option value="age_asc" {{ request('sort') == 'age_asc' ? 'selected' : '' }}>Umur termuda</option>
                    <option value="age_desc" {{ request('sort') == 'age_desc' ? 'selected' : '' }}>Umur tertua</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Main Inventory Table Card -->
    <div class="bg-white rounded-[32px] shadow-[0_8px_40px_rgba(142,78,20,0.06)] border border-outline-variant/20 overflow-hidden">
        <div class="overflow-x-auto table-scroll">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-surface-container-lowest">
                        <th class="px-6 py-4 text-label-md text-on-surface-variant uppercase tracking-wider">Hewan</th>
                        <th class="px-6 py-4 text-label-md text-on-surface-variant uppercase tracking-wider">Ras</th>
                        <th class="px-6 py-4 text-label-md text-on-surface-variant uppercase tracking-wider">Umur</th>
                        <th class="px-6 py-4 text-label-md text-on-surface-variant uppercase tracking-wider">Status</th>
                        <th class="px-6 py-4 text-label-md text-on-surface-variant uppercase tracking-wider text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant/10">
                    @forelse($animals as $animal)
                        <tr class="hover:bg-surface-container-low/50 transition-colors group">
                            <td class="px-6 py-5">
                                <div class="flex items-center gap-4">
                                    <img src="{{ $animal->cover_image_url }}" alt="{{ $animal->name }}" class="w-14 h-14 rounded-2xl object-cover shadow-sm group-hover:scale-105 transition-transform">
                                    <div>
                                        <p class="font-headline-md text-on-surface text-[18px]">{{ $animal->name }}</p>
                                        <p class="text-label-sm text-on-surface-variant">ID: KP-{{ str_pad($animal->id, 6, '0', STR_PAD_LEFT) }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-5 text-body-md text-on-surface">{{ $animal->breed }}</td>
                            <td class="px-6 py-5 text-body-md text-on-surface">{{ $animal->age_years ? $animal->age_years.' Thn' : $animal->age_label }}</td>
                            <td class="px-6 py-5">
                                @php
                                    $statusClass = match($animal->status) {
                                        'available' => 'bg-secondary-container/40 text-secondary border-secondary/20',
                                        'pending' => 'bg-tertiary-container/40 text-tertiary border-tertiary/20',
                                        'adopted' => 'bg-surface-container-highest text-on-surface-variant border-outline-variant/30',
                                        default => 'bg-surface-container-highest text-on-surface-variant',
                                    };
                                    $statusText = match($animal->status) {
                                        'available' => 'Tersedia',
                                        'pending' => 'Proses',
                                        'adopted' => 'Teradopsi',
                                        default => ucfirst($animal->status),
                                    };
                                @endphp
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-label-sm font-bold border {{ $statusClass }}">
                                    {{ $statusText }}
                                </span>
                            </td>
                            <td class="px-6 py-5 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.animals.edit', $animal) }}" class="p-2 text-on-surface-variant hover:text-primary hover:bg-primary-container/10 rounded-xl transition-all" title="Edit">
                                        <span class="material-symbols-outlined">edit_square</span>
                                    </a>
                                    @if($animal->trashed())
                                        <form action="{{ route('admin.animals.restore', $animal->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Pulihkan hewan ini?')">
                                            @csrf
                                            <button type="submit" class="p-2 text-secondary hover:text-secondary hover:bg-secondary-container/10 rounded-xl transition-all" title="Pulihkan">
                                                <span class="material-symbols-outlined">restore_from_trash</span>
                                            </button>
                                        </form>
                                    @else
                                        <form action="{{ route('admin.animals.destroy', $animal) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus hewan ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-2 text-on-surface-variant hover:text-error hover:bg-error-container/10 rounded-xl transition-all" title="Hapus">
                                                <span class="material-symbols-outlined">delete</span>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-on-surface-variant">
                                Belum ada data hewan. <a href="{{ route('admin.animals.create') }}" class="text-primary underline">Tambah hewan baru</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="p-6 border-t border-outline-variant/20 flex flex-col sm:flex-row items-center justify-between gap-4">
            <p class="text-label-md text-on-surface-variant">
                Menampilkan {{ $animals->firstItem() ?? 0 }} - {{ $animals->lastItem() ?? 0 }} dari {{ $animals->total() }} hewan
            </p>
            <div class="flex items-center gap-2">
                @if($animals->onFirstPage())
                    <span class="w-10 h-10 flex items-center justify-center rounded-xl border border-outline-variant/30 text-on-surface-variant opacity-50 cursor-not-allowed">
                        <span class="material-symbols-outlined">chevron_left</span>
                    </span>
                @else
                    <a href="{{ $animals->previousPageUrl() }}" class="w-10 h-10 flex items-center justify-center rounded-xl border border-outline-variant/30 text-on-surface-variant hover:bg-surface-container transition-all">
                        <span class="material-symbols-outlined">chevron_left</span>
                    </a>
                @endif

                @foreach(range(1, min(3, $animals->lastPage())) as $page)
                    <a href="{{ $animals->url($page) }}" class="w-10 h-10 flex items-center justify-center rounded-xl {{ $page == $animals->currentPage() ? 'bg-primary text-on-primary font-bold shadow-md' : 'text-on-surface-variant hover:bg-surface-container' }} transition-all">
                        {{ $page }}
                    </a>
                @endforeach

                @if($animals->lastPage() > 3)
                    <span class="text-on-surface-variant mx-1">...</span>
                    <a href="{{ $animals->url($animals->lastPage()) }}" class="w-10 h-10 flex items-center justify-center rounded-xl text-on-surface-variant hover:bg-surface-container transition-all">
                        {{ $animals->lastPage() }}
                    </a>
                @endif

                @if($animals->hasMorePages())
                    <a href="{{ $animals->nextPageUrl() }}" class="w-10 h-10 flex items-center justify-center rounded-xl border border-outline-variant/30 text-on-surface-variant hover:bg-surface-container transition-all">
                        <span class="material-symbols-outlined">chevron_right</span>
                    </a>
                @else
                    <span class="w-10 h-10 flex items-center justify-center rounded-xl border border-outline-variant/30 text-on-surface-variant opacity-50 cursor-not-allowed">
                        <span class="material-symbols-outlined">chevron_right</span>
                    </span>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .table-scroll::-webkit-scrollbar {
        height: 8px;
    }
    .table-scroll::-webkit-scrollbar-track {
        background: #efeeea;
    }
    .table-scroll::-webkit-scrollbar-thumb {
        background: #d8c2b5;
        border-radius: 4px;
    }
</style>
@endpush

@push('scripts')
<script>
    // Sorting dropdown
    const sortSelect = document.getElementById('sort-select');
    if (sortSelect) {
        sortSelect.addEventListener('change', function() {
            const url = new URL(window.location.href);
            url.searchParams.set('sort', this.value);
            window.location.href = url.toString();
        });
    }

    // Search form auto-submit on typing (debounced)
    let searchTimeout;
    const searchInput = document.querySelector('input[name="search"]');
    if (searchInput) {
        const searchForm = searchInput.closest('form');
        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                searchForm.submit();
            }, 500);
        });
    }
</script>
@endpush