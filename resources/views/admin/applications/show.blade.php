@extends('layouts.admin')

@section('title', 'Detail Permohonan Adopsi - Kindred Paws Admin')

@section('content')
<div class="max-w-container-max mx-auto">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between mb-stack-lg gap-4">
        <div>
            <div class="flex items-center gap-2 text-on-surface-variant text-label-sm mb-2">
                <a href="{{ route('admin.applications.index') }}" class="hover:text-primary">Permohonan Adopsi</a>
                <span class="material-symbols-outlined text-[16px]">chevron_right</span>
                <span class="text-primary font-bold">#{{ $application->id }}</span>
            </div>
            <h2 class="font-headline-lg text-headline-lg text-primary">Detail Permohonan</h2>
            <p class="text-body-lg text-on-surface-variant mt-1">Tinjau informasi lengkap pemohon dan hewan yang diajukan.</p>
        </div>
        <div class="flex gap-3">
            @if(in_array($application->status, ['pending', 'reviewing']))
                <form action="{{ route('admin.applications.approve', $application) }}" method="POST" class="inline-block" onsubmit="return confirm('Setujui permohonan ini? Hewan akan ditandai sebagai adopted dan permohonan lain akan ditolak.')">
                    @csrf
                    <button type="submit" class="flex items-center gap-2 bg-secondary text-on-secondary px-6 py-3 rounded-full font-label-md hover:opacity-90 transition-all">
                        <span class="material-symbols-outlined text-[20px]">check_circle</span>
                        Setujui
                    </button>
                </form>
            @endif
            @if($application->status === 'pending')
                <form action="{{ route('admin.applications.reviewing', $application) }}" method="POST">
                    @csrf
                    <button type="submit" class="flex items-center gap-2 bg-tertiary text-on-tertiary px-6 py-3 rounded-full font-label-md hover:opacity-90 transition-all">
                        <span class="material-symbols-outlined text-[20px]">rate_review</span>
                        Tandai Ditinjau
                    </button>
                </form>
            @endif
            @if(in_array($application->status, ['pending', 'reviewing']))
                <button onclick="openRejectModal()" class="flex items-center gap-2 border-2 border-error text-error px-6 py-3 rounded-full font-label-md hover:bg-error/5 transition-all">
                    <span class="material-symbols-outlined text-[20px]">cancel</span>
                    Tolak
                </button>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-gutter">
        <!-- Main Info (2/3) -->
        <div class="lg:col-span-2 space-y-stack-md">
            <!-- Applicant Information -->
            <div class="bg-surface-container-lowest p-6 rounded-[24px] shadow-[0_10px_40px_rgba(142,78,20,0.05)] border border-white">
                <div class="flex items-center gap-2 mb-4">
                    <span class="material-symbols-outlined text-primary">person</span>
                    <h3 class="font-headline-md text-headline-md">Informasi Pemohon</h3>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <p class="text-label-sm text-on-surface-variant">Nama Lengkap</p>
                        <p class="text-body-md font-bold text-on-surface">{{ $application->applicant_name }}</p>
                    </div>
                    <div>
                        <p class="text-label-sm text-on-surface-variant">Email</p>
                        <p class="text-body-md text-on-surface">{{ $application->applicant_email }}</p>
                    </div>
                    <div>
                        <p class="text-label-sm text-on-surface-variant">Nomor WhatsApp</p>
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $application->applicant_phone) }}" target="_blank" class="text-body-md text-secondary hover:underline flex items-center gap-1">
                            {{ $application->applicant_phone }}
                            <span class="material-symbols-outlined text-[16px]">open_in_new</span>
                        </a>
                    </div>
                    <div>
                        <p class="text-label-sm text-on-surface-variant">Kota</p>
                        <p class="text-body-md text-on-surface">{{ $application->applicant_city ?? '-' }}</p>
                    </div>
                    <div class="md:col-span-2">
                        <p class="text-label-sm text-on-surface-variant">Alamat Lengkap</p>
                        <p class="text-body-md text-on-surface">{{ $application->applicant_address }}</p>
                    </div>
                    @if($application->applicant_province)
                    <div>
                        <p class="text-label-sm text-on-surface-variant">Provinsi</p>
                        <p class="text-body-md text-on-surface">{{ $application->applicant_province }}</p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Home & Environment -->
            <div class="bg-surface-container-lowest p-6 rounded-[24px] shadow-[0_10px_40px_rgba(142,78,20,0.05)] border border-white">
                <div class="flex items-center gap-2 mb-4">
                    <span class="material-symbols-outlined text-primary">home</span>
                    <h3 class="font-headline-md text-headline-md">Lingkungan Rumah</h3>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <p class="text-label-sm text-on-surface-variant">Tipe Tempat Tinggal</p>
                        <p class="text-body-md font-bold text-on-surface">{{ $application->home_label }}</p>
                    </div>
                    <div>
                        <p class="text-label-sm text-on-surface-variant">Memiliki Halaman?</p>
                        <p class="text-body-md">{{ $application->has_yard ? 'Ya' : 'Tidak' }}</p>
                    </div>
                    <div>
                        <p class="text-label-sm text-on-surface-variant">Memiliki Hewan Lain?</p>
                        <p class="text-body-md">{{ $application->has_other_pets ? 'Ya' : 'Tidak' }}</p>
                    </div>
                    @if($application->has_other_pets)
                    <div class="md:col-span-2">
                        <p class="text-label-sm text-on-surface-variant">Deskripsi Hewan Lain</p>
                        <p class="text-body-md text-on-surface">{{ $application->other_pets_description ?? '-' }}</p>
                    </div>
                    @endif
                    <div class="md:col-span-2">
                        <p class="text-label-sm text-on-surface-variant">Lingkungan Ramah Hewan?</p>
                        <p class="text-body-md text-on-surface">{{ $application->environment_description ?? '-' }}</p>
                    </div>
                </div>
            </div>

            <!-- Commitment & Reason -->
            <div class="bg-surface-container-lowest p-6 rounded-[24px] shadow-[0_10px_40px_rgba(142,78,20,0.05)] border border-white">
                <div class="flex items-center gap-2 mb-4">
                    <span class="material-symbols-outlined text-primary">favorite</span>
                    <h3 class="font-headline-md text-headline-md">Motivasi & Komitmen</h3>
                </div>
                <div class="space-y-4">
                    <div>
                        <p class="text-label-sm text-on-surface-variant">Alasan Ingin Mengadopsi</p>
                        <p class="text-body-md text-on-surface bg-surface-container-low p-3 rounded-xl">{{ $application->adoption_reason }}</p>
                    </div>
                    <div class="flex flex-wrap gap-4">
                        <div class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-secondary">{{ $application->agreed_to_terms ? 'check_circle' : 'cancel' }}</span>
                            <span>Setuju dengan syarat adopsi</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-secondary">{{ $application->agreed_to_followup ? 'check_circle' : 'cancel' }}</span>
                            <span>Bersedia dihubungi untuk follow-up</span>
                        </div>
                    </div>
                </div>
            </div>

            @if($application->admin_notes)
            <div class="bg-surface-container-low p-6 rounded-[24px] border-l-4 border-error">
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-error">sticky_note_2</span>
                    <h3 class="font-headline-md text-headline-md">Catatan Admin</h3>
                </div>
                <p class="text-body-md text-on-surface mt-2">{{ $application->admin_notes }}</p>
            </div>
            @endif
        </div>

        <!-- Sidebar (Animal Info & Status) -->
        <div class="space-y-stack-md">
            <!-- Animal Card -->
            <div class="bg-surface-container-lowest p-6 rounded-[24px] shadow-[0_10px_40px_rgba(142,78,20,0.05)] border border-white sticky top-24">
                <div class="relative">
                    <img src="{{ $application->animal->cover_image_url }}" alt="{{ $application->animal->name }}" class="w-full h-48 object-cover rounded-2xl">
                    @if($application->animal->badge !== 'none')
                        <span class="absolute top-2 right-2 bg-error text-on-error text-label-sm px-2 py-1 rounded-full">{{ $application->animal->badge === 'urgent' ? 'Urgent' : 'New Arrival' }}</span>
                    @endif
                </div>
                <div class="mt-4">
                    <h3 class="font-headline-md text-headline-md">{{ $application->animal->name }}</h3>
                    <p class="text-label-sm text-secondary">{{ $application->animal->breed }} • {{ $application->animal->gender_label }}</p>
                    <div class="grid grid-cols-2 gap-3 mt-4 text-sm">
                        <div>
                            <p class="text-label-sm text-on-surface-variant">Umur</p>
                            <p class="font-bold">{{ $application->animal->age_years ? $application->animal->age_years.' tahun' : $application->animal->age_label }}</p>
                        </div>
                        <div>
                            <p class="text-label-sm text-on-surface-variant">Status</p>
                            <p class="font-bold capitalize">{{ $application->animal->status }}</p>
                        </div>
                        <div>
                            <p class="text-label-sm text-on-surface-variant">Lokasi</p>
                            <p class="font-bold">{{ $application->animal->location ?? 'Jakarta' }}</p>
                        </div>
                    </div>
                </div>
                <div class="mt-4 pt-4 border-t border-outline-variant/20">
                    <a href="{{ route('admin.animals.edit', $application->animal) }}" class="w-full block text-center border-2 border-primary text-primary py-2 rounded-full font-label-md hover:bg-primary/5 transition-all">Edit Hewan</a>
                </div>
            </div>

            <!-- Status Timeline -->
            <div class="bg-surface-container-lowest p-6 rounded-[24px] shadow-[0_10px_40px_rgba(142,78,20,0.05)] border border-white">
                <h3 class="font-headline-md text-headline-md mb-4 flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary">timeline</span>
                    Riwayat Status
                </h3>
                <div class="space-y-4">
                    <div class="flex gap-3">
                        <div class="flex flex-col items-center">
                            <div class="w-8 h-8 rounded-full bg-secondary-container text-secondary flex items-center justify-center">
                                <span class="material-symbols-outlined text-sm">checklist</span>
                            </div>
                            <div class="w-0.5 h-full bg-outline-variant/40 my-1"></div>
                        </div>
                        <div>
                            <p class="font-bold text-on-surface">Diajukan</p>
                            <p class="text-label-sm text-on-surface-variant">{{ $application->created_at->translatedFormat('d M Y, H:i') }}</p>
                        </div>
                    </div>
                    @if($application->status !== 'pending')
                        @php
                            $statusMap = [
                                'reviewing' => ['label' => 'Sedang Ditinjau', 'icon' => 'rate_review', 'color' => 'tertiary'],
                                'approved' => ['label' => 'Disetujui', 'icon' => 'check_circle', 'color' => 'secondary'],
                                'rejected' => ['label' => 'Ditolak', 'icon' => 'cancel', 'color' => 'error'],
                            ];
                        @endphp
                        @foreach(['reviewing', 'approved', 'rejected'] as $stat)
                            @if($application->status === $stat)
                            <div class="flex gap-3">
                                <div class="w-8 h-8 rounded-full bg-{{ $statusMap[$stat]['color'] }}-container text-{{ $statusMap[$stat]['color'] }} flex items-center justify-center">
                                    <span class="material-symbols-outlined text-sm">{{ $statusMap[$stat]['icon'] }}</span>
                                </div>
                                <div>
                                    <p class="font-bold text-on-surface">{{ $statusMap[$stat]['label'] }}</p>
                                    <p class="text-label-sm text-on-surface-variant">{{ $application->reviewed_at ? \Carbon\Carbon::parse($application->reviewed_at)->translatedFormat('d M Y, H:i') : '-' }}</p>
                                    @if($application->reviewer)
                                        <p class="text-xs text-on-surface-variant">Oleh: {{ $application->reviewer->name }}</p>
                                    @endif
                                </div>
                            </div>
                            @endif
                        @endforeach
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Reject Modal -->
<div id="rejectModal" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 hidden transition-all">
    <div class="bg-surface-container-lowest rounded-2xl max-w-md w-full mx-4 p-6 shadow-2xl">
        <h3 class="font-headline-md text-headline-md mb-2">Tolak Permohonan</h3>
        <p class="text-body-md text-on-surface-variant mb-4">Berikan alasan penolakan (opsional).</p>
        <form action="{{ route('admin.applications.reject', $application) }}" method="POST" id="rejectForm">
            @csrf
            <textarea name="admin_notes" rows="4" class="w-full rounded-xl border-2 border-surface-container-highest focus:border-primary focus:ring-0 p-3 text-body-md" placeholder="Catatan penolakan..."></textarea>
            <div class="flex justify-end gap-3 mt-6">
                <button type="button" onclick="closeRejectModal()" class="px-4 py-2 rounded-full border-2 border-outline-variant text-on-surface-variant font-label-md">Batal</button>
                <button type="submit" class="px-6 py-2 rounded-full bg-error text-on-error font-label-md hover:opacity-90">Tolak</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function openRejectModal() {
        document.getElementById('rejectModal').classList.remove('hidden');
    }
    function closeRejectModal() {
        document.getElementById('rejectModal').classList.add('hidden');
    }
    // Close modal when clicking outside content
    document.getElementById('rejectModal')?.addEventListener('click', function(e) {
        if (e.target === this) closeRejectModal();
    });
</script>
@endpush