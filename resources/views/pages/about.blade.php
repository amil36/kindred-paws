@extends('layouts.app')

@section('title', 'Tentang Kami - Kindred Paws')

@section('content')
<!-- Hero Section -->
<section class="relative h-[614px] flex items-center justify-center overflow-hidden">
    <div class="absolute inset-0 z-0">
        <img class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuB-1t1a5i-ZPgasf1Li3IUMfibJTD46iA5EHjMpheXPFSRYsLtE9_S1otapAggWrNlCeF8lO0DrblUg5lW2zy1iAZMWq4RRclajNhpWoWkpTP7TYq73u228q0dVCcUxyx0HV4Q1zRjSD54yuGobhSm1yHIh-L4wyJGfcpAhI_gHtQ9C3qeTgl0F6Ab-fGwBAA7y-0avFgRiQX1YBp5-OOQGgwrorrqAm6xOdyPa-15nNf7PtUKFC04kmBrAfuCx3h0osNvMWxqzKkk" alt="Hand holding dog paw">
        <div class="absolute inset-0 bg-gradient-to-r from-background/80 to-transparent"></div>
    </div>
    <div class="relative z-10 text-center px-margin-mobile md:px-margin-desktop max-w-4xl">
        <h1 class="font-headline-xl text-headline-xl text-primary mb-stack-sm">Tentang Kindred Paws</h1>
        <p class="font-body-lg text-body-lg text-on-surface-variant">Menghubungkan hati yang tulus dengan kaki-kaki mungil yang membutuhkan rumah selamanya.</p>
    </div>
</section>

<!-- Mission & Vision -->
<section class="py-stack-lg px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto">
    <div class="grid md:grid-cols-2 gap-stack-lg items-center">
        <div class="space-y-stack-md">
            <div class="inline-block px-4 py-1 rounded-full bg-secondary-container text-on-secondary-container font-label-sm uppercase tracking-wider">Misi Kami</div>
            <h2 class="font-headline-lg text-headline-lg text-on-background">Membangun Jembatan Menuju Kasih Sayang</h2>
            <p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
                Kami berkomitmen untuk memastikan setiap hewan peliharaan menemukan tempat berteduh yang penuh kasih. Kami bukan sekadar platform adopsi; kami adalah perpanjangan tangan bagi mereka yang tidak bisa berbicara, memfasilitasi proses yang transparan, aman, dan penuh kegembiraan bagi hewan maupun pemilik barunya.
            </p>
            <div class="flex gap-stack-sm pt-4">
                <span class="material-symbols-outlined text-primary" style="font-variation-settings: 'FILL' 1;">check_circle</span>
                <p class="font-label-md text-on-surface">Proses Seleksi Transparan</p>
            </div>
            <div class="flex gap-stack-sm">
                <span class="material-symbols-outlined text-primary" style="font-variation-settings: 'FILL' 1;">check_circle</span>
                <p class="font-label-md text-on-surface">Dukungan Pasca-Adopsi</p>
            </div>
        </div>
        <div class="relative rounded-3xl overflow-hidden shadow-[0_30px_60px_-15px_rgba(244,162,97,0.15)] squishy-element">
            <img class="w-full aspect-[4/3] object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCkq1kuFxhv3lOGWVahWY4NT71frYqCV4OMMFOv1d7NDcfRpU_MeRtc-RUcFgIoaSOpIR7Zb3YVwO0cfC_Vy8HeCAbRZWD5s9N8HODhUNJO0tu8O26TRPWoo1vJLWlm_h3MdRHKUb5UlseRvZ2aMV8H1FRDOhPF6Q4VVyusXrT7513Mn_UayepG-6VIS5-fvFK0VtrEPwSiYRW3xT9iJFOVA9dqtjEi7LU96t9IVUYiE9bkxHiPy4goTZ5rZqo4rX6ivNBZ5UFxDhg" alt="Happy rescue dogs playing">
        </div>
    </div>
</section>

