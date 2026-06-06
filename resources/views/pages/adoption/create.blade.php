@extends('layouts.app')

@section('title', 'Formulir Adopsi - ' . $animal->name . ' | Kindred Paws')

@section('content')
<div class="max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop py-stack-lg min-h-screen">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter items-start">
        <!-- Main Form Section (8 Columns) -->
        <div class="lg:col-span-8 bg-surface-container-lowest rounded-[24px] p-6 md:p-10 shadow-[0_30px_60px_rgba(244,162,97,0.08)] relative overflow-hidden">
            <!-- Progress Header -->
            <div class="mb-stack-lg">
                <h1 class="font-headline-lg text-headline-lg text-primary mb-2">Formulir Adopsi</h1>
                <p class="text-on-surface-variant font-body-md">Mari mulai perjalanan baru untuk {{ $animal->name }}.</p>

                <!-- Progress Bar -->
                <div class="mt-8 flex items-center justify-between relative">
                    <div class="absolute top-1/2 left-0 w-full h-1 bg-surface-variant -translate-y-1/2 z-0 rounded-full"></div>
                    <div class="absolute top-1/2 left-0 w-0 h-1 bg-primary-container -translate-y-1/2 z-0 rounded-full transition-all duration-500" id="progress-line"></div>

                    <div class="relative z-10 flex flex-col items-center gap-2 group">
                        <div class="w-10 h-10 rounded-full bg-primary-container text-on-primary-container flex items-center justify-center font-bold transition-colors duration-300" id="step-dot-1">1</div>
                        <span class="text-label-sm text-primary">Pribadi</span>
                    </div>
                    <div class="relative z-10 flex flex-col items-center gap-2 group">
                        <div class="w-10 h-10 rounded-full bg-surface-variant text-on-surface-variant flex items-center justify-center font-bold transition-colors duration-300" id="step-dot-2">2</div>
                        <span class="text-label-sm text-on-surface-variant">Rumah</span>
                    </div>
                    <div class="relative z-10 flex flex-col items-center gap-2 group">
                        <div class="w-10 h-10 rounded-full bg-surface-variant text-on-surface-variant flex items-center justify-center font-bold transition-colors duration-300" id="step-dot-3">3</div>
                        <span class="text-label-sm text-on-surface-variant">Komitmen</span>
                    </div>
                </div>
            </div>

            <form action="{{ route('adoption.store', $animal->slug) }}" method="POST" id="adoption-form">
                @csrf

                <!-- Step 1: Personal Info -->
                <div class="step-transition" id="step-1">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter">
                        <div class="flex flex-col gap-2">
                            <label class="text-label-md text-on-surface-variant">Nama Lengkap <span class="text-error">*</span></label>
                            <input type="text" name="applicant_name" value="{{ old('applicant_name') }}" class="w-full px-4 py-3 rounded-lg border-2 @error('applicant_name') border-error @else border-outline-variant @enderror focus:border-primary focus:ring-0 outline-none transition-all" placeholder="Masukkan nama Anda">
                            @error('applicant_name')
                                <p class="text-error text-label-sm">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="flex flex-col gap-2">
                            <label class="text-label-md text-on-surface-variant">Email <span class="text-error">*</span></label>
                            <input type="email" name="applicant_email" value="{{ old('applicant_email') }}" class="w-full px-4 py-3 rounded-lg border-2 @error('applicant_email') border-error @else border-outline-variant @enderror focus:border-primary focus:ring-0 outline-none transition-all" placeholder="email@contoh.com">
                            @error('applicant_email')
                                <p class="text-error text-label-sm">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="flex flex-col gap-2">
                            <label class="text-label-md text-on-surface-variant">Nomor WhatsApp <span class="text-error">*</span></label>
                            <input type="tel" name="applicant_phone" value="{{ old('applicant_phone') }}" class="w-full px-4 py-3 rounded-lg border-2 @error('applicant_phone') border-error @else border-outline-variant @enderror focus:border-primary focus:ring-0 outline-none transition-all" placeholder="081234567890">
                            @error('applicant_phone')
                                <p class="text-error text-label-sm">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="flex flex-col gap-2">
                            <label class="text-label-md text-on-surface-variant">Kota</label>
                            <input type="text" name="applicant_city" value="{{ old('applicant_city') }}" class="w-full px-4 py-3 rounded-lg border-2 border-outline-variant focus:border-primary focus:ring-0 outline-none transition-all" placeholder="Contoh: Jakarta Selatan">
                        </div>
                        <div class="flex flex-col gap-2 md:col-span-2">
                            <label class="text-label-md text-on-surface-variant">Alamat Lengkap <span class="text-error">*</span></label>
                            <textarea name="applicant_address" rows="3" class="w-full px-4 py-3 rounded-lg border-2 @error('applicant_address') border-error @else border-outline-variant @enderror focus:border-primary focus:ring-0 outline-none transition-all" placeholder="Alamat tinggal saat ini">{{ old('applicant_address') }}</textarea>
                            @error('applicant_address')
                                <p class="text-error text-label-sm">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="flex flex-col gap-2">
                            <label class="text-label-md text-on-surface-variant">Provinsi</label>
                            <input type="text" name="applicant_province" value="{{ old('applicant_province') }}" class="w-full px-4 py-3 rounded-lg border-2 border-outline-variant focus:border-primary focus:ring-0 outline-none transition-all" placeholder="Contoh: DKI Jakarta">
                        </div>
                    </div>
                </div>

                <!-- Step 2: Home Info -->
                <div class="step-transition hidden opacity-0 translate-y-4" id="step-2">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter">
                        <div class="flex flex-col gap-2">
                            <label class="text-label-md text-on-surface-variant">Tipe Tempat Tinggal <span class="text-error">*</span></label>
                            <select name="home_type" class="w-full px-4 py-3 rounded-lg border-2 @error('home_type') border-error @else border-outline-variant @enderror focus:border-primary focus:ring-0 outline-none transition-all">
                                <option value="house" {{ old('home_type') == 'house' ? 'selected' : '' }}>Rumah Pribadi</option>
                                <option value="apartment" {{ old('home_type') == 'apartment' ? 'selected' : '' }}>Apartemen</option>
                                <option value="boarding" {{ old('home_type') == 'boarding' ? 'selected' : '' }}>Kost/Kontrakan</option>
                                <option value="other" {{ old('home_type') == 'other' ? 'selected' : '' }}>Lainnya</option>
                            </select>
                            @error('home_type')
                                <p class="text-error text-label-sm">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="flex flex-col gap-2">
                            <label class="text-label-md text-on-surface-variant">Apakah memiliki halaman/area luar?</label>
                            <div class="flex gap-4 py-3">
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input type="radio" name="has_yard" value="1" {{ old('has_yard') == '1' ? 'checked' : '' }} class="text-primary focus:ring-primary"> Ya
                                </label>
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input type="radio" name="has_yard" value="0" {{ old('has_yard') == '0' ? 'checked' : '' }} class="text-primary focus:ring-primary"> Tidak
                                </label>
                            </div>
                        </div>
                        <div class="flex flex-col gap-2">
                            <label class="text-label-md text-on-surface-variant">Apakah memiliki hewan lain saat ini?</label>
                            <div class="flex gap-4 py-3">
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input type="radio" name="has_other_pets" value="1" {{ old('has_other_pets') == '1' ? 'checked' : '' }} class="text-primary focus:ring-primary"> Ya
                                </label>
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input type="radio" name="has_other_pets" value="0" {{ old('has_other_pets') == '0' ? 'checked' : '' }} class="text-primary focus:ring-primary"> Tidak
                                </label>
                            </div>
                        </div>
                        <div class="flex flex-col gap-2 md:col-span-2">
                            <label class="text-label-md text-on-surface-variant">Jika ada hewan lain, jelaskan (jenis, jumlah, karakter)</label>
                            <textarea name="other_pets_description" rows="2" class="w-full px-4 py-3 rounded-lg border-2 border-outline-variant focus:border-primary focus:ring-0 outline-none transition-all" placeholder="Contoh: 1 kucing persia, 2 tahun, ramah">{{ old('other_pets_description') }}</textarea>
                        </div>
                        <div class="flex flex-col gap-2 md:col-span-2">
                            <label class="text-label-md text-on-surface-variant">Apakah lingkungan Anda ramah hewan?</label>
                            <textarea name="environment_description" rows="2" class="w-full px-4 py-3 rounded-lg border-2 border-outline-variant focus:border-primary focus:ring-0 outline-none transition-all" placeholder="Ceritakan tentang area bermain, keamanan, tetangga, dll.">{{ old('environment_description') }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- Step 3: Commitment -->
                <div class="step-transition hidden opacity-0 translate-y-4" id="step-3">
                    <div class="flex flex-col gap-6">
                        <div class="flex flex-col gap-2">
                            <label class="text-label-md text-on-surface-variant">Mengapa Anda ingin mengadopsi {{ $animal->name }}? <span class="text-error">*</span></label>
                            <textarea name="adoption_reason" rows="4" class="w-full px-4 py-3 rounded-lg border-2 @error('adoption_reason') border-error @else border-outline-variant @enderror focus:border-primary focus:ring-0 outline-none transition-all" placeholder="Bagikan motivasi Anda...">{{ old('adoption_reason') }}</textarea>
                            @error('adoption_reason')
                                <p class="text-error text-label-sm">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="p-4 bg-primary/5 rounded-xl border border-primary/10">
                            <label class="flex items-start gap-3 cursor-pointer">
                                <input type="checkbox" name="agreed_to_terms" value="1" {{ old('agreed_to_terms') ? 'checked' : '' }} class="mt-1 text-primary focus:ring-primary rounded">
                                <span class="text-body-md text-on-surface-variant">Saya berkomitmen untuk memberikan perawatan terbaik, nutrisi yang tepat, dan kasih sayang seumur hidup bagi hewan ini. <span class="text-error">*</span></span>
                            </label>
                            @error('agreed_to_terms')
                                <p class="text-error text-label-sm mt-2">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="flex items-start gap-3">
                            <input type="checkbox" name="agreed_to_followup" value="1" {{ old('agreed_to_followup') ? 'checked' : '' }} class="mt-1 text-primary focus:ring-primary rounded">
                            <span class="text-body-md text-on-surface-variant">Saya bersedia untuk dihubungi kembali oleh tim Kindred Paws untuk proses monitoring pasca-adopsi.</span>
                        </div>
                    </div>
                </div>

                <!-- Navigation Buttons -->
                <div class="flex items-center justify-between pt-8">
                    <button type="button" class="hidden px-8 py-3 rounded-full border-2 border-secondary text-secondary font-label-md hover:bg-secondary/5 transition-all" id="prev-btn">Kembali</button>
                    <div class="flex-grow"></div>
                    <button type="button" class="px-10 py-3 rounded-full bg-primary-container text-on-primary-container font-label-md shadow-lg shadow-primary/20 hover:scale-105 active:scale-95 transition-all" id="next-btn">Lanjut</button>
                    <button type="submit" class="hidden px-10 py-3 rounded-full bg-secondary text-white font-label-md shadow-lg shadow-secondary/20 hover:scale-105 active:scale-95 transition-all" id="submit-btn">Kirim Pengajuan</button>
                </div>
            </form>
        </div>

        <!-- Sidebar Summary (4 Columns) -->
        <aside class="lg:col-span-4 space-y-gutter">
            <div class="bg-surface-container rounded-[24px] overflow-hidden shadow-lg border border-surface-variant/50 sticky top-[100px]">
                <div class="relative h-64">
                    <img src="{{ $animal->cover_image_url }}" alt="{{ $animal->name }}" class="w-full h-full object-cover">
                    <div class="absolute top-4 right-4 bg-secondary text-white px-3 py-1 rounded-full text-label-sm shadow-md">
                        {{ $animal->isAvailable() ? 'Tersedia' : 'Sedang Diproses' }}
                    </div>
                </div>
                <div class="p-6">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <h2 class="font-headline-md text-headline-md text-primary">{{ $animal->name }}</h2>
                            <p class="text-on-surface-variant">{{ $animal->breed }} • {{ $animal->gender_label }}</p>
                        </div>
                        <div class="bg-primary/10 text-primary p-2 rounded-xl">
                            <span class="material-symbols-outlined">pets</span>
                        </div>
                    </div>
                    <div class="space-y-4">
                        <div class="flex items-center gap-3 text-on-surface-variant">
                            <span class="material-symbols-outlined text-secondary">calendar_today</span>
                            <span class="text-body-md">Usia: {{ $animal->age_years ? $animal->age_years.' Tahun' : $animal->age_label }}</span>
                        </div>
                        <div class="flex items-center gap-3 text-on-surface-variant">
                            <span class="material-symbols-outlined text-secondary">location_on</span>
                            <span class="text-body-md">{{ $animal->location ?? 'Jakarta' }}</span>
                        </div>
                    </div>
                    <div class="mt-8 pt-6 border-t border-outline-variant/30">
                        <h3 class="font-label-md text-on-surface-variant mb-3">Informasi Tambahan</h3>
                        <div class="flex flex-wrap gap-2">
                            @if($animal->vaccinated)
                                <span class="px-3 py-1 bg-surface-container-high text-on-surface-variant rounded-full text-label-sm">Sudah Vaksin</span>
                            @endif
                            @if($animal->child_friendly)
                                <span class="px-3 py-1 bg-surface-container-high text-on-surface-variant rounded-full text-label-sm">Ramah Anak</span>
                            @endif
                            @if($animal->pet_friendly)
                                <span class="px-3 py-1 bg-surface-container-high text-on-surface-variant rounded-full text-label-sm">Ramah Hewan Lain</span>
                            @endif
                            @foreach($animal->traits->take(2) as $trait)
                                <span class="px-3 py-1 bg-surface-container-high text-on-surface-variant rounded-full text-label-sm">{{ $trait->name }}</span>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <!-- Trust Badge Card -->
            <div class="bg-secondary-container text-on-secondary-container p-6 rounded-[24px] flex items-center gap-4">
                <span class="material-symbols-outlined text-4xl" style="font-variation-settings: 'FILL' 1;">verified_user</span>
                <div>
                    <p class="font-label-md">Proses Terverifikasi</p>
                    <p class="text-label-sm opacity-80">Kami memastikan setiap hewan mendapatkan rumah terbaik.</p>
                </div>
            </div>
        </aside>
    </div>
</div>
@endsection

@push('styles')
<style>
    .material-symbols-outlined {
        font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
    }
    .step-transition {
        transition: opacity 0.3s ease-in-out, transform 0.3s ease-in-out;
    }
</style>
@endpush

@push('scripts')
<script>
    let currentStep = 1;
    const totalSteps = 3;

    const nextBtn = document.getElementById('next-btn');
    const prevBtn = document.getElementById('prev-btn');
    const submitBtn = document.getElementById('submit-btn');
    const progressLine = document.getElementById('progress-line');

    function updateUI() {
        for (let i = 1; i <= totalSteps; i++) {
            const step = document.getElementById(`step-${i}`);
            const dot = document.getElementById(`step-dot-${i}`);
            const label = dot?.parentElement?.querySelector('span');
            
            if (i === currentStep) {
                step.classList.remove('hidden');
                setTimeout(() => {
                    step.classList.remove('opacity-0', 'translate-y-4');
                }, 50);
                dot.classList.add('bg-primary-container', 'text-on-primary-container');
                dot.classList.remove('bg-surface-variant', 'text-on-surface-variant');
                if (label) {
                    label.classList.add('text-primary');
                    label.classList.remove('text-on-surface-variant');
                }
            } else {
                step.classList.add('hidden', 'opacity-0', 'translate-y-4');
                if (i < currentStep) {
                    dot.classList.add('bg-secondary', 'text-white');
                    dot.classList.remove('bg-surface-variant', 'bg-primary-container');
                    if (label) {
                        label.classList.add('text-secondary');
                        label.classList.remove('text-on-surface-variant');
                    }
                } else {
                    dot.classList.add('bg-surface-variant', 'text-on-surface-variant');
                    dot.classList.remove('bg-secondary', 'bg-primary-container');
                    if (label) {
                        label.classList.add('text-on-surface-variant');
                        label.classList.remove('text-primary', 'text-secondary');
                    }
                }
            }
        }

        prevBtn.classList.toggle('hidden', currentStep === 1);
        if (currentStep === totalSteps) {
            nextBtn.classList.add('hidden');
            submitBtn.classList.remove('hidden');
        } else {
            nextBtn.classList.remove('hidden');
            submitBtn.classList.add('hidden');
        }

        const percentage = ((currentStep - 1) / (totalSteps - 1)) * 100;
        progressLine.style.width = `${percentage}%`;
    }

    nextBtn.addEventListener('click', () => {
        // Simple validation for step 1 and step 2 (required fields)
        if (currentStep === 1) {
            const name = document.querySelector('input[name="applicant_name"]').value.trim();
            const email = document.querySelector('input[name="applicant_email"]').value.trim();
            const phone = document.querySelector('input[name="applicant_phone"]').value.trim();
            const address = document.querySelector('textarea[name="applicant_address"]').value.trim();
            if (!name || !email || !phone || !address) {
                alert('Harap lengkapi data pribadi (Nama, Email, Nomor WhatsApp, Alamat).');
                return;
            }
            // Simple email validation
            if (!/^\S+@\S+\.\S+$/.test(email)) {
                alert('Masukkan alamat email yang valid.');
                return;
            }
        }
        if (currentStep === 2) {
            const homeType = document.querySelector('select[name="home_type"]').value;
            if (!homeType) {
                alert('Pilih tipe tempat tinggal.');
                return;
            }
        }
        if (currentStep < totalSteps) {
            currentStep++;
            updateUI();
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    });

    prevBtn.addEventListener('click', () => {
        if (currentStep > 1) {
            currentStep--;
            updateUI();
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    });

    // Optional: jika ada error dari server, buka step yang bermasalah
    @if($errors->any())
        @php
            $errorFields = array_keys($errors->toArray());
            $stepWithError = 1;
            if (array_intersect($errorFields, ['applicant_name', 'applicant_email', 'applicant_phone', 'applicant_address'])) {
                $stepWithError = 1;
            } elseif (array_intersect($errorFields, ['home_type'])) {
                $stepWithError = 2;
            } elseif (array_intersect($errorFields, ['adoption_reason', 'agreed_to_terms'])) {
                $stepWithError = 3;
            }
        @endphp
        currentStep = {{ $stepWithError }};
        updateUI();
    @endif
</script>
@endpush