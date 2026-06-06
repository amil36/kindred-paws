@extends('layouts.admin')

@section('title', 'Admin Dashboard - Kindred Paws')

@section('content')
<div class="max-w-[1280px] mx-auto">
    <!-- Welcome Header -->
    <div class="mb-10">
        <h2 class="font-headline-lg text-headline-lg text-on-surface mb-2">Ringkasan Dashboard</h2>
        <p class="text-on-surface-variant max-w-2xl">Selamat datang kembali, {{ Auth::user()->name }}. Berikut adalah tinjauan cepat aktivitas perlindungan hewan hari ini.</p>
    </div>

    <!-- Stats Bento Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter mb-stack-lg">
        <!-- Stat Card 1: Total Hewan -->
        <div class="bg-surface-container-lowest p-6 rounded-[24px] shadow-[0_10px_30px_rgba(142,78,20,0.04)] border border-outline-variant/10 squishy-hover group">
            <div class="flex justify-between items-start mb-4">
                <div class="p-3 bg-primary-container/10 rounded-2xl text-primary group-hover:bg-primary-container group-hover:text-on-primary-container transition-all">
                    <span class="material-symbols-outlined" style="font-size: 32px;">pets</span>
                </div>
                <span class="text-secondary font-label-md bg-secondary-container/30 px-3 py-1 rounded-full text-sm">Total</span>
            </div>
            <p class="text-on-surface-variant font-label-md mb-1">Total Hewan</p>
            <h3 class="text-headline-lg font-headline-lg text-on-surface">{{ $stats['total_animals'] }}</h3>
            <div class="mt-4 h-1 w-full bg-surface-container rounded-full overflow-hidden">
                <div class="h-full bg-primary-container w-[70%]"></div>
            </div>
        </div>

        <!-- Stat Card 2: Adopsi Berhasil -->
        <div class="bg-surface-container-lowest p-6 rounded-[24px] shadow-[0_10px_30px_rgba(142,78,20,0.04)] border border-outline-variant/10 squishy-hover group">
            <div class="flex justify-between items-start mb-4">
                <div class="p-3 bg-secondary-container/10 rounded-2xl text-secondary group-hover:bg-secondary-container group-hover:text-on-secondary-container transition-all">
                    <span class="material-symbols-outlined" style="font-size: 32px;">volunteer_activism</span>
                </div>
                <span class="text-primary font-label-md bg-primary-fixed/30 px-3 py-1 rounded-full text-sm">Selesai</span>
            </div>
            <p class="text-on-surface-variant font-label-md mb-1">Adopsi Berhasil</p>
            <h3 class="text-headline-lg font-headline-lg text-on-surface">{{ $stats['adopted_total'] }}</h3>
            <div class="mt-4 h-1 w-full bg-surface-container rounded-full overflow-hidden">
                <div class="h-full bg-secondary w-[45%]"></div>
            </div>
        </div>

        <!-- Stat Card 3: Permohonan Menunggu -->
        <div class="bg-surface-container-lowest p-6 rounded-[24px] shadow-[0_10px_30px_rgba(142,78,20,0.04)] border border-outline-variant/10 squishy-hover group">
            <div class="flex justify-between items-start mb-4">
                <div class="p-3 bg-tertiary-container/10 rounded-2xl text-tertiary group-hover:bg-tertiary-container group-hover:text-on-tertiary-container transition-all">
                    <span class="material-symbols-outlined" style="font-size: 32px;">pending_actions</span>
                </div>
                <span class="text-error font-label-md bg-error-container/30 px-3 py-1 rounded-full text-sm">Urgent</span>
            </div>
            <p class="text-on-surface-variant font-label-md mb-1">Permohonan Menunggu</p>
            <h3 class="text-headline-lg font-headline-lg text-on-surface">{{ $stats['pending_apps'] }}</h3>
            <div class="mt-4 h-1 w-full bg-surface-container rounded-full overflow-hidden">
                <div class="h-full bg-tertiary w-[85%]"></div>
            </div>
        </div>
    </div>

    <!-- Dashboard Content Layout -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-gutter">
        <!-- Adoption Growth Chart Container -->
        <div class="lg:col-span-2 bg-surface-container-lowest p-8 rounded-[32px] shadow-[0_10px_40px_rgba(142,78,20,0.06)] border border-outline-variant/5">
            <div class="flex justify-between items-center mb-8">
                <div>
                    <h3 class="font-headline-md text-headline-md text-on-surface">Pertumbuhan Adopsi</h3>
                    <p class="text-label-sm text-on-surface-variant">Data 6 bulan terakhir</p>
                </div>
            </div>
            <!-- Simplified Visual Graph (Bar Chart) -->
            <div class="h-64 flex items-end justify-between gap-2 px-4">
                @php
                    $months = ['JAN', 'FEB', 'MAR', 'APR', 'MEI', 'JUN'];
                    $values = [];
                    for ($i = 1; $i <= 6; $i++) {
                        $values[] = $monthlyData[$i] ?? 0;
                    }
                    $maxValue = !empty($values) ? max($values) : 1;
                @endphp
                @foreach($months as $index => $month)
                    @php
                        $count = $values[$index];
                        $heightPercent = $maxValue > 0 ? ($count / $maxValue) * 100 : 0;
                        $isHighest = ($count == max($values) && $count > 0);
                    @endphp
                    <div class="group relative flex-1 flex flex-col items-center gap-3">
                        <div class="w-full bg-primary-fixed-dim/20 rounded-t-xl transition-all group-hover:bg-primary-container"
                            style="height: {{ $heightPercent }}%; {{ $isHighest ? 'background-color: #f4a261; box-shadow: 0 -4px 12px rgba(244,162,97,0.2);' : '' }}">
                        </div>
                        <span class="text-[10px] font-label-md text-on-surface-variant">{{ $month }}</span>
                        <span class="absolute -top-6 text-xs font-bold text-primary opacity-0 group-hover:opacity-100 transition">{{ $count }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Featured Pets Mini-Gallery (Butuh Perhatian) -->
        <div class="bg-surface-container-high p-6 rounded-[32px] overflow-hidden relative group">
            <h3 class="font-headline-md text-headline-md text-on-surface mb-4">Butuh Perhatian</h3>
            <div class="space-y-4">
                @foreach($recentAnimals as $animal)
                    <div class="flex items-center gap-4 bg-surface-container-lowest p-3 rounded-2xl squishy-hover cursor-pointer">
                        <img class="w-12 h-12 rounded-xl object-cover" src="{{ $animal->cover_image_url }}" alt="{{ $animal->name }}">
                        <div class="flex-1">
                            <p class="font-bold text-on-surface">{{ $animal->name }}</p>
                            <p class="text-xs text-on-surface-variant">{{ $animal->breed }} • {{ $animal->age_years ? $animal->age_years.'thn' : $animal->age_label }}</p>
                        </div>
                        <span class="material-symbols-outlined text-primary" style="font-size: 18px;">priority_high</span>
                    </div>
                @endforeach
            </div>
            <a href="{{ route('admin.animals.index') }}" class="block w-full mt-6 text-primary font-label-md py-2 border border-primary/20 rounded-full text-center hover:bg-primary/5 transition-all">Lihat Semua Katalog</a>
        </div>

        <!-- Recent Applications Table Section -->
        <div class="lg:col-span-3 bg-surface-container-lowest rounded-[32px] shadow-[0_10px_40px_rgba(142,78,20,0.06)] border border-outline-variant/5 overflow-hidden">
            <div class="p-8 border-b border-outline-variant/10 flex justify-between items-center">
                <div>
                    <h3 class="font-headline-md text-headline-md text-on-surface">Permohonan Adopsi Terbaru</h3>
                    <p class="text-label-sm text-on-surface-variant">Tinjau dan proses permohonan dari calon pemilik</p>
                </div>
                <a href="{{ route('admin.applications.index') }}" class="text-primary font-label-md flex items-center gap-1 hover:underline">
                    Lihat Semua <span class="material-symbols-outlined" style="font-size: 18px;">chevron_right</span>
                </a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-surface-container-low/50">
                            <th class="px-8 py-4 font-label-md text-on-surface-variant">Pemohon</th>
                            <th class="px-8 py-4 font-label-md text-on-surface-variant">Hewan</th>
                            <th class="px-8 py-4 font-label-md text-on-surface-variant">Tanggal</th>
                            <th class="px-8 py-4 font-label-md text-on-surface-variant">Status</th>
                            <th class="px-8 py-4 font-label-md text-on-surface-variant text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant/10">
                        @forelse($recentApplications as $app)
                            <tr class="hover:bg-surface-container-low/30 transition-colors">
                                <td class="px-8 py-5">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-full bg-primary-fixed flex items-center justify-center text-on-primary-fixed font-bold text-xs uppercase">
                                            {{ substr($app->applicant_name, 0, 2) }}
                                        </div>
                                        <div>
                                            <p class="font-bold text-on-surface">{{ $app->applicant_name }}</p>
                                            <p class="text-[10px] text-on-surface-variant">{{ $app->applicant_city ?? '—' }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-8 py-5">
                                    <p class="font-body-md">{{ $app->animal->name }} ({{ $app->animal->breed }})</p>
                                </td>
                                <td class="px-8 py-5">
                                    <p class="text-on-surface-variant">{{ $app->created_at->format('d M Y') }}</p>
                                </td>
                                <td class="px-8 py-5">
                                    @php
                                        $statusClass = match($app->status) {
                                            'approved' => 'bg-secondary-container/30 text-secondary',
                                            'reviewing' => 'bg-tertiary-container/30 text-tertiary',
                                            'rejected' => 'bg-error-container/30 text-error',
                                            default => 'bg-surface-container-highest text-on-surface-variant',
                                        };
                                    @endphp
                                    <span class="px-3 py-1 rounded-full text-xs font-bold {{ $statusClass }}">
                                        {{ ucfirst($app->status) }}
                                    </span>
                                </td>
                                <td class="px-8 py-5 text-right">
                                    <a href="{{ route('admin.applications.show', $app) }}" class="p-2 hover:bg-surface-container rounded-full transition-all text-on-surface-variant inline-block">
                                        <span class="material-symbols-outlined" style="font-size: 20px;">visibility</span>
                                    </a>
                                    @if($app->status === 'pending')
                                        <form action="{{ route('admin.applications.approve', $app) }}" method="POST" class="inline-block">
                                            @csrf
                                            <button type="submit" class="p-2 hover:bg-primary-container/20 rounded-full transition-all text-primary">
                                                <span class="material-symbols-outlined" style="font-size: 20px;">check_circle</span>
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-8 py-12 text-center text-on-surface-variant">Belum ada permohonan adopsi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .squishy-hover {
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }
    .squishy-hover:hover {
        transform: translateY(-4px) scale(1.01);
    }
</style>
@endpush