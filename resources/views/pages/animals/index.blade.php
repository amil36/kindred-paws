@extends('layouts.app')

@section('title', 'Katalog Hewan - Kindred Paws')

@section('content')
<div class="max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop py-stack-lg min-h-screen">
    <div class="flex flex-col lg:flex-row gap-gutter">
        <!-- Sidebar Filter -->
        <aside class="w-full lg:w-72 space-y-stack-md sticky top-24 self-start">
            <div class="bg-surface-container-lowest p-stack-md rounded-xl pet-card-shadow">
                <div class="flex items-center gap-2 mb-stack-sm text-primary">
                    <span class="material-symbols-outlined">tune</span>
                    <h2 class="font-headline-md text-headline-md">Filters</h2>
                </div>

                <form action="{{ route('animals.index') }}" method="GET" id="filter-form">
                    <!-- Jenis Hewan -->
                    <div class="space-y-3 mb-stack-md">
                        <p class="font-label-md text-on-surface-variant">Jenis Hewan</p>
                        <div class="flex flex-wrap gap-2">
                            <button type="button" data-type="dog" class="type-filter px-4 py-2 rounded-full border-2 {{ request('type') == 'dog' ? 'border-secondary text-secondary bg-secondary-container/20' : 'border-outline-variant text-on-surface-variant' }} font-label-md">
                                Anjing
                            </button>
                            <button type="button" data-type="cat" class="type-filter px-4 py-2 rounded-full border-2 {{ request('type') == 'cat' ? 'border-secondary text-secondary bg-secondary-container/20' : 'border-outline-variant text-on-surface-variant' }} font-label-md">
                                Kucing
                            </button>
                            <button type="button" data-type="other" class="type-filter px-4 py-2 rounded-full border-2 {{ request('type') == 'other' ? 'border-secondary text-secondary bg-secondary-container/20' : 'border-outline-variant text-on-surface-variant' }} font-label-md">
                                Lainnya
                            </button>
                            <input type="hidden" name="type" id="type-input" value="{{ request('type') }}">
                        </div>
                    </div>

                    <!-- Umur (checkbox) -->
                    <div class="space-y-3 mb-stack-md">
                        <p class="font-label-md text-on-surface-variant">Umur</p>
                        <div class="grid grid-cols-2 gap-2">
                            @php $selectedAges = (array) request('age', []); @endphp
                            <label class="flex items-center gap-2 cursor-pointer group">
                                <input type="checkbox" name="age[]" value="puppy" class="rounded-lg border-outline text-primary focus:ring-primary h-5 w-5" @checked(in_array('puppy', $selectedAges))>
                                <span class="text-body-md group-hover:text-primary transition-colors">Anak</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer group">
                                <input type="checkbox" name="age[]" value="young" class="rounded-lg border-outline text-primary focus:ring-primary h-5 w-5" @checked(in_array('young', $selectedAges))>
                                <span class="text-body-md group-hover:text-primary transition-colors">Muda</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer group">
                                <input type="checkbox" name="age[]" value="adult" class="rounded-lg border-outline text-primary focus:ring-primary h-5 w-5" @checked(in_array('adult', $selectedAges))>
                                <span class="text-body-md group-hover:text-primary transition-colors">Dewasa</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer group">
                                <input type="checkbox" name="age[]" value="senior" class="rounded-lg border-outline text-primary focus:ring-primary h-5 w-5" @checked(in_array('senior', $selectedAges))>
                                <span class="text-body-md group-hover:text-primary transition-colors">Senior</span>
                            </label>
                        </div>
                    </div>

                    <!-- Sifat (dropdown dari traits) -->
                    <div class="space-y-3">
                        <p class="font-label-md text-on-surface-variant">Sifat</p>
                        <select name="trait_id" class="w-full rounded-lg border-2 border-outline-variant bg-surface-container-lowest py-2 focus:border-primary focus:ring-0 text-body-md">
                            <option value="">Semua Sifat</option>
                            @foreach($traits as $trait)
                                <option value="{{ $trait->id }}" @selected(request('trait_id') == $trait->id)>{{ $trait->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <input type="hidden" name="sort" id="sort-input" value="{{ request('sort', 'latest') }}">
                    <button type="submit" class="w-full mt-stack-md bg-secondary text-on-secondary py-3 rounded-full font-label-md hover:opacity-90 transition-opacity">
                        Terapkan Filter
                    </button>
                </form>
            </div>

            <!-- Banner Promo -->
            <div class="bg-tertiary-container/30 p-stack-md rounded-xl border border-tertiary-container text-on-tertiary-container relative overflow-hidden">
                <div class="relative z-10">
                    <h3 class="font-headline-md text-headline-md mb-2">Jadilah Volunteer</h3>
                    <p class="text-body-md opacity-80 mb-4">Bantu kami merawat hewan-hewan ini sementara mereka menunggu rumah baru.</p>
                    <a href="#" class="font-label-md underline">Pelajari lebih lanjut</a>
                </div>
                <span class="material-symbols-outlined absolute -bottom-4 -right-4 text-7xl opacity-10">volunteer_activism</span>
            </div>
        </aside>

        <!-- Catalog Content -->
        <div class="flex-1">
            <header class="mb-stack-md flex flex-col md:flex-row justify-between items-end gap-4">
                <div>
                    <h1 class="font-headline-xl text-headline-xl text-on-surface mb-2">Temukan Sahabat Baru</h1>
                    <p class="text-body-lg text-on-surface-variant">
                        Menampilkan {{ $animals->total() }} hasil
                        @if(request('type')) untuk jenis "{{ ucfirst(request('type')) }}" @endif
                        @if(request('age')) dengan umur tertentu @endif
                    </p>
                </div>
                <div class="flex items-center gap-4">
                    <span class="text-label-md text-on-surface-variant">Urutkan:</span>
                    <select id="sort-select" class="rounded-lg border-none bg-surface-container-high py-2 px-4 focus:ring-2 focus:ring-primary text-body-md">
                        <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Terbaru</option>
                        <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Terlama</option>
                        <option value="name_asc" {{ request('sort') == 'name_asc' ? 'selected' : '' }}>Nama A-Z</option>
                        <option value="name_desc" {{ request('sort') == 'name_desc' ? 'selected' : '' }}>Nama Z-A</option>
                        <option value="age_asc" {{ request('sort') == 'age_asc' ? 'selected' : '' }}>Umur Termuda</option>
                        <option value="age_desc" {{ request('sort') == 'age_desc' ? 'selected' : '' }}>Umur Tertua</option>
                    </select>
                </div>
            </header>

            <!-- Pet Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-gutter">
                @forelse($animals as $animal)
                    <div class="pet-card group bg-surface-container-lowest rounded-xl overflow-hidden pet-card-shadow transition-all duration-300 hover:-translate-y-1">
                        <div class="relative aspect-[4/3] overflow-hidden">
                            <img src="{{ $animal->cover_image_url }}" alt="{{ $animal->name }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                            @if($animal->badge !== 'none')
                                <span class="absolute top-4 right-4 {{ $animal->badge === 'urgent' ? 'bg-error text-on-error' : 'bg-primary text-on-primary' }} px-3 py-1 rounded-full text-label-sm font-bold shadow-lg">
                                    {{ $animal->badge === 'urgent' ? 'Urgent' : 'New Arrival' }}
                                </span>
                            @endif
                        </div>
                        <div class="p-6">
                            <div class="flex justify-between items-start mb-2">
                                <h3 class="font-headline-md text-headline-md text-on-surface">{{ $animal->name }}</h3>
                                <span class="material-symbols-outlined text-outline hover:text-secondary transition-colors cursor-pointer favorite-btn">favorite</span>
                            </div>
                            <div class="flex gap-2 mb-4">
                                <span class="bg-secondary-container/30 text-on-secondary-container px-2 py-0.5 rounded text-label-sm">{{ $animal->breed }}</span>
                                <span class="bg-surface-variant text-on-surface-variant px-2 py-0.5 rounded text-label-sm">{{ $animal->age_years ? $animal->age_years.' Tahun' : $animal->age_label }}</span>
                            </div>
                            <div class="flex flex-wrap gap-2 mb-6">
                                @foreach($animal->traits->take(2) as $trait)
                                    <div class="flex items-center gap-1 text-on-surface-variant bg-surface-container px-3 py-1 rounded-full">
                                        <span class="material-symbols-outlined text-[18px]">{{ $trait->icon ?? 'pets' }}</span>
                                        <span class="text-label-sm">{{ $trait->name }}</span>
                                    </div>
                                @endforeach
                                @if($animal->vaccinated)
                                    <div class="flex items-center gap-1 text-on-surface-variant bg-surface-container px-3 py-1 rounded-full">
                                        <span class="material-symbols-outlined text-[18px]">verified_user</span>
                                        <span class="text-label-sm">Vaksin Lengkap</span>
                                    </div>
                                @endif
                            </div>
                            <a href="{{ route('animals.show', $animal->slug) }}" class="block w-full py-3 rounded-full border-2 border-secondary text-secondary font-label-md text-center hover:bg-secondary hover:text-on-secondary transition-all active:scale-95">
                                Lihat Detail
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-12">
                        <span class="material-symbols-outlined text-6xl text-outline">pets</span>
                        <p class="text-body-lg text-on-surface-variant mt-4">Belum ada hewan yang tersedia.</p>
                        <a href="{{ route('animals.index') }}" class="inline-block mt-4 text-secondary underline">Hapus filter</a>
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            <div class="mt-stack-lg">
                {{ $animals->withQueryString()->links() }}
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .pet-card-shadow {
        box-shadow: 0 4px 30px rgba(244, 162, 97, 0.08);
    }
    .pet-card:hover {
        box-shadow: 0 10px 40px rgba(244, 162, 97, 0.15);
    }
</style>
@endpush

@push('scripts')
<script>
    // Filter type buttons
    document.querySelectorAll('.type-filter').forEach(btn => {
        btn.addEventListener('click', function() {
            const type = this.dataset.type;
            const typeInput = document.getElementById('type-input');
            if (typeInput.value === type) {
                typeInput.value = '';
                this.classList.remove('border-secondary', 'text-secondary', 'bg-secondary-container/20');
                this.classList.add('border-outline-variant', 'text-on-surface-variant');
            } else {
                typeInput.value = type;
                document.querySelectorAll('.type-filter').forEach(b => {
                    b.classList.remove('border-secondary', 'text-secondary', 'bg-secondary-container/20');
                    b.classList.add('border-outline-variant', 'text-on-surface-variant');
                });
                this.classList.remove('border-outline-variant', 'text-on-surface-variant');
                this.classList.add('border-secondary', 'text-secondary', 'bg-secondary-container/20');
            }
            document.getElementById('filter-form').submit();
        });
    });

    // Sort select
    document.getElementById('sort-select').addEventListener('change', function() {
        document.getElementById('sort-input').value = this.value;
        document.getElementById('filter-form').submit();
    });

    // Favorite heart toggle (local only, no backend)
    document.querySelectorAll('.favorite-btn').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const isFilled = this.style.fontVariationSettings?.includes("'FILL' 1");
            this.style.fontVariationSettings = isFilled ? "'FILL' 0" : "'FILL' 1";
            if (!isFilled) {
                this.classList.add('text-secondary');
                this.classList.remove('text-outline');
            } else {
                this.classList.remove('text-secondary');
                this.classList.add('text-outline');
            }
        });
    });

    // Auto-submit on checkbox change
    document.querySelectorAll('input[type="checkbox"]').forEach(cb => {
        cb.addEventListener('change', () => document.getElementById('filter-form').submit());
    });
    document.querySelector('select[name="trait_id"]')?.addEventListener('change', () => document.getElementById('filter-form').submit());
</script>
@endpush