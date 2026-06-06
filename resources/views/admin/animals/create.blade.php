@extends('layouts.admin')

@section('title', 'Tambah Hewan Baru - Kindred Paws Admin')

@section('content')
<div class="max-w-4xl mx-auto">
    <!-- Header -->
    <div class="flex items-center gap-4 mb-6">
        <a href="{{ route('admin.animals.index') }}" class="p-2 rounded-full hover:bg-surface-container transition">
            <span class="material-symbols-outlined">arrow_back</span>
        </a>
        <div>
            <h2 class="font-headline-lg text-headline-lg text-primary">Tambah Hewan Baru</h2>
            <p class="text-body-md text-on-surface-variant">Isi data hewan peliharaan yang akan dipublikasikan ke katalog adopsi.</p>
        </div>
    </div>

    <!-- Form -->
    <div class="bg-surface-container-lowest rounded-2xl shadow-lg border border-outline-variant/20 overflow-hidden">
        <form action="{{ route('admin.animals.store') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-6">
            @csrf

            <!-- Basic Information -->
            <div class="border-b border-outline-variant/20 pb-6">
                <h3 class="font-headline-md text-headline-md text-on-surface mb-4 flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary">info</span>
                    Informasi Dasar
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="text-label-md text-on-surface-variant block mb-1">Nama Hewan <span class="text-error">*</span></label>
                        <input type="text" name="name" value="{{ old('name') }}" required class="w-full rounded-xl border-2 border-surface-container-highest focus:border-primary focus:ring-0 p-3">
                        @error('name') <p class="text-error text-label-sm mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="text-label-md text-on-surface-variant block mb-1">Jenis <span class="text-error">*</span></label>
                        <select name="type" required class="w-full rounded-xl border-2 border-surface-container-highest focus:border-primary focus:ring-0 p-3">
                            <option value="dog" {{ old('type') == 'dog' ? 'selected' : '' }}>Anjing</option>
                            <option value="cat" {{ old('type') == 'cat' ? 'selected' : '' }}>Kucing</option>
                            <option value="other" {{ old('type') == 'other' ? 'selected' : '' }}>Lainnya</option>
                        </select>
                        @error('type') <p class="text-error text-label-sm mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="text-label-md text-on-surface-variant block mb-1">Ras <span class="text-error">*</span></label>
                        <input type="text" name="breed" value="{{ old('breed') }}" required class="w-full rounded-xl border-2 border-surface-container-highest focus:border-primary focus:ring-0 p-3">
                        @error('breed') <p class="text-error text-label-sm mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="text-label-md text-on-surface-variant block mb-1">Jenis Kelamin <span class="text-error">*</span></label>
                        <select name="gender" required class="w-full rounded-xl border-2 border-surface-container-highest focus:border-primary focus:ring-0 p-3">
                            <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>Jantan</option>
                            <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>Betina</option>
                        </select>
                        @error('gender') <p class="text-error text-label-sm mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="text-label-md text-on-surface-variant block mb-1">Kategori Umur <span class="text-error">*</span></label>
                        <select name="age_category" required class="w-full rounded-xl border-2 border-surface-container-highest focus:border-primary focus:ring-0 p-3">
                            <option value="puppy" {{ old('age_category') == 'puppy' ? 'selected' : '' }}>Anak (Puppy/Kitten)</option>
                            <option value="young" {{ old('age_category') == 'young' ? 'selected' : '' }}>Muda (Young)</option>
                            <option value="adult" {{ old('age_category') == 'adult' ? 'selected' : '' }}>Dewasa (Adult)</option>
                            <option value="senior" {{ old('age_category') == 'senior' ? 'selected' : '' }}>Senior</option>
                        </select>
                        @error('age_category') <p class="text-error text-label-sm mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="text-label-md text-on-surface-variant block mb-1">Umur (Tahun, opsional)</label>
                        <input type="number" step="0.1" name="age_years" value="{{ old('age_years') }}" class="w-full rounded-xl border-2 border-surface-container-highest focus:border-primary focus:ring-0 p-3">
                        @error('age_years') <p class="text-error text-label-sm mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="text-label-md text-on-surface-variant block mb-1">Warna (opsional)</label>
                        <input type="text" name="color" value="{{ old('color') }}" class="w-full rounded-xl border-2 border-surface-container-highest focus:border-primary focus:ring-0 p-3">
                    </div>
                    <div>
                        <label class="text-label-md text-on-surface-variant block mb-1">Berat (kg, opsional)</label>
                        <input type="number" step="0.1" name="weight_kg" value="{{ old('weight_kg') }}" class="w-full rounded-xl border-2 border-surface-container-highest focus:border-primary focus:ring-0 p-3">
                    </div>
                </div>
            </div>

            <!-- Description & Personality -->
            <div class="border-b border-outline-variant/20 pb-6">
                <h3 class="font-headline-md text-headline-md text-on-surface mb-4 flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary">description</span>
                    Deskripsi & Kepribadian
                </h3>
                <div class="space-y-4">
                    <div>
                        <label class="text-label-md text-on-surface-variant block mb-1">Deskripsi (opsional)</label>
                        <textarea name="description" rows="3" class="w-full rounded-xl border-2 border-surface-container-highest focus:border-primary focus:ring-0 p-3">{{ old('description') }}</textarea>
                    </div>
                    <div>
                        <label class="text-label-md text-on-surface-variant block mb-1">Kepribadian (opsional)</label>
                        <textarea name="personality" rows="2" class="w-full rounded-xl border-2 border-surface-container-highest focus:border-primary focus:ring-0 p-3">{{ old('personality') }}</textarea>
                    </div>
                    <div>
                        <label class="text-label-md text-on-surface-variant block mb-1">Cerita/Story (opsional)</label>
                        <textarea name="story" rows="2" class="w-full rounded-xl border-2 border-surface-container-highest focus:border-primary focus:ring-0 p-3">{{ old('story') }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Traits (Sifat) -->
            <div class="border-b border-outline-variant/20 pb-6">
                <h3 class="font-headline-md text-headline-md text-on-surface mb-4 flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary">psychology</span>
                    Sifat/Karakter
                </h3>
                <div class="flex flex-wrap gap-3">
                    @foreach($traits as $trait)
                        <label class="inline-flex items-center gap-2 cursor-pointer bg-surface-container-low px-4 py-2 rounded-full hover:bg-surface-container transition">
                            <input type="checkbox" name="trait_ids[]" value="{{ $trait->id }}" {{ in_array($trait->id, old('trait_ids', [])) ? 'checked' : '' }} class="rounded border-outline-variant text-primary focus:ring-primary">
                            <span class="text-label-md">{{ $trait->name }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <!-- Medical & Compatibility -->
            <div class="border-b border-outline-variant/20 pb-6">
                <h3 class="font-headline-md text-headline-md text-on-surface mb-4 flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary">medical_services</span>
                    Kesehatan & Kompatibilitas
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <label class="flex items-center gap-2">
                        <input type="checkbox" name="vaccinated" value="1" {{ old('vaccinated') ? 'checked' : '' }} class="rounded text-primary focus:ring-primary">
                        <span>Sudah Vaksinasi</span>
                    </label>
                    <label class="flex items-center gap-2">
                        <input type="checkbox" name="sterilized" value="1" {{ old('sterilized') ? 'checked' : '' }} class="rounded text-primary focus:ring-primary">
                        <span>Sudah Steril/Kastrasi</span>
                    </label>
                    <label class="flex items-center gap-2">
                        <input type="checkbox" name="microchipped" value="1" {{ old('microchipped') ? 'checked' : '' }} class="rounded text-primary focus:ring-primary">
                        <span>Memiliki Microchip</span>
                    </label>
                    <label class="flex items-center gap-2">
                        <input type="checkbox" name="child_friendly" value="1" {{ old('child_friendly') ? 'checked' : '' }} class="rounded text-primary focus:ring-primary">
                        <span>Ramah Anak</span>
                    </label>
                    <label class="flex items-center gap-2">
                        <input type="checkbox" name="pet_friendly" value="1" {{ old('pet_friendly') ? 'checked' : '' }} class="rounded text-primary focus:ring-primary">
                        <span>Ramah Hewan Lain</span>
                    </label>
                </div>
            </div>

            <!-- Status & Badge -->
            <div class="border-b border-outline-variant/20 pb-6">
                <h3 class="font-headline-md text-headline-md text-on-surface mb-4 flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary">label</span>
                    Status & Penanda
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="text-label-md text-on-surface-variant block mb-1">Status Adopsi <span class="text-error">*</span></label>
                        <select name="status" required class="w-full rounded-xl border-2 border-surface-container-highest focus:border-primary focus:ring-0 p-3">
                            <option value="available" {{ old('status') == 'available' ? 'selected' : '' }}>Tersedia (Available)</option>
                            <option value="pending" {{ old('status') == 'pending' ? 'selected' : '' }}>Dalam Proses (Pending)</option>
                            <option value="adopted" {{ old('status') == 'adopted' ? 'selected' : '' }}>Teradopsi (Adopted)</option>
                        </select>
                        @error('status') <p class="text-error text-label-sm mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="text-label-md text-on-surface-variant block mb-1">Badge <span class="text-error">*</span></label>
                        <select name="badge" required class="w-full rounded-xl border-2 border-surface-container-highest focus:border-primary focus:ring-0 p-3">
                            <option value="none" {{ old('badge') == 'none' ? 'selected' : '' }}>Tidak Ada</option>
                            <option value="new_arrival" {{ old('badge') == 'new_arrival' ? 'selected' : '' }}>New Arrival</option>
                            <option value="urgent" {{ old('badge') == 'urgent' ? 'selected' : '' }}>Urgent</option>
                        </select>
                        @error('badge') <p class="text-error text-label-sm mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            <!-- Location & Shelter -->
            <div class="border-b border-outline-variant/20 pb-6">
                <h3 class="font-headline-md text-headline-md text-on-surface mb-4 flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary">location_on</span>
                    Lokasi & Shelter
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="text-label-md text-on-surface-variant block mb-1">Lokasi (Kota, opsional)</label>
                        <input type="text" name="location" value="{{ old('location') }}" class="w-full rounded-xl border-2 border-surface-container-highest focus:border-primary focus:ring-0 p-3" placeholder="Contoh: Jakarta Selatan">
                    </div>
                    <div>
                        <label class="text-label-md text-on-surface-variant block mb-1">Nama Shelter (opsional)</label>
                        <input type="text" name="shelter_name" value="{{ old('shelter_name') }}" class="w-full rounded-xl border-2 border-surface-container-highest focus:border-primary focus:ring-0 p-3">
                    </div>
                </div>
            </div>

            <!-- Images Upload -->
            <div class="pb-6">
                <h3 class="font-headline-md text-headline-md text-on-surface mb-4 flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary">photo_camera</span>
                    Foto Hewan
                </h3>
                <div>
                    <label class="text-label-md text-on-surface-variant block mb-1">Upload Foto (maksimal 5, gambar pertama akan menjadi cover)</label>
                    <input type="file" name="images[]" accept="image/*" multiple class="w-full rounded-xl border-2 border-surface-container-highest focus:border-primary focus:ring-0 p-3 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:bg-primary-container/20 file:text-primary hover:file:bg-primary-container/30">
                    @error('images.*') <p class="text-error text-label-sm mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <!-- Submit Buttons -->
            <div class="flex justify-end gap-3 pt-4">
                <a href="{{ route('admin.animals.index') }}" class="px-6 py-3 rounded-full border-2 border-outline-variant text-on-surface-variant font-label-md hover:bg-surface-container transition">Batal</a>
                <button type="submit" class="px-8 py-3 rounded-full bg-primary text-on-primary font-bold shadow-md hover:shadow-lg transition">Simpan Hewan</button>
            </div>
        </form>
    </div>
</div>
@endsection