<!-- Our Story Timeline -->
<section class="bg-surface-container-low py-stack-lg">
    <div class="px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto text-center mb-stack-lg">
        <h2 class="font-headline-lg text-headline-lg text-on-background">Perjalanan Kami</h2>
        <div class="w-20 h-1 bg-primary-container mx-auto mt-4 rounded-full"></div>
    </div>
    <div class="px-margin-mobile md:px-margin-desktop max-w-4xl mx-auto space-y-stack-lg relative before:content-[''] before:absolute before:left-4 md:before:left-1/2 before:w-0.5 before:h-full before:bg-outline-variant">
        <!-- Point 1 -->
        <div class="relative flex flex-col md:flex-row md:justify-between items-center w-full">
            <div class="md:w-[45%] bg-surface-container-lowest p-stack-md rounded-2xl shadow-sm mb-8 md:mb-0">
                <span class="text-primary font-bold">2018</span>
                <h3 class="font-headline-md text-headline-md mt-2">Awal Mula</h3>
                <p class="text-body-md text-on-surface-variant">Kindred Paws bermula dari sebuah garasi kecil dengan mimpi besar untuk mengurangi jumlah hewan terlantar di Jakarta.</p>
            </div>
            <div class="absolute left-4 md:left-1/2 -translate-x-1/2 w-8 h-8 rounded-full bg-primary flex items-center justify-center text-on-primary">
                <span class="material-symbols-outlined text-sm">pets</span>
            </div>
            <div class="md:w-[45%]"></div>
        </div>
        <!-- Point 2 -->
        <div class="relative flex flex-col md:flex-row-reverse md:justify-between items-center w-full">
            <div class="md:w-[45%] bg-surface-container-lowest p-stack-md rounded-2xl shadow-sm mb-8 md:mb-0">
                <span class="text-primary font-bold">2021</span>
                <h3 class="font-headline-md text-headline-md mt-2">Transformasi Digital</h3>
                <p class="text-body-md text-on-surface-variant">Kami meluncurkan platform digital pertama kami untuk menjangkau lebih banyak calon pengadopsi di seluruh Indonesia.</p>
            </div>
            <div class="absolute left-4 md:left-1/2 -translate-x-1/2 w-8 h-8 rounded-full bg-primary flex items-center justify-center text-on-primary">
                <span class="material-symbols-outlined text-sm">devices</span>
            </div>
            <div class="md:w-[45%]"></div>
        </div>
    </div>
</section>

<!-- Our Values -->
<section class="py-stack-lg px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto">
    <div class="text-center mb-stack-lg">
        <h2 class="font-headline-lg text-headline-lg text-on-background">Nilai-Nilai Kami</h2>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter">
        <div class="bg-surface-container-lowest p-8 rounded-[2rem] text-center shadow-[0_20px_40px_rgba(244,162,97,0.05)] hover:shadow-[0_20px_40px_rgba(244,162,97,0.12)] transition-shadow">
            <div class="w-16 h-16 bg-primary-fixed rounded-2xl flex items-center justify-center mx-auto mb-stack-md">
                <span class="material-symbols-outlined text-on-primary-fixed text-4xl" style="font-variation-settings: 'FILL' 1;">volunteer_activism</span>
            </div>
            <h3 class="font-headline-md text-headline-md mb-2">Compassion</h3>
            <p class="text-body-md text-on-surface-variant">Kasih sayang adalah inti dari setiap keputusan yang kami ambil untuk kesejahteraan hewan.</p>
        </div>
        <div class="bg-surface-container-lowest p-8 rounded-[2rem] text-center shadow-[0_20px_40px_rgba(244,162,97,0.05)] hover:shadow-[0_20px_40px_rgba(244,162,97,0.12)] transition-shadow border-2 border-primary-container/20">
            <div class="w-16 h-16 bg-secondary-fixed rounded-2xl flex items-center justify-center mx-auto mb-stack-md">
                <span class="material-symbols-outlined text-on-secondary-fixed text-4xl" style="font-variation-settings: 'FILL' 1;">verified</span>
            </div>
            <h3 class="font-headline-md text-headline-md mb-2">Integrity</h3>
            <p class="text-body-md text-on-surface-variant">Transparansi dalam setiap proses adopsi untuk membangun kepercayaan jangka panjang.</p>
        </div>
        <div class="bg-surface-container-lowest p-8 rounded-[2rem] text-center shadow-[0_20px_40px_rgba(244,162,97,0.05)] hover:shadow-[0_20px_40px_rgba(244,162,97,0.12)] transition-shadow">
            <div class="w-16 h-16 bg-tertiary-fixed rounded-2xl flex items-center justify-center mx-auto mb-stack-md">
                <span class="material-symbols-outlined text-on-tertiary-fixed text-4xl" style="font-variation-settings: 'FILL' 1;">groups</span>
            </div>
            <h3 class="font-headline-md text-headline-md mb-2">Community</h3>
            <p class="text-body-md text-on-surface-variant">Kami percaya bahwa kolaborasi komunitas adalah kunci utama perubahan yang berkelanjutan.</p>
        </div>
    </div>
</section>

