@extends('layouts.app')

@section('title', 'Pengajuan Berhasil - Kindred Paws')

@section('content')
<div class="max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop py-stack-lg min-h-screen flex items-center justify-center">
    <div class="max-w-2xl w-full bg-surface-container-lowest rounded-[32px] shadow-[0_30px_60px_rgba(244,162,97,0.08)] overflow-hidden">
        <!-- Success Icon Header -->
        <div class="bg-primary-container/20 pt-10 pb-6 text-center">
            <div class="inline-flex items-center justify-center w-24 h-24 bg-secondary rounded-full shadow-lg mb-4">
                <span class="material-symbols-outlined text-white text-5xl" style="font-variation-settings: 'FILL' 1;">check</span>
            </div>
            <h1 class="font-headline-xl text-headline-xl text-primary">Pengajuan Berhasil!</h1>
            <p class="text-body-lg text-on-surface-variant mt-2">Terima kasih telah membuka hati untuk berbagi kasih</p>
        </div>

        <!-- Content -->
        <div class="p-6 md:p-10 space-y-6">
            <!-- Application ID -->
            <div class="bg-surface-container rounded-xl p-5 text-center">
                <p class="text-label-sm text-on-surface-variant uppercase tracking-wide">Nomor Pengajuan</p>
                <p class="font-headline-md text-headline-md text-primary font-mono mt-1">#{{ $application->id }}</p>
                <p class="text-label-sm text-on-surface-variant mt-2">Simpan nomor ini untuk referensi</p>
            </div>

            <!-- Animal Info -->
            <div class="flex items-center gap-4 p-4 bg-tertiary-fixed/20 rounded-xl">
                <div class="w-20 h-20 rounded-full overflow-hidden flex-shrink-0 shadow-md">
                    <img src="{{ $application->animal->cover_image_url }}" alt="{{ $application->animal->name }}" class="w-full h-full object-cover">
                </div>
                <div>
                    <p class="text-label-sm text-secondary">Hewan yang diajukan</p>
                    <h3 class="font-headline-md text-headline-md text-on-surface">{{ $application->animal->name }}</h3>
                    <p class="text-body-md text-on-surface-variant">{{ $application->animal->breed }} • {{ $application->animal->gender_label }}</p>
                </div>
            </div>

            <!-- Next Steps -->
            <div class="space-y-4">
                <h2 class="font-headline-md text-headline-md text-on-surface flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary">schedule</span>
                    Langkah Selanjutnya
                </h2>
                <div class="space-y-3">
                    <div class="flex gap-3 items-start">
                        <div class="w-6 h-6 rounded-full bg-secondary text-white flex items-center justify-center text-xs font-bold flex-shrink-0 mt-0.5">1</div>
                        <p class="text-body-md text-on-surface-variant">Tim kami akan menghubungi Anda dalam <span class="font-bold">1x24 jam</span> melalui WhatsApp/Email.</p>
                    </div>
                    <div class="flex gap-3 items-start">
                        <div class="w-6 h-6 rounded-full bg-secondary text-white flex items-center justify-center text-xs font-bold flex-shrink-0 mt-0.5">2</div>
                        <p class="text-body-md text-on-surface-variant">Kami akan melakukan <span class="font-bold">wawancara singkat</span> dan verifikasi data.</p>
                    </div>
                    <div class="flex gap-3 items-start">
                        <div class="w-6 h-6 rounded-full bg-secondary text-white flex items-center justify-center text-xs font-bold flex-shrink-0 mt-0.5">3</div>
                        <p class="text-body-md text-on-surface-variant">Jika disetujui, Anda akan dijadwalkan untuk <span class="font-bold">mengunjungi hewan</span> di lokasi kami.</p>
                    </div>
                    <div class="flex gap-3 items-start">
                        <div class="w-6 h-6 rounded-full bg-secondary text-white flex items-center justify-center text-xs font-bold flex-shrink-0 mt-0.5">4</div>
                        <p class="text-body-md text-on-surface-variant">Proses adopsi selesai setelah <span class="font-bold">surat komitmen</span> ditandatangani.</p>
                    </div>
                </div>
            </div>

            <!-- Contact Info -->
            <div class="bg-primary-container/10 rounded-xl p-5 flex items-center justify-between flex-wrap gap-3">
                <div class="flex items-center gap-3">
                    <span class="material-symbols-outlined text-primary">support_agent</span>
                    <span class="text-body-md text-on-surface">Ada pertanyaan?</span>
                </div>
                <div class="flex gap-3">
                    <a href="https://wa.me/6281234567890?text=Halo%2C%20saya%20ingin%20menanyakan%20pengajuan%20adopsi%20nomor%20{{ $application->id }}" target="_blank" class="bg-secondary text-white px-5 py-2 rounded-full font-label-md hover:opacity-90 transition flex items-center gap-2">
                        <span class="material-symbols-outlined text-sm">chat</span>
                        WhatsApp
                    </a>
                    <a href="mailto:adopsi@kindredpaws.com?subject=Pertanyaan%20Adopsi%20{{ $application->id }}" class="border-2 border-secondary text-secondary px-5 py-2 rounded-full font-label-md hover:bg-secondary/5 transition flex items-center gap-2">
                        <span class="material-symbols-outlined text-sm">email</span>
                        Email
                    </a>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row gap-4 pt-4">
                <a href="{{ route('animals.index') }}" class="flex-1 text-center bg-primary-container text-on-primary-container py-3 rounded-full font-label-md hover:scale-[1.02] transition">
                    Lihat Hewan Lainnya
                </a>
                <a href="{{ route('home') }}" class="flex-1 text-center border-2 border-primary text-primary py-3 rounded-full font-label-md hover:bg-primary/5 transition">
                    Kembali ke Beranda
                </a>
            </div>
        </div>

        <!-- Footer Note -->
        <div class="bg-surface-container px-6 py-4 text-center text-label-sm text-on-surface-variant border-t border-outline-variant/30">
            <span class="material-symbols-outlined text-sm align-middle mr-1">security</span>
            Data Anda aman dan akan digunakan hanya untuk keperluan adopsi.
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    /* Additional smooth animation */
    .max-w-2xl {
        animation: fadeSlideUp 0.5s ease-out;
    }
    @keyframes fadeSlideUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>
@endpush