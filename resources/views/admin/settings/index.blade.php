@extends('layouts.admin')

@section('title', 'Pengaturan - Kindred Paws Admin')

@section('content')
<div class="max-w-[1000px] mx-auto">
    <!-- Header Section -->
    <div class="mb-stack-lg">
        <h2 class="font-headline-lg text-headline-lg text-on-surface mb-2">Pengaturan Dashboard</h2>
        <p class="text-body-lg text-on-surface-variant">Kelola identitas shelter, informasi personal, dan kendali notifikasi Anda di sini.</p>
    </div>

    <!-- Settings Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-gutter">
        <!-- Navigation Column -->
        <nav class="lg:col-span-1 space-y-2">
            <button class="w-full flex items-center gap-4 p-4 rounded-xl transition-all duration-200 bg-surface-container-high text-primary font-bold shadow-sm" id="btn-shelter" onclick="switchTab('shelter')">
                <span class="material-symbols-outlined">home_work</span>
                <span class="text-body-md">Informasi Shelter</span>
            </button>
            <button class="w-full flex items-center gap-4 p-4 rounded-xl transition-all duration-200 text-on-surface-variant hover:bg-surface-container-low" id="btn-profile" onclick="switchTab('profile')">
                <span class="material-symbols-outlined">person</span>
                <span class="text-body-md">Profil Admin</span>
            </button>
            <button class="w-full flex items-center gap-4 p-4 rounded-xl transition-all duration-200 text-on-surface-variant hover:bg-surface-container-low" id="btn-notifications" onclick="switchTab('notifications')">
                <span class="material-symbols-outlined">notifications_active</span>
                <span class="text-body-md">Preferensi Notifikasi</span>
            </button>
            <button class="w-full flex items-center gap-4 p-4 rounded-xl transition-all duration-200 text-on-surface-variant hover:bg-surface-container-low" id="btn-security" onclick="switchTab('security')">
                <span class="material-symbols-outlined">security</span>
                <span class="text-body-md">Keamanan</span>
            </button>
        </nav>

        <!-- Content Column -->
        <div class="lg:col-span-2 space-y-stack-md">
            <!-- Shelter Information Section -->
            <div class="bg-surface-container-lowest p-stack-md rounded-[2rem] shadow-[0_20px_50px_rgba(142,78,20,0.05)] border border-white" id="content-shelter">
                <div class="flex items-center justify-between mb-stack-md">
                    <h3 class="font-headline-md text-headline-md text-on-surface flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary">store</span>
                        Informasi Shelter
                    </h3>
                    <span class="bg-secondary-container/30 text-secondary text-label-sm px-3 py-1 rounded-full">Aktif</span>
                </div>
                <form method="POST" action="{{ route('admin.settings.update') }}" class="space-y-gutter">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-stack-md">
                        <div class="space-y-2">
                            <label class="text-label-md text-on-surface-variant block ml-1">Nama Shelter</label>
                            <input type="text" name="site_name" value="{{ old('site_name', \App\Models\Setting::get('site_name', 'Kindred Paws Sanctuary')) }}" class="w-full rounded-xl border-2 border-surface-container-highest focus:border-primary focus:ring-0 transition-colors p-3 text-body-md">
                        </div>
                        <div class="space-y-2">
                            <label class="text-label-md text-on-surface-variant block ml-1">ID Shelter</label>
                            <input type="text" class="w-full rounded-xl border-2 border-surface-container-highest bg-surface-container-low p-3 text-body-md opacity-60" disabled value="#KP-JKT-001">
                        </div>
                    </div>
                    <div class="space-y-2">
                        <label class="text-label-md text-on-surface-variant block ml-1">Email Publik Shelter</label>
                        <input type="email" name="contact_email" value="{{ old('contact_email', \App\Models\Setting::get('contact_email', 'hello@kindredpaws.org')) }}" class="w-full rounded-xl border-2 border-surface-container-highest focus:border-primary focus:ring-0 transition-colors p-3 text-body-md">
                    </div>
                    <div class="space-y-2">
                        <label class="text-label-md text-on-surface-variant block ml-1">Alamat Shelter</label>
                        <textarea name="contact_address" rows="3" class="w-full rounded-xl border-2 border-surface-container-highest focus:border-primary focus:ring-0 transition-colors p-3 text-body-md">{{ old('contact_address', \App\Models\Setting::get('contact_address', 'Jl. Mawar Indah No. 42, Kebayoran Baru, Jakarta Selatan, 12150')) }}</textarea>
                    </div>
                    <div class="space-y-2">
                        <label class="text-label-md text-on-surface-variant block ml-1">Nomor Telepon Shelter</label>
                        <input type="text" name="contact_phone" value="{{ old('contact_phone', \App\Models\Setting::get('contact_phone', '')) }}" class="w-full rounded-xl border-2 border-surface-container-highest focus:border-primary focus:ring-0 transition-colors p-3 text-body-md" placeholder="021-12345678">
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-stack-md">
                        <div class="space-y-2">
                            <label class="text-label-md text-on-surface-variant block ml-1">Instagram (URL)</label>
                            <input type="url" name="social_instagram" value="{{ old('social_instagram', \App\Models\Setting::get('social_instagram', '')) }}" class="w-full rounded-xl border-2 border-surface-container-highest focus:border-primary focus:ring-0 transition-colors p-3 text-body-md" placeholder="https://instagram.com/...">
                        </div>
                        <div class="space-y-2">
                            <label class="text-label-md text-on-surface-variant block ml-1">Facebook (URL)</label>
                            <input type="url" name="social_facebook" value="{{ old('social_facebook', \App\Models\Setting::get('social_facebook', '')) }}" class="w-full rounded-xl border-2 border-surface-container-highest focus:border-primary focus:ring-0 transition-colors p-3 text-body-md" placeholder="https://facebook.com/...">
                        </div>
                    </div>
                    <div class="space-y-2">
                        <label class="text-label-md text-on-surface-variant block ml-1">Hero Title (Halaman Depan)</label>
                        <input type="text" name="hero_title" value="{{ old('hero_title', \App\Models\Setting::get('hero_title', '')) }}" class="w-full rounded-xl border-2 border-surface-container-highest focus:border-primary focus:ring-0 transition-colors p-3 text-body-md">
                    </div>
                    <div class="space-y-2">
                        <label class="text-label-md text-on-surface-variant block ml-1">Hero Subtitle</label>
                        <textarea name="hero_subtitle" rows="2" class="w-full rounded-xl border-2 border-surface-container-highest focus:border-primary focus:ring-0 transition-colors p-3 text-body-md">{{ old('hero_subtitle', \App\Models\Setting::get('hero_subtitle', '')) }}</textarea>
                    </div>
                    <div class="space-y-2">
                        <label class="text-label-md text-on-surface-variant block ml-1">Syarat & Ketentuan Adopsi</label>
                        <textarea name="adoption_terms" rows="4" class="w-full rounded-xl border-2 border-surface-container-highest focus:border-primary focus:ring-0 transition-colors p-3 text-body-md">{{ old('adoption_terms', \App\Models\Setting::get('adoption_terms', '')) }}</textarea>
                    </div>
                    <div class="p-4 bg-primary-container/5 rounded-2xl border border-primary-container/20 flex gap-4 items-start">
                        <span class="material-symbols-outlined text-primary">info</span>
                        <p class="text-label-md text-on-primary-container leading-relaxed">Informasi ini akan ditampilkan pada profil shelter yang dapat dilihat oleh calon pengadopsi. Pastikan data yang dimasukkan sudah benar.</p>
                    </div>
                    <div class="flex justify-end pt-4">
                        <button type="submit" class="px-8 py-3 bg-primary text-on-primary font-bold rounded-full hover:shadow-lg transition-all active:scale-95">Simpan Perubahan</button>
                    </div>
                </form>
            </div>

            <!-- Profile Admin Section -->
            <div class="hidden bg-surface-container-lowest p-stack-md rounded-[2rem] shadow-[0_20px_50px_rgba(142,78,20,0.05)] border border-white" id="content-profile">
                <h3 class="font-headline-md text-headline-md text-on-surface mb-stack-md flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary">account_circle</span>
                    Profil Admin
                </h3>
                <form method="POST" action="{{ route('admin.settings.profile') }}" enctype="multipart/form-data" class="space-y-gutter">
                    @csrf
                    <div class="flex flex-col items-center mb-8 bg-surface-container-low p-6 rounded-3xl">
                        <div class="relative group">
                            <div class="w-32 h-32 rounded-full overflow-hidden bg-primary-container flex items-center justify-center text-on-primary-container text-5xl font-bold shadow-md">
                                @if(auth()->user()->avatar)
                                    <img src="{{ asset('storage/' . auth()->user()->avatar) }}" alt="Avatar" class="w-full h-full object-cover" id="avatarPreview">
                                    <span id="avatarTextPlaceholder" class="hidden text-4xl">{{ substr(auth()->user()->name, 0, 2) }}</span>
                                @else
                                    <span id="avatarTextPlaceholder" class="text-4xl">{{ substr(auth()->user()->name, 0, 2) }}</span>
                                    <img src="" alt="Avatar" class="w-full h-full object-cover hidden" id="avatarPreview">
                                @endif
                            </div>
                            <button type="button" class="absolute bottom-0 right-0 p-2 bg-primary text-on-primary rounded-full shadow-lg hover:scale-110 transition-transform" onclick="document.getElementById('avatarInput').click();">
                                <span class="material-symbols-outlined text-sm">edit</span>
                            </button>
                            <input type="file" name="avatar" id="avatarInput" accept="image/*" class="hidden" onchange="previewAvatar(event)">
                        </div>
                        <div class="mt-4 text-center">
                            <h4 class="font-headline-md text-on-surface">{{ auth()->user()->name }}</h4>
                            <p class="text-label-md text-on-surface-variant">Bergabung sejak {{ auth()->user()->created_at->translatedFormat('F Y') }}</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-stack-md">
                        <div class="space-y-2">
                            <label class="text-label-md text-on-surface-variant block ml-1">Nama Lengkap</label>
                            <input type="text" name="name" value="{{ old('name', auth()->user()->name) }}" class="w-full rounded-xl border-2 border-surface-container-highest focus:border-primary focus:ring-0 transition-colors p-3 text-body-md">
                        </div>
                        <div class="space-y-2">
                            <label class="text-label-md text-on-surface-variant block ml-1">Email</label>
                            <input type="email" name="email" value="{{ old('email', auth()->user()->email) }}" class="w-full rounded-xl border-2 border-surface-container-highest focus:border-primary focus:ring-0 transition-colors p-3 text-body-md">
                        </div>
                    </div>
                    <div class="flex justify-end pt-4">
                        <button type="submit" class="px-8 py-3 bg-primary text-on-primary font-bold rounded-full hover:shadow-lg transition-all active:scale-95">Simpan Profil</button>
                    </div>
                </form>
            </div>

            <!-- Notification Preferences (No backend yet, just UI) -->
            <div class="hidden bg-surface-container-lowest p-stack-md rounded-[2rem] shadow-[0_20px_50px_rgba(142,78,20,0.05)] border border-white" id="content-notifications">
                <h3 class="font-headline-md text-headline-md text-on-surface mb-stack-md flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary">notifications_active</span>
                    Preferensi Notifikasi
                </h3>
                <div class="space-y-4">
                    <div class="flex items-center justify-between p-4 bg-surface-container-low rounded-2xl">
                        <div>
                            <p class="font-bold text-on-surface">Permohonan Adopsi Baru</p>
                            <p class="text-label-sm text-on-surface-variant">Terima email saat ada pemohon baru mendaftar</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" class="sr-only peer" checked>
                            <div class="w-11 h-6 bg-surface-variant peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary"></div>
                        </label>
                    </div>
                    <div class="flex items-center justify-between p-4 bg-surface-container-low rounded-2xl">
                        <div>
                            <p class="font-bold text-on-surface">Pesan Baru</p>
                            <p class="text-label-sm text-on-surface-variant">Notifikasi browser saat ada pesan dari adopter</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" class="sr-only peer" checked>
                            <div class="w-11 h-6 bg-surface-variant peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary"></div>
                        </label>
                    </div>
                    <div class="flex items-center justify-between p-4 bg-surface-container-low rounded-2xl">
                        <div>
                            <p class="font-bold text-on-surface">Update Sistem</p>
                            <p class="text-label-sm text-on-surface-variant">Informasi fitur baru dan pemeliharaan platform</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" class="sr-only peer">
                            <div class="w-11 h-6 bg-surface-variant peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary"></div>
                        </label>
                    </div>
                </div>
                <div class="flex justify-end pt-6">
                    <button class="px-8 py-3 bg-primary text-on-primary font-bold rounded-full hover:shadow-lg transition-all active:scale-95">Simpan Preferensi</button>
                </div>
            </div>

            <!-- Security Section (Password Change) -->
            <div class="hidden bg-surface-container-lowest p-stack-md rounded-[2rem] shadow-[0_20px_50px_rgba(142,78,20,0.05)] border border-white" id="content-security">
                <h3 class="font-headline-md text-headline-md text-on-surface mb-stack-md flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary">security</span>
                    Keamanan
                </h3>
                <form method="POST" action="{{ route('admin.settings.profile') }}" class="space-y-gutter">
                    @csrf
                    <div class="space-y-4">
                        <div class="space-y-2">
                            <label class="text-label-md text-on-surface-variant block ml-1">Kata Sandi Baru</label>
                            <input type="password" name="password" class="w-full rounded-xl border-2 border-surface-container-highest focus:border-primary focus:ring-0 transition-colors p-3 text-body-md">
                        </div>
                        <div class="space-y-2">
                            <label class="text-label-md text-on-surface-variant block ml-1">Konfirmasi Kata Sandi Baru</label>
                            <input type="password" name="password_confirmation" class="w-full rounded-xl border-2 border-surface-container-highest focus:border-primary focus:ring-0 transition-colors p-3 text-body-md">
                        </div>
                    </div>
                    <div class="flex justify-end pt-4">
                        <button type="submit" class="px-8 py-3 bg-primary text-on-primary font-bold rounded-full hover:shadow-lg transition-all active:scale-95">Perbarui Kata Sandi</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function switchTab(tabName) {
        // Hide all content panels
        const contents = ['shelter', 'profile', 'notifications', 'security'];
        contents.forEach(id => {
            const content = document.getElementById('content-' + id);
            if (content) content.classList.add('hidden');
            
            const btn = document.getElementById('btn-' + id);
            if (btn) {
                btn.classList.remove('bg-surface-container-high', 'text-primary', 'font-bold', 'shadow-sm');
                btn.classList.add('text-on-surface-variant', 'hover:bg-surface-container-low');
            }
        });
        
        // Show selected content
        const activeContent = document.getElementById('content-' + tabName);
        if (activeContent) activeContent.classList.remove('hidden');
        
        // Activate button
        const activeBtn = document.getElementById('btn-' + tabName);
        if (activeBtn) {
            activeBtn.classList.remove('text-on-surface-variant', 'hover:bg-surface-container-low');
            activeBtn.classList.add('bg-surface-container-high', 'text-primary', 'font-bold', 'shadow-sm');
        }
    }

    function previewAvatar(event) {
        const input = event.target;
        const preview = document.getElementById('avatarPreview');
        const textPlaceholder = document.getElementById('avatarTextPlaceholder');
        
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.classList.remove('hidden');
                if (textPlaceholder) textPlaceholder.classList.add('hidden');
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
    
    // If there is a success message, open corresponding tab based on the source
    @if(session('success'))
        // Optional: you could set localStorage or a query parameter to remember which tab to open
    @endif
</script>
@endpush