<!-- Meet the Team -->
<section class="bg-surface-container py-stack-lg">
    <div class="px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto">
        <div class="flex flex-col md:flex-row justify-between items-end mb-stack-lg gap-4">
            <div class="max-w-xl">
                <h2 class="font-headline-lg text-headline-lg text-on-background">Tim di Balik Layar</h2>
                <p class="text-body-md text-on-surface-variant mt-2">Sekelompok pecinta hewan yang mendedikasikan waktu mereka untuk setiap nyawa yang berharga.</p>
            </div>
            <a href="#" class="border-2 border-primary text-primary px-8 py-3 rounded-full font-label-md hover:bg-primary hover:text-on-primary transition-all">Jadilah Volunteer</a>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter">
            <!-- Team Member 1 -->
            <div class="group">
                <div class="aspect-[3/4] rounded-2xl overflow-hidden mb-4 relative shadow-md">
                    <img class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCoquToAplEH8u2adNawThAt2EW2VDM_H-Hhoj8caJvhHcmSm4W4GzWu-d1kpyI0TV1xAGw8I2Zjp_CO6B24oJlnBgyKfW3xq5rTrPzrZqXY280iliugV2GRzoeVnxOhRriP6h4egB5vLg4ewK_m_VACYm9WoLfNayikGCDKxHyCs0EF0JQTIX_bhRGipSALxPQo9kt3V8m3mosCDp1KljLgry2ynaMKqf6indZ_SeVtpeCV6I7DDz73RYa9MlWflV6etlNZzZYLc8" alt="Saraswati Putri">
                </div>
                <h4 class="font-headline-md text-headline-md">Saraswati Putri</h4>
                <p class="text-label-md text-primary">Founder &amp; Director</p>
            </div>
            <!-- Team Member 2 -->
            <div class="group">
                <div class="aspect-[3/4] rounded-2xl overflow-hidden mb-4 relative shadow-md">
                    <img class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCmnvLhknDQtdnDwU14hDDZf7DP-uE8lyYLxXEVCuHzjWxPEAiHvmwSUFCDZiincb62ajI7prTMpm5V0PrqyYMTadskkF_NpKHQ1CtX0HsbEeZ6uNoY7_0IaPNSwaAhelRHSeaTLUC6N0EGoV6vgGXhleHxUONbVo7zCYko11WAkhwMqBitD72RTRoezViQuXp1NPL2Ubk1BEwfj-pgvfPzudVTRpM4vziKhsYOswn-5o4NbR4Tu2eW4pblIyybmJuK_GSA29NdGvI" alt="Budi Santoso">
                </div>
                <h4 class="font-headline-md text-headline-md">Budi Santoso</h4>
                <p class="text-label-md text-primary">Shelter Manager</p>
            </div>
            <!-- Team Member 3 -->
            <div class="group">
                <div class="aspect-[3/4] rounded-2xl overflow-hidden mb-4 relative shadow-md">
                    <img class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAYTqwa7Jiic2yDlmmcy9rzB-5IDF05ACALzjJHyQsrg7-NUSNm4A2cN0l9rdNdHst_WYaimQzkgbvMH4semI42p6BY3sUSGkSe4WztTceoVw4INA5ChOpVR-QIlbR-ZbtsZXb10kVrb8fhkUWkkzp1shMmXZ4j5QIknNSdLMTqLYpO8YVjliqLJm9t8kxoS1aXz4MhRab8WlMqarJMjuw0PK4rHFIY-7YwRw9Rz4oDZBICqOxNyBf-u69t_OEBPFeLTnPZNt8mQE8" alt="drh. Anita Wijaya">
                </div>
                <h4 class="font-headline-md text-headline-md">drh. Anita Wijaya</h4>
                <p class="text-label-md text-primary">Lead Veterinarian</p>
            </div>
            <!-- Team Member 4 -->
            <div class="group">
                <div class="aspect-[3/4] rounded-2xl overflow-hidden mb-4 relative shadow-md">
                    <img class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500" src="https://lh3.googleusercontent.com/aida-public/AB6AXuD-ye4ggXTIuiI9BWiKk8XwansSqv_xISN6xJ9KxtTIszJdPmXMp7BUHyFPHN982wMOL4kv-FO0Vd1sGnsDaSSLnoC1vUcs3D2k7MXNbEXzcAyIl6Ff-5zDqKcm_FUXaU2fa7eTuOedRf4VPSKl5KLgqzR4tKPucn8H4S_Odd-BYjJVy3agF2weK1y53huCxG-yc2cqsNKEkbe-4zlkWIlH0WQ7r9t-sLBn6aCKRSbk_nA38Nln6zroKvVTs1bJdh5RV4w3AYyT4Dk" alt="Rizky Ramadhan">
                </div>
                <h4 class="font-headline-md text-headline-md">Rizky Ramadhan</h4>
                <p class="text-label-md text-primary">Volunteer Coordinator</p>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="py-stack-lg px-margin-mobile md:px-margin-desktop max-w-3xl mx-auto">
    <div class="text-center mb-stack-lg">
        <h2 class="font-headline-lg text-headline-lg text-on-background">Pertanyaan Sering Diajukan</h2>
    </div>
    <div class="space-y-stack-sm">
        <details class="group bg-surface-container-low rounded-2xl p-6 open:bg-surface-container-lowest transition-colors cursor-pointer">
            <summary class="flex justify-between items-center font-label-md list-none">
                Bagaimana proses adopsi di Kindred Paws?
                <span class="material-symbols-outlined group-open:rotate-180 transition-transform">expand_more</span>
            </summary>
            <p class="mt-4 text-body-md text-on-surface-variant leading-relaxed">
                Proses dimulai dengan pengisian formulir minat adopsi, diikuti dengan wawancara singkat, kunjungan rumah (home visit), dan masa percobaan (trial) selama 7 hari sebelum adopsi diresmikan.
            </p>
        </details>
        <details class="group bg-surface-container-low rounded-2xl p-6 open:bg-surface-container-lowest transition-colors cursor-pointer">
            <summary class="flex justify-between items-center font-label-md list-none">
                Apakah ada biaya adopsi?
                <span class="material-symbols-outlined group-open:rotate-180 transition-transform">expand_more</span>
            </summary>
            <p class="mt-4 text-body-md text-on-surface-variant leading-relaxed">
                Kami tidak mengenakan biaya untuk "membeli" hewan. Namun, kami meminta donasi sukarela untuk membantu menutup biaya vaksinasi, sterilisasi, dan perawatan hewan lainnya di shelter.
            </p>
        </details>
        <details class="group bg-surface-container-low rounded-2xl p-6 open:bg-surface-container-lowest transition-colors cursor-pointer">
            <summary class="flex justify-between items-center font-label-md list-none">
                Dapatkah saya menjadi foster parent?
                <span class="material-symbols-outlined group-open:rotate-180 transition-transform">expand_more</span>
            </summary>
            <p class="mt-4 text-body-md text-on-surface-variant leading-relaxed">
                Tentu! Kami selalu membutuhkan orang-orang baik untuk menyediakan rumah sementara bagi hewan yang membutuhkan sosialisasi atau perawatan khusus sebelum diadopsi.
            </p>
        </details>
    </div>
