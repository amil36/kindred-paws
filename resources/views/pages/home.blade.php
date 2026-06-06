@extends('layouts.app')

@section('title', 'Kindred Paws - Temukan Sahabat Sejati Anda')

@section('content')
    <section class="w-full max-w-[1280px] mx-auto px-4 md:px-10 py-12 flex items-center overflow-hidden">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-center w-full">
            <div class="z-10 order-2 md:order-1">
                <h1 class="text-3xl md:text-5xl font-bold font-headline-xl text-primary mb-4 leading-tight">
                    Temukan Sahabat Sejati Anda
                </h1>
                <p class="font-body-lg text-base md:text-lg text-on-surface-variant mb-6 max-w-lg">
                    Berikan rumah bagi mereka yang menanti kasih sayang. Kindred Paws menghubungkan Anda dengan ribuan hewan peliharaan yang siap menjadi bagian dari keluarga Anda.
                </p>
                <div class="flex flex-wrap gap-4">
                    <a href="{{ route('animals.index') }}" class="bg-primary-container text-on-primary-container px-6 py-3 md:px-8 md:py-4 rounded-full font-label-md shadow-xl hover:shadow-2xl transition-all squishy-hover text-center">
                        Lihat Katalog
                    </a>
                    <a href="{{ route('about') }}" class="border-2 border-secondary text-secondary px-6 py-3 md:px-8 md:py-4 rounded-full font-label-md hover:bg-secondary-container transition-all squishy-hover text-center">
                        Pelajari Adopsi
                    </a>
                </div>
            </div>
            <div class="relative order-1 md:order-2 w-full max-w-md mx-auto md:max-w-none">
                <div class="rounded-[2rem] overflow-hidden shadow-[0_30px_60px_-12px_rgba(244,162,97,0.2)] aspect-square sm:aspect-[4/5]">
                    <img alt="Happy dog and person" class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCGdO0SNSi5rVrlR_kvlg17zIPKNCltjKSSGAsGD-PTM47CyNR7xcAenpaxbhp_kvmtjdJ9_Y4tQwFFnEpAm_RbPtSGVpLcY0gEhjmr4nsLba1i5WFU7QHLd7HMi-oJL8FBggSA4UYjSt-SOmNOj2X9DAF8UyDc8mM8D4SjIBwyRP2AYEkvEcOf4fwXuCNXT_282SofOKAMpULENY9rluuZpgGyYnSgzirGkQClf16-KhL1OEwHTneHMuhmOvaOFTvfPA1hAQ8p5FI">
                </div>
                <div class="absolute -bottom-6 -left-6 bg-tertiary-fixed p-4 md:p-6 rounded-2xl hidden lg:block shadow-lg max-w-[200px]">
                    <p class="font-label-sm text-on-tertiary-fixed mb-1 text-xs">Populasi Terkini</p>
                    <p class="text-2xl md:text-3xl text-on-tertiary-fixed font-bold">{{ number_format($stats['available'] ?? 0) }}+</p>
                    <p class="font-label-sm text-on-tertiary-fixed opacity-70 text-xs">Hewan Menanti Rumah</p>
                </div>
            </div>
        </div>
    </section>

    <section class="bg-surface-container-low py-12 w-full">
        <div class="max-w-[1280px] mx-auto px-4 md:px-10">
            <div class="text-center mb-8">
                <h2 class="text-2xl md:text-3xl font-bold font-headline-lg text-on-surface mb-2">Mengapa Adopsi?</h2>
                <div class="h-1 w-20 bg-primary mx-auto rounded-full"></div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                <div class="bg-white p-6 md:p-8 rounded-[2rem] shadow-[0_4px_30px_rgba(244,162,97,0.08)] flex flex-col items-center text-center squishy-hover">
                    <div class="w-14 h-14 bg-secondary-container rounded-2xl flex items-center justify-center mb-4">
                        <span class="material-symbols-outlined text-secondary text-2xl md:text-3xl">favorite</span>
                    </div>
                    <h3 class="text-xl font-bold mb-2">Selamatkan Nyawa</h3>
                    <p class="font-body-md text-sm text-on-surface-variant">Setiap adopsi memberikan kesempatan kedua bagi hewan yang kehilangan harapan.</p>
                </div>
                <div class="bg-white p-6 md:p-8 rounded-[2rem] shadow-[0_4px_30px_rgba(244,162,97,0.08)] flex flex-col items-center text-center squishy-hover">
                    <div class="w-14 h-14 bg-primary-fixed rounded-2xl flex items-center justify-center mb-4">
                        <span class="material-symbols-outlined text-primary text-2xl md:text-3xl">health_and_safety</span>
                    </div>
                    <h3 class="text-xl font-bold mb-2">Kesehatan Terjamin</h3>
                    <p class="font-body-md text-sm text-on-surface-variant">Semua hewan telah melalui pemeriksaan medis rutin dan vaksinasi lengkap.</p>
                </div>
                <div class="bg-white p-6 md:p-8 rounded-[2rem] shadow-[0_4px_30px_rgba(244,162,97,0.08)] flex flex-col items-center text-center sm:col-span-2 md:col-span-1 squishy-hover">
                    <div class="w-14 h-14 bg-tertiary-fixed rounded-2xl flex items-center justify-center mb-4">
                        <span class="material-symbols-outlined text-tertiary text-2xl md:text-3xl">home</span>
                    </div>
                    <h3 class="text-xl font-bold mb-2">Dukungan Transisi</h3>
                    <p class="font-body-md text-sm text-on-surface-variant">Kami mendampingi proses adaptasi hewan di rumah baru Anda selamanya.</p>
                </div>
            </div>
        </div>
    </section>

    @php
        $largeAnimal = $featuredAnimals->shift(); 
        $smallAnimals = $featuredAnimals; 
    @endphp

    <section class="py-12 max-w-[1280px] mx-auto px-4 md:px-10 w-full">
        <div class="flex justify-between items-end mb-8">
            <div>
                <h2 class="text-2xl md:text-3xl font-bold font-headline-lg text-on-surface mb-2">Hewan Peliharaan Unggulan</h2>
                <p class="text-sm md:text-base text-on-surface-variant">Mereka sudah siap untuk bertemu dengan Anda hari ini.</p>
            </div>
            <a href="{{ route('animals.index') }}" class="text-secondary font-label-md flex items-center gap-1 hover:underline whitespace-nowrap text-sm md:text-base">
                Lihat Semua <span class="material-symbols-outlined">arrow_forward</span>
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-4 gap-6 items-stretch">
            
            @if($largeAnimal)
                <div class="lg:col-span-2 bg-white rounded-[2rem] overflow-hidden shadow-[0_4px_30px_rgba(244,162,97,0.08)] squishy-hover relative flex flex-col justify-between">
                    <div>
                        @if($largeAnimal->badge === 'urgent')
                            <div class="absolute top-4 right-4 z-10 bg-error text-on-error text-xs px-3 py-1 rounded-full font-semibold">Urgent</div>
                        @elseif($largeAnimal->badge === 'new_arrival' || true) <div class="absolute top-4 right-4 z-10 bg-primary text-on-primary text-xs px-3 py-1 rounded-full font-semibold">New Arrival</div>
                        @endif
                        <div class="w-full h-64 sm:h-80 md:h-[350px] lg:h-[400px] bg-surface-container relative">
                            <img src="{{ $largeAnimal->cover_image_url ?? 'https://images.unsplash.com/photo-1543466835-00a7907e9de1' }}" alt="{{ $largeAnimal->name }}" class="w-full h-full object-cover">
                        </div>
                        <div class="p-6 md:p-8">
                            <div class="flex justify-between items-center mb-2 gap-2">
                                <h3 class="text-xl md:text-2xl font-bold">{{ $largeAnimal->name }}</h3>
                                <span class="text-sm font-semibold text-on-surface-variant whitespace-nowrap">{{ $largeAnimal->age_years ? $largeAnimal->age_years.' Tahun' : $largeAnimal->age_label }}</span>
                            </div>
                            <div class="flex flex-wrap gap-2 mb-4">
                                <span class="bg-secondary-container text-on-secondary-container text-[10px] uppercase tracking-wider font-bold px-3 py-1 rounded-full">{{ $largeAnimal->breed }}</span>
                                <span class="bg-surface-container text-on-surface-variant text-[10px] uppercase tracking-wider font-bold px-3 py-1 rounded-full">{{ $largeAnimal->location ?? 'Semarang, Jawa Tengah' }}</span>
                            </div>
                            <p class="font-body-md text-sm text-on-surface-variant mb-4 line-clamp-3">
                                {{ Str::limit($largeAnimal->description ?? 'Kopi adalah anjing Golden Retriever yang sangat ramah dan penuh semangat. Ia suka bermain bola dan berlari di taman...', 120) }}
                            </p>
                        </div>
                    </div>
                    <div class="p-6 md:p-8 pt-0">
                        <a href="{{ route('animals.show', $largeAnimal->slug) }}" class="block w-full py-3 bg-primary text-on-primary rounded-xl font-semibold text-center hover:bg-opacity-90 transition-all">Ajukan Adopsi</a>
                    </div>
                </div>
            @endif

            <div class="lg:col-span-2 grid grid-cols-1 sm:grid-cols-2 gap-6">
                @foreach($smallAnimals as $index => $animal)
                    <div class="bg-white rounded-[2rem] overflow-hidden shadow-[0_4px_30px_rgba(244,162,97,0.08)] squishy-hover flex flex-col justify-between">
                        <div>
                            <div class="w-full h-48 bg-surface-container">
                                <img src="{{ $animal->cover_image_url ?? 'https://images.unsplash.com/photo-1514888286974-6c03e2ca1dba' }}" alt="{{ $animal->name }}" class="w-full h-full object-cover">
                            </div>
                            <div class="p-5 md:p-6">
                                <h3 class="text-lg md:text-xl font-bold mb-1 break-words">{{ $animal->name }}</h3>
                                <p class="text-xs md:text-sm font-semibold text-secondary mb-3">
                                    {{ $animal->age_label }} • {{ $animal->breed }}
                                </p>
                                <div class="flex items-center gap-1 text-on-surface-variant mb-2">
                                    <span class="material-symbols-outlined text-sm">location_on</span>
                                    <span class="text-xs truncate">{{ $animal->location ?? 'Indonesia' }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="p-5 md:p-6 pt-0">
                            <a href="{{ route('animals.show', $animal->slug) }}" class="block w-full py-2 border border-primary text-primary rounded-xl text-sm font-semibold text-center hover:bg-primary hover:text-white transition-colors">
                                Detail
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

        </div>
    </section>

    <section class="max-w-[1280px] mx-auto px-4 md:px-10 py-12 w-full">
        <div class="bg-primary-container rounded-[2rem] md:rounded-[3rem] p-6 md:p-12 text-on-primary-container relative overflow-hidden">
            <div class="relative z-10 grid grid-cols-1 lg:grid-cols-2 gap-8 items-center">
                <div>
                    <h2 class="text-2xl md:text-3xl font-bold mb-6">Cara Kerja Adopsi</h2>
                    <div class="space-y-4">
                        <div class="flex gap-4 items-start">
                            <div class="w-8 h-8 rounded-full bg-on-primary-container text-primary-container flex items-center justify-center font-bold flex-shrink-0">1</div>
                            <p class="text-sm md:text-base"><span class="font-bold">Pilih Hewan:</span> Telusuri katalog kami dan temukan yang paling sesuai dengan gaya hidup Anda.</p>
                        </div>
                        <div class="flex gap-4 items-start">
                            <div class="w-8 h-8 rounded-full bg-on-primary-container text-primary-container flex items-center justify-center font-bold flex-shrink-0">2</div>
                            <p class="text-sm md:text-base"><span class="font-bold">Isi Formulir:</span> Beritahu kami sedikit tentang rumah dan pengalaman Anda merawat hewan.</p>
                        </div>
                        <div class="flex gap-4 items-start">
                            <div class="w-8 h-8 rounded-full bg-on-primary-container text-primary-container flex items-center justify-center font-bold flex-shrink-0">3</div>
                            <p class="text-sm md:text-base"><span class="font-bold">Wawancara & Kunjungan:</span> Kita akan berdiskusi dan bertemu dengan calon sahabat baru Anda.</p>
                        </div>
                        <div class="flex gap-4 items-start">
                            <div class="w-8 h-8 rounded-full bg-on-primary-container text-primary-container flex items-center justify-center font-bold flex-shrink-0">4</div>
                            <p class="text-sm md:text-base"><span class="font-bold">Resmi Bersahabat:</span> Tanda tangani komitmen dan bawa pulang kebahagiaan baru.</p>
                        </div>
                    </div>
                </div>
                <div class="hidden lg:block">
                    <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuC4rNxNQvlFNsg3Wta--Hi-4CFhvOpVZq0KRLqIWaeXPLp9cmVlnGsVqb6K-FpajOxMCuOjxmWbcQ513b5_TxNJiHbZlJHijRA8WRaT86W1XDc4y-Vp-jhj0l0skOFdzRRN76jub1vNvPiDfgL7VIvAutB_3Akz4RrQWQ96t5x-2pgX-KPCxId_8COKkN1hweFUuAHBkRWc4HVPELZsNYZeFvgOHj8ih-GEUwt-RoWgL9qqn5-nvgrGc7f4az5aSBiGBB3AlD0Bc18" alt="Process illustration" class="rounded-3xl shadow-2xl rotate-3 max-h-[350px] object-cover mx-auto">
                </div>
            </div>
        </div>
    </section>
@endsection