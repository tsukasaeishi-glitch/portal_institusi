<footer id="sistem-informasi" class="bg-light-primary text-light-on-primary border-t-4 border-gold-accent">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-page-margin py-12 lg:py-section grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-gutter-xl">
        <div class="lg:col-span-4 flex flex-col gap-gutter-md">
            <div class="flex items-center gap-gutter-md">
                <svg width="36" height="36" viewBox="0 0 42 42" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" class="shrink-0">
                    <path d="M21 2L38 8V20C38 30.2 30.7 37.8 21 40C11.3 37.8 4 30.2 4 20V8L21 2Z" fill="#0F294A" stroke="#D4A017" stroke-width="2"></path>
                    <path d="M13 15H29V18H22.5V30H19.5V18H13V15Z" fill="#FFFFFF"></path>
                    <circle cx="21" cy="11" r="2.2" fill="#D4A017"></circle>
                </svg>
                <span class="font-headline text-title-lg text-light-on-primary">Institut Negeri Grifin</span>
            </div>
            <p class="font-body text-body-sm text-light-on-primary-container leading-relaxed">
                Jl. Cendekia Raya No. 88, Kota Grifin 40132<br>
                Telp: (022) 701-8890 • Email: humas@grifin.ac.id
            </p>
        </div>

        <div class="lg:col-span-3 flex flex-col gap-gutter-sm">
            <h3 class="font-title text-title-md text-gold-accent">Sistem Informasi</h3>
            <ul class="flex flex-col gap-gutter-xs">
                <li><a href="#sistem-informasi" class="font-body text-body-sm text-light-on-primary-container hover:text-light-on-primary transition-colors duration-state-change">SIAKAD (Sistem Akademik)</a></li>
                <li><a href="#sistem-informasi" class="font-body text-body-sm text-light-on-primary-container hover:text-light-on-primary transition-colors duration-state-change">E-Learning Grifin (LMS)</a></li>
                <li><a href="#sistem-informasi" class="font-body text-body-sm text-light-on-primary-container hover:text-light-on-primary transition-colors duration-state-change">SIMPEG Kepegawaian</a></li>
                <li><a href="#sistem-informasi" class="font-body text-body-sm text-light-on-primary-container hover:text-light-on-primary transition-colors duration-state-change">Repositori Karya Ilmiah</a></li>
                <li><a href="#sistem-informasi" class="font-body text-body-sm text-light-on-primary-container hover:text-light-on-primary transition-colors duration-state-change">Portal PMB Online</a></li>
            </ul>
        </div>

        <div class="lg:col-span-3 flex flex-col gap-gutter-sm">
            <h3 class="font-title text-title-md text-gold-accent">Tautan Cepat</h3>
            <ul class="flex flex-col gap-gutter-xs">
                <li><a href="{{ route('portal.home') }}" class="font-body text-body-sm text-light-on-primary-container hover:text-light-on-primary transition-colors duration-state-change">Beranda Portal</a></li>
                <li><a href="{{ route('portal.profile') }}" class="font-body text-body-sm text-light-on-primary-container hover:text-light-on-primary transition-colors duration-state-change">Profil &amp; Visi-Misi</a></li>
                <li><a href="{{ route('portal.programs') }}" class="font-body text-body-sm text-light-on-primary-container hover:text-light-on-primary transition-colors duration-state-change">Daftar Program Studi</a></li>
                <li><a href="{{ route('portal.facilities') }}" class="font-body text-body-sm text-light-on-primary-container hover:text-light-on-primary transition-colors duration-state-change">Fasilitas Kampus</a></li>
                <li><a href="{{ route('portal.news.index') }}" class="font-body text-body-sm text-light-on-primary-container hover:text-light-on-primary transition-colors duration-state-change">Arsip Berita &amp; Pengumuman</a></li>
            </ul>
        </div>

        <div class="lg:col-span-2 flex flex-col gap-gutter-sm">
            <h3 class="font-title text-title-md text-gold-accent">Jam Layanan</h3>
            <p class="font-body text-body-sm text-light-on-primary-container">
                Senin – Jumat<br>
                08.00 – 16.00 WIB
            </p>
        </div>
    </div>

    <div class="border-t border-light-primary-container">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-page-margin py-4 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-2">
            <span class="font-body text-body-sm text-light-on-primary-container">© 2026 Institut Negeri Grifin. Hak Cipta Dilindungi.</span>
            <span class="font-mono text-mono-md text-light-on-primary-container">Portal Akademik v2.4</span>
        </div>
    </div>
</footer>