</section>

<!-- CTA Section -->
<section class="py-stack-lg px-margin-mobile md:px-margin-desktop">
    <div class="max-w-container-max mx-auto bg-primary text-on-primary rounded-[3rem] p-12 text-center relative overflow-hidden">
        <div class="absolute top-0 right-0 w-64 h-64 bg-primary-container/20 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2"></div>
        <div class="absolute bottom-0 left-0 w-64 h-64 bg-secondary-container/20 rounded-full blur-3xl translate-y-1/2 -translate-x-1/2"></div>
        <h2 class="font-headline-xl text-headline-xl mb-stack-sm relative z-10">Bantu Kami Mengubah Nasib Mereka</h2>
        <p class="font-body-lg text-body-lg mb-stack-lg max-w-2xl mx-auto opacity-90 relative z-10">Setiap tangan yang membantu, setiap donasi yang diberikan, membawa mereka selangkah lebih dekat ke rumah impian.</p>
        <div class="flex flex-col sm:flex-row gap-gutter justify-center relative z-10">
            <a href="#" class="bg-surface-container-lowest text-primary px-10 py-4 rounded-full font-headline-md shadow-lg hover:scale-105 transition-transform active:scale-95">Bergabunglah dengan Kami</a>
            <a href="#" class="bg-primary-container text-on-primary-container px-10 py-4 rounded-full font-headline-md shadow-lg hover:scale-105 transition-transform active:scale-95">Donasi Sekarang</a>
        </div>
    </div>
</section>
@endsection

@push('styles')
<style>
    .material-symbols-outlined {
        font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
    }
    .squishy-element {
        transition: transform 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }
    .squishy-element:hover {
        transform: scale(1.03);
    }
    /* Timeline responsive line fix */
    @media (max-width: 768px) {
        .before\:content-\[\'\'\]::before {
            left: 1rem;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    // FAQ: allow only one open at a time
    document.querySelectorAll('details').forEach((el) => {
        el.addEventListener('toggle', (e) => {
            if (el.open) {
                document.querySelectorAll('details').forEach((other) => {
                    if (other !== el) other.removeAttribute('open');
                });
            }
        });
    });

    // Parallax effect on hero image
    window.addEventListener('scroll', () => {
        const scrolled = window.pageYOffset;
        const heroImg = document.querySelector('section.relative img');
        if (heroImg) {
            heroImg.style.transform = `translateY(${scrolled * 0.3}px)`;
        }
    });
</script>
@endpush