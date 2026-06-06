@extends('layouts.app')

@section('title', $animal->name . ' - ' . $animal->breed . ' | Kindred Paws')

@section('content')
<div class="max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop py-stack-lg min-h-screen">
    <!-- Hero Section: Photo Gallery & Primary Info -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter">
        <!-- Gallery Layout -->
        <div class="lg:col-span-7 space-y-stack-sm">
            <div class="relative group aspect-[4/3] rounded-xl overflow-hidden shadow-[0_30px_60px_-15px_rgba(244,162,97,0.12)]">
                <img id="main-image" src="{{ $animal->cover_image_url }}" alt="{{ $animal->name }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                @if($animal->badge !== 'none')
                    <div class="absolute top-4 right-4 {{ $animal->badge === 'urgent' ? 'bg-error' : 'bg-secondary' }} text-on-secondary px-4 py-1.5 rounded-full font-label-sm shadow-lg">
                        {{ $animal->badge === 'urgent' ? 'Urgent' : 'New Arrival' }}
                    </div>
                @endif
            </div>

            <!-- Thumbnail Strip -->
            @if($animal->images->count() > 1)
                <div class="flex gap-4 overflow-x-auto gallery-scrollbar pb-2">
                    @foreach($animal->images as $index => $image)
                        <div class="thumbnail-item flex-shrink-0 w-24 h-24 rounded-lg overflow-hidden border-2 {{ $index === 0 ? 'border-primary ring-2 ring-primary/20' : 'border-transparent' }} hover:border-outline-variant transition-all cursor-pointer">
                            <img src="{{ $image->url }}" alt="Thumb {{ $index+1 }}" class="w-full h-full object-cover" data-full="{{ $image->url }}">
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Profile Summary & CTA -->
        <div class="lg:col-span-5 flex flex-col justify-between">
            <div class="space-y-stack-sm">
                <nav class="flex items-center gap-2 text-on-surface-variant font-label-sm mb-2">
                    <a href="{{ route('animals.index') }}" class="hover:text-primary">Catalog</a>
                    <span class="material-symbols-outlined text-[16px]">chevron_right</span>
                    <span class="capitalize">{{ $animal->type_label }}</span>
                    <span class="material-symbols-outlined text-[16px]">chevron_right</span>
                    <span class="text-primary font-bold">{{ $animal->name }}</span>
                </nav>
                <h1 class="font-headline-xl text-headline-xl text-on-surface">{{ $animal->name }}, {{ $animal->breed }}</h1>

                <!-- Stats Grid -->
                <div class="grid grid-cols-2 gap-4 py-stack-md">
                    <div class="bg-surface-container border border-outline-variant/30 rounded-xl p-4 flex items-center gap-3">
                        <span class="material-symbols-outlined text-secondary">pets</span>
                        <div>
                            <p class="text-on-surface-variant text-label-sm">Ras</p>
                            <p class="font-bold text-on-surface">{{ $animal->breed }}</p>
                        </div>
                    </div>
                    <div class="bg-surface-container border border-outline-variant/30 rounded-xl p-4 flex items-center gap-3">
                        <span class="material-symbols-outlined text-secondary">calendar_today</span>
                        <div>
                            <p class="text-on-surface-variant text-label-sm">Umur</p>
                            <p class="font-bold text-on-surface">{{ $animal->age_years ? $animal->age_years.' Tahun' : $animal->age_label }}</p>
                        </div>
                    </div>
                    <div class="bg-surface-container border border-outline-variant/30 rounded-xl p-4 flex items-center gap-3">
                        <span class="material-symbols-outlined text-secondary">transgender</span>
                        <div>
                            <p class="text-on-surface-variant text-label-sm">Jenis Kelamin</p>
                            <p class="font-bold text-on-surface">{{ $animal->gender_label }}</p>
                        </div>
                    </div>
                    <div class="bg-surface-container border border-outline-variant/30 rounded-xl p-4 flex items-center gap-3">
                        <span class="material-symbols-outlined text-secondary">vaccines</span>
                        <div>
                            <p class="text-on-surface-variant text-label-sm">Vaksinasi</p>
                            <p class="font-bold text-on-surface">{{ $animal->vaccinated ? 'Lengkap' : 'Belum' }}</p>
                        </div>
                    </div>
                </div>

                @if($animal->story)
                    <div class="bg-surface-container-low p-6 rounded-2xl border-l-4 border-primary">
                        <p class="font-body-lg text-body-lg text-on-surface-variant italic leading-relaxed">
                            "{{ $animal->story }}"
                        </p>
                    </div>
                @endif
            </div>

            <div class="mt-stack-lg space-y-4">
                @if($animal->isAvailable())
                    <a href="{{ route('adoption.create', $animal->slug) }}" class="block w-full bg-primary-container text-on-primary-container py-4 rounded-full font-headline-md font-bold shadow-[0_10px_20px_rgba(244,162,97,0.3)] hover:scale-[1.02] active:scale-[0.98] transition-all flex items-center justify-center gap-3">
                        <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">favorite</span>
                        Ajukan Adopsi Sekarang
                    </a>
                @else
                    <button disabled class="w-full bg-outline text-white py-4 rounded-full font-headline-md font-bold opacity-50 cursor-not-allowed">
                        {{ $animal->status === 'pending' ? 'Sedang dalam proses adopsi' : 'Sudah diadopsi' }}
                    </button>
                @endif
                <button class="w-full border-2 border-secondary text-secondary py-4 rounded-full font-headline-md font-bold hover:bg-secondary/5 transition-all">
                    Tanyakan tentang {{ $animal->name }}
                </button>
            </div>
        </div>
    </div>

    <!-- Detailed Description Section -->
    <div class="mt-stack-lg grid grid-cols-1 md:grid-cols-12 gap-gutter items-start">
        <div class="md:col-span-8 space-y-stack-md">
            <section>
                <h2 class="font-headline-lg text-headline-lg text-on-surface mb-4">Tentang {{ $animal->name }}</h2>
                <div class="space-y-4 text-on-surface-variant font-body-md leading-relaxed">
                    <p>{{ $animal->description ?? 'Belum ada deskripsi lengkap untuk hewan ini. Silakan hubungi kami untuk informasi lebih lanjut.' }}</p>
                    @if($animal->personality)
                        <p>{{ $animal->personality }}</p>
                    @endif
                </div>
            </section>

            @if($animal->traits->count())
                <section>
                    <h2 class="font-headline-lg text-headline-lg text-on-surface mb-4">Kepribadian</h2>
                    <div class="flex flex-wrap gap-3">
                        @foreach($animal->traits as $trait)
                            <span class="px-4 py-2 bg-secondary-container text-on-secondary-container rounded-full text-label-md font-bold">
                                {{ $trait->name }}
                            </span>
                        @endforeach
                    </div>
                </section>
            @endif
        </div>

        <!-- Health & Care Sidebar -->
        <div class="md:col-span-4 bg-white p-gutter rounded-3xl shadow-[0_15px_40px_rgba(0,0,0,0.03)] border border-surface-container">
            <h3 class="font-headline-md text-headline-md text-on-surface mb-6">Kebutuhan Perawatan</h3>
            <ul class="space-y-4">
                @if($animal->sterilized)
                    <li class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-primary mt-1">medical_services</span>
                        <p class="text-body-md"><span class="font-bold">Sterilisasi:</span> Hewan ini sudah disterilkan.</p>
                    </li>
                @endif
                @if($animal->microchipped)
                    <li class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-primary mt-1">qr_code_scanner</span>
                        <p class="text-body-md"><span class="font-bold">Microchip:</span> Terpasang microchip untuk identifikasi.</p>
                    </li>
                @endif
                @if($animal->child_friendly)
                    <li class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-primary mt-1">child_care</span>
                        <p class="text-body-md"><span class="font-bold">Ramah Anak:</span> Cocok untuk keluarga dengan anak-anak.</p>
                    </li>
                @endif
                @if($animal->pet_friendly)
                    <li class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-primary mt-1">pets</span>
                        <p class="text-body-md"><span class="font-bold">Ramah Hewan Lain:</span> Dapat hidup berdampingan dengan hewan lain.</p>
                    </li>
                @endif
                @if(!$animal->sterilized && !$animal->microchipped && !$animal->child_friendly && !$animal->pet_friendly)
                    <li class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-primary mt-1">info</span>
                        <p class="text-body-md">Informasi perawatan akan diupdate segera.</p>
                    </li>
                @endif
            </ul>
            <div class="mt-8 p-4 bg-tertiary-fixed rounded-xl flex items-center gap-3">
                <span class="material-symbols-outlined text-on-tertiary-fixed">info</span>
                <p class="text-label-sm text-on-tertiary-fixed leading-tight">
                    {{ $animal->name }} sudah melalui cek kesehatan menyeluruh dan bebas dari parasit.
                </p>
            </div>
        </div>
    </div>

    <!-- Similar Pets Section -->
    @if($related->count())
        <section class="mt-stack-lg">
            <div class="flex justify-between items-end mb-stack-md">
                <div>
                    <h2 class="font-headline-lg text-headline-lg text-on-surface">Hewan Serupa</h2>
                    <p class="text-on-surface-variant font-body-md">Mungkin Anda juga akan jatuh cinta pada mereka</p>
                </div>
                <a href="{{ route('animals.index', ['type' => $animal->type]) }}" class="text-primary font-bold hover:underline flex items-center gap-1">
                    Lihat Semua <span class="material-symbols-outlined">arrow_forward</span>
                </a>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter">
                @foreach($related as $relatedAnimal)
                    <div class="group bg-surface-container-lowest rounded-2xl overflow-hidden shadow-[0_8px_30px_rgba(244,162,97,0.05)] hover:shadow-[0_20px_40px_rgba(244,162,97,0.12)] transition-all hover:scale-[1.02]">
                        <div class="relative h-64 overflow-hidden">
                            <img src="{{ $relatedAnimal->cover_image_url }}" alt="{{ $relatedAnimal->name }}" class="w-full h-full object-cover">
                            <div class="absolute top-3 left-3 bg-white/90 backdrop-blur-md px-3 py-1 rounded-full text-label-sm font-bold text-on-surface">
                                {{ $relatedAnimal->age_years ? $relatedAnimal->age_years.' Thn' : $relatedAnimal->age_label }}
                            </div>
                        </div>
                        <div class="p-5">
                            <h4 class="font-headline-md text-headline-md mb-1">{{ $relatedAnimal->name }}</h4>
                            <p class="text-on-surface-variant text-label-md mb-4">{{ $relatedAnimal->breed }} • {{ $relatedAnimal->gender_label }}</p>
                            <div class="flex items-center gap-2 text-secondary text-label-sm font-bold">
                                <span class="material-symbols-outlined text-[18px]">location_on</span>
                                {{ $relatedAnimal->location ?? 'Indonesia' }}
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif
</div>
@endsection

