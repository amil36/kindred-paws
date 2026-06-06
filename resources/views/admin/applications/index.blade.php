@extends('layouts.admin')

@section('title', 'Permohonan Adopsi - Kindred Paws Admin')

@section('content')
<div class="max-w-container-max mx-auto">
    <!-- Page Header -->
    <div class="flex flex-col md:flex-row md:items-end justify-between mb-stack-lg gap-4">
        <div>
            <h2 class="font-headline-lg text-headline-lg text-primary">Permohonan Adopsi</h2>
            <p class="text-body-lg text-on-surface-variant mt-1">Kelola permohonan masuk dan hubungkan anabul dengan keluarga baru mereka.</p>
        </div>
        <div class="flex gap-3">
            <button class="flex items-center gap-2 bg-primary text-on-primary px-6 py-3 rounded-full font-label-md squishy-hover shadow-md">
                <span class="material-symbols-outlined text-[20px]">download</span>
                Ekspor Data
            </button>
        </div>
    </div>

    <!-- Stats Overview - Bento Grid style -->
    @php
        $total = $counts['pending'] + $counts['reviewing'] + $counts['approved'] + $counts['rejected'];
    @endphp
    <div class="grid grid-cols-1 md:grid-cols-4 gap-gutter mb-stack-lg">
        <div class="bg-primary-container/20 p-stack-md rounded-3xl border border-primary-container/30">
            <div class="flex items-center justify-between mb-2">
                <span class="material-symbols-outlined text-primary bg-white rounded-full p-2">inbox</span>
                <span class="text-label-sm font-bold text-primary">Total</span>
            </div>
            <p class="text-label-md text-on-surface-variant">Total Permohonan</p>
            <p class="text-headline-md font-bold text-primary">{{ $total }}</p>
        </div>
        <div class="bg-secondary-container/20 p-stack-md rounded-3xl border border-secondary-container/30">
            <div class="flex items-center justify-between mb-2">
                <span class="material-symbols-outlined text-secondary bg-white rounded-full p-2">pending_actions</span>
            </div>
            <p class="text-label-md text-on-surface-variant">Menunggu Tinjauan</p>
            <p class="text-headline-md font-bold text-secondary">{{ $counts['pending'] }}</p>
        </div>
        <div class="bg-tertiary-container/20 p-stack-md rounded-3xl border border-tertiary-container/30">
            <div class="flex items-center justify-between mb-2">
                <span class="material-symbols-outlined text-tertiary bg-white rounded-full p-2">verified</span>
            </div>
            <p class="text-label-md text-on-surface-variant">Disetujui</p>
            <p class="text-headline-md font-bold text-tertiary">{{ $counts['approved'] }}</p>
        </div>
        <div class="bg-error-container/20 p-stack-md rounded-3xl border border-error-container/30">
            <div class="flex items-center justify-between mb-2">
                <span class="material-symbols-outlined text-error bg-white rounded-full p-2">cancel</span>
            </div>
            <p class="text-label-md text-on-surface-variant">Ditolak</p>
            <p class="text-headline-md font-bold text-error">{{ $counts['rejected'] }}</p>
        </div>
    </div>

    <!-- Filters -->
    <div class="flex flex-wrap items-center gap-3 mb-stack-md">
        <a href="{{ route('admin.applications.index', array_merge(request()->except('status'), ['status' => null])) }}" class="px-5 py-2 rounded-full border-2 {{ !request('status') ? 'border-secondary text-secondary bg-secondary-container/20' : 'border-outline-variant text-on-surface-variant hover:bg-surface-container-high' }} transition-colors font-label-md">Semua</a>
        <a href="{{ route('admin.applications.index', array_merge(request()->except('status'), ['status' => 'pending'])) }}" class="px-5 py-2 rounded-full border-2 {{ request('status') == 'pending' ? 'border-secondary text-secondary bg-secondary-container/20' : 'border-outline-variant text-on-surface-variant hover:bg-surface-container-high' }} transition-colors font-label-md">Pending</a>
        <a href="{{ route('admin.applications.index', array_merge(request()->except('status'), ['status' => 'reviewing'])) }}" class="px-5 py-2 rounded-full border-2 {{ request('status') == 'reviewing' ? 'border-secondary text-secondary bg-secondary-container/20' : 'border-outline-variant text-on-surface-variant hover:bg-surface-container-high' }} transition-colors font-label-md">Sedang Ditinjau</a>
        <a href="{{ route('admin.applications.index', array_merge(request()->except('status'), ['status' => 'approved'])) }}" class="px-5 py-2 rounded-full border-2 {{ request('status') == 'approved' ? 'border-secondary text-secondary bg-secondary-container/20' : 'border-outline-variant text-on-surface-variant hover:bg-surface-container-high' }} transition-colors font-label-md">Selesai</a>
        <div class="ml-auto flex items-center gap-2">
            <span class="text-label-sm text-on-surface-variant">Urutkan:</span>
            <select id="sort-select" class="bg-transparent border-none font-label-md text-primary focus:ring-0 cursor-pointer">
                <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Terbaru</option>
                <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Terlama</option>
            </select>
        </div>
    </div>

    <!-- Search Bar -->
    <div class="mb-4">
        <form method="GET" action="{{ route('admin.applications.index') }}" class="relative max-w-md">
            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant">search</span>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama pemohon atau hewan..." class="w-full bg-surface-container-low border-none rounded-full py-2 pl-10 pr-4 focus:ring-2 focus:ring-primary-container text-body-md">
            <input type="hidden" name="status" value="{{ request('status') }}">
            <input type="hidden" name="sort" value="{{ request('sort') }}">
        </form>
    </div>

    <!-- List of Applications -->
    <div class="space-y-4">
        @forelse($applications as $app)
            <div class="glass-card p-6 rounded-[24px] shadow-[0_10px_40px_rgba(142,78,20,0.05)] border border-white/50 squishy-hover flex flex-col lg:flex-row items-center gap-6 {{ $app->status === 'rejected' || $app->status === 'cancelled' ? 'opacity-75 grayscale-[0.3]' : '' }}">
                <div class="relative w-20 h-20 flex-shrink-0">
                    <img src="{{ $app->animal->cover_image_url }}" alt="{{ $app->animal->name }}" class="w-full h-full rounded-2xl object-cover">
                    <div class="absolute -bottom-1 -right-1 bg-primary-container text-on-primary-container text-[10px] font-bold px-2 py-0.5 rounded-full ring-2 ring-white">
                        {{ $app->animal->type === 'dog' ? 'Anjing' : ($app->animal->type === 'cat' ? 'Kucing' : 'Lainnya') }}
                    </div>
                </div>
                <div class="flex-1 w-full">
                    <div class="flex flex-col md:flex-row md:items-center justify-between mb-2 gap-2">
                        <h3 class="font-headline-md text-on-surface text-lg">{{ $app->applicant_name }}</h3>
                        <span class="text-label-sm {{ $app->status_color }} px-3 py-1 rounded-full font-bold">
                            {{ $app->status_label }}
                        </span>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-body-md text-on-surface-variant">
                        <div class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-[18px]">pets</span>
                            <span>Adopsi: <strong>{{ $app->animal->name }}</strong> ({{ $app->animal->breed }})</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-[18px]">calendar_today</span>
                            <span>{{ $app->created_at->translatedFormat('d M Y, H:i') }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-[18px]">location_on</span>
                            <span>{{ $app->applicant_city ?? '—' }}</span>
                        </div>
                    </div>
                    <div class="mt-4 flex flex-wrap items-center gap-4 border-t border-outline-variant/20 pt-4">
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $app->applicant_phone) }}" target="_blank" class="flex items-center gap-2 text-label-md text-secondary hover:underline">
                            <span class="material-symbols-outlined text-[18px]">call</span>
                            {{ $app->applicant_phone }}
                        </a>
                        <span class="text-on-surface-variant/40">|</span>
                        <span class="text-label-sm">{{ Str::limit($app->applicant_address, 50) }}</span>
                    </div>
                </div>
                <div class="flex lg:flex-col gap-2 w-full lg:w-auto">
                    <a href="{{ route('admin.applications.show', $app) }}" class="flex-1 bg-primary text-on-primary px-6 py-2.5 rounded-xl font-label-md shadow-sm hover:opacity-90 transition-opacity text-center">Tinjau</a>
                    @if(in_array($app->status, ['pending', 'reviewing']))
                        <form action="{{ route('admin.applications.reviewing', $app) }}" method="POST" class="inline-block flex-1">
                            @csrf
                            <button type="submit" class="w-full border-2 border-secondary text-secondary px-6 py-2.5 rounded-xl font-label-md hover:bg-secondary/10 transition-all">Proses</button>
                        </form>
                    @else
                        <button disabled class="flex-1 border-2 border-outline-variant text-on-surface-variant/50 px-6 py-2.5 rounded-xl font-label-md cursor-not-allowed">Ubah Status</button>
                    @endif
                </div>
            </div>
        @empty
            <div class="glass-card p-12 text-center rounded-[24px]">
                <span class="material-symbols-outlined text-5xl text-on-surface-variant/50">inbox</span>
                <p class="mt-4 text-body-lg text-on-surface-variant">Belum ada permohonan adopsi.</p>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-stack-lg flex flex-col sm:flex-row items-center justify-between gap-4">
        <p class="text-label-sm text-on-surface-variant">
            Menampilkan {{ $applications->firstItem() ?? 0 }} - {{ $applications->lastItem() ?? 0 }} dari {{ $applications->total() }} permohonan
        </p>
        <div class="flex gap-2">
            @if($applications->onFirstPage())
                <span class="w-10 h-10 flex items-center justify-center rounded-xl border border-outline-variant text-on-surface-variant/50 cursor-not-allowed">
                    <span class="material-symbols-outlined">chevron_left</span>
                </span>
            @else
                <a href="{{ $applications->previousPageUrl() }}" class="w-10 h-10 flex items-center justify-center rounded-xl border border-outline-variant hover:bg-surface-container-high transition-all">
                    <span class="material-symbols-outlined">chevron_left</span>
                </a>
            @endif

            @foreach(range(1, min(3, $applications->lastPage())) as $page)
                <a href="{{ $applications->url($page) }}" class="w-10 h-10 flex items-center justify-center rounded-xl {{ $page == $applications->currentPage() ? 'bg-primary text-on-primary font-bold' : 'hover:bg-surface-container-high' }} transition-all">
                    {{ $page }}
                </a>
            @endforeach

            @if($applications->lastPage() > 3)
                <span class="w-10 h-10 flex items-center justify-center">...</span>
                <a href="{{ $applications->url($applications->lastPage()) }}" class="w-10 h-10 flex items-center justify-center rounded-xl hover:bg-surface-container-high transition-all">
                    {{ $applications->lastPage() }}
                </a>
            @endif

            @if($applications->hasMorePages())
                <a href="{{ $applications->nextPageUrl() }}" class="w-10 h-10 flex items-center justify-center rounded-xl border border-outline-variant hover:bg-surface-container-high transition-all">
                    <span class="material-symbols-outlined">chevron_right</span>
                </a>
            @else
                <span class="w-10 h-10 flex items-center justify-center rounded-xl border border-outline-variant text-on-surface-variant/50 cursor-not-allowed">
                    <span class="material-symbols-outlined">chevron_right</span>
                </span>
            @endif
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .glass-card {
        background: rgba(255, 255, 255, 0.7);
        backdrop-filter: blur(12px);
    }
    .squishy-hover {
        transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
    }
    .squishy-hover:hover {
        transform: scale(1.01);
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

    // Search auto-submit on typing (debounced)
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

    // Focus ring effect for search
    const searchContainer = document.querySelector('input[name="search"]')?.parentElement;
    if (searchContainer) {
        searchInput.addEventListener('focus', () => {
            searchContainer.classList.add('ring-2', 'ring-primary-container');
        });
        searchInput.addEventListener('blur', () => {
            searchContainer.classList.remove('ring-2', 'ring-primary-container');
        });
    }
</script>
@endpush