@push('styles')
<style>
    .material-symbols-outlined {
        font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
    }
    .gallery-scrollbar::-webkit-scrollbar {
        height: 6px;
    }
    .gallery-scrollbar::-webkit-scrollbar-thumb {
        background: #d8c2b5;
        border-radius: 10px;
    }
</style>
@endpush

@push('scripts')
<script>
    // Gallery thumbnail interaction
    const thumbnails = document.querySelectorAll('.thumbnail-item');
    const mainImage = document.getElementById('main-image');

    if (thumbnails.length && mainImage) {
        thumbnails.forEach(thumb => {
            thumb.addEventListener('click', function() {
                // Remove active classes from all thumbnails
                thumbnails.forEach(t => {
                    t.classList.remove('border-primary', 'ring-2', 'ring-primary/20');
                    t.classList.add('border-transparent');
                });
                // Add active class to clicked
                this.classList.remove('border-transparent');
                this.classList.add('border-primary', 'ring-2', 'ring-primary/20');

                // Get full image URL from data-full or img src
                const imgElement = this.querySelector('img');
                const newSrc = imgElement.dataset.full || imgElement.src;
                
                // Cross-fade effect
                mainImage.style.opacity = '0';
                setTimeout(() => {
                    mainImage.src = newSrc;
                    mainImage.style.opacity = '1';
                }, 150);
            });
        });
    }
</script>
@endpush