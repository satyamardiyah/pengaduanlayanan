@extends('layouts.home')

@section('title', 'Beranda | BPMSPH')

@section('content')

<div class="home-page">

    <section class="home-hero">
        
<div class="hero-content">
    @forelse ($banners as $index => $banner)
        <div class="home-hero-text-slide {{ $index === 0 ? 'is-active' : '' }}">
<h1>
    {{ $websiteContents->get('hero_title', 'Selamat Datang di') }}
    <span>{{ $websiteContents->get('hero_highlight', 'BPMSPH') }}</span>
</h1>

            <p>
                {{ $websiteContents->get('hero_description') }}
            </p>

            <div class="hero-actions">
                <a href="#layanan" class="home-btn-primary">
                    {{ $websiteContents->get('hero_button', 'Kenali Layanan') }}
                    <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    @empty
        <div class="home-hero-text-slide is-active">
            <h1>
                {{ $websiteContents->get('hero_title', 'Selamat Datang di') }}
                <span>{{ $websiteContents->get('hero_highlight', 'BPMSPH') }}</span>
            </h1>

            <p>{{ $websiteContents->get('hero_description') }}</p>

            <div class="hero-actions">
                <a href="#layanan" class="home-btn-primary">
                    {{ $websiteContents->get('hero_button', 'Kenali Layanan') }}
                    <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    @endforelse
</div>


        <div class="home-hero-photo" data-banner-slider="true">
    @forelse ($banners as $index => $banner)
        @php
            $imageUrl = str_starts_with($banner->image, 'img/')
                ? asset($banner->image)
                : \Illuminate\Support\Facades\Storage::disk('public')->url($banner->image);
        @endphp

        <div class="home-hero-slide {{ $index === 0 ? 'is-active' : '' }}"
             aria-hidden="{{ $index === 0 ? 'false' : 'true' }}">
            <img src="{{ $imageUrl }}"
                 alt="{{ $banner->alt_text ?: 'Banner BPMSPH' }}">
        </div>
    @empty
        <div class="home-hero-slide is-active" aria-hidden="false">
            <img src="{{ asset('img/home-hero.jpg') }}"
                 alt="Gedung BPMSPH">
        </div>
    @endforelse
</div>

@if ($banners->count() > 1)
    <div class="home-hero-controls">
        <button type="button" class="home-hero-arrow home-hero-prev"
                aria-label="Banner sebelumnya">
            <i class="bi bi-chevron-left"></i>
        </button>

        <button type="button" class="home-hero-arrow home-hero-next"
                aria-label="Banner berikutnya">
            <i class="bi bi-chevron-right"></i>
        </button>

        <div class="home-hero-dots">
            @foreach ($banners as $index => $banner)
                <button type="button"
                        class="home-hero-dot {{ $index === 0 ? 'is-active' : '' }}"
                        aria-label="Tampilkan banner {{ $index + 1 }}"
                        data-slide-to="{{ $index }}">
                </button>
            @endforeach
        </div>
    </div>
    <script>
document.addEventListener('DOMContentLoaded', function () {
    const hero = document.querySelector('.home-hero');
    const slider = document.querySelector('.home-hero-photo[data-banner-slider="true"]');

    if (!hero || !slider) return;

    const slides = Array.from(slider.querySelectorAll('.home-hero-slide'));
    const textSlides = Array.from(
    document.querySelectorAll('.home-hero-text-slide')
);
    const dots = Array.from(hero.querySelectorAll('.home-hero-dot'));
    const prev = hero.querySelector('.home-hero-prev');
    const next = hero.querySelector('.home-hero-next');

    if (slides.length <= 1) return;

    let current = 0;
    let timer;
function showSlide(index) {
    current = (index + slides.length) % slides.length;

    slides.forEach((slide, i) => {
        slide.classList.toggle('is-active', i === current);
        slide.setAttribute('aria-hidden', i === current ? 'false' : 'true');
    });

    textSlides.forEach((slide, i) => {
        slide.classList.toggle('is-active', i === current);
    });

    dots.forEach((dot, i) => {
        dot.classList.toggle('is-active', i === current);
    });
}

    function startTimer() {
        clearInterval(timer);
        timer = setInterval(() => showSlide(current + 1), 5000);
    }

    prev?.addEventListener('click', function () {
        showSlide(current - 1);
        startTimer();
    });

    next?.addEventListener('click', function () {
        showSlide(current + 1);
        startTimer();
    });

    dots.forEach((dot) => {
        dot.addEventListener('click', function () {
            showSlide(Number(dot.dataset.slideTo));
            startTimer();
        });
    });

    slider.addEventListener('mouseenter', () => clearInterval(timer));
    slider.addEventListener('mouseleave', startTimer);

    startTimer();
});
</script>
@endif
    </section>

    <section class="home-explanation" id="layanan">
            <span class="home-eyebrow">{{ $websiteContents->get('services_label', 'LAYANAN PUBLIK') }}</span>
            <h2>{{ $websiteContents->get('services_title', 'Mengenal Layanan Kami') }}</h2>
            <p>{{ $websiteContents->get('services_description') }}</p>

        <div class="explanation-grid">
                        <article class="explanation-item explanation-item--pakta" id="layanan-pakta">
                <div class="explanation-item-heading">
                    <span class="explanation-item-icon" aria-hidden="true">
                        <i class="bi bi-file-earmark-check"></i>
                    </span>
                    <h3>{{ $websiteContents->get('pakta_title', 'Pakta Integritas') }}</h3>
                </div>
                <p>{{ $websiteContents->get('pakta_description') }}</p>
                <a class="explanation-item-cta" href="{{ route('pakta.form') }}">
                    {{ $websiteContents->get('pakta_button', 'Akses Pakta Integritas') }}
                    <i class="bi bi-arrow-right" aria-hidden="true"></i>
                </a>
            </article>
            <article class="explanation-item explanation-item--pengaduan" id="layanan-pengaduan">
                <div class="explanation-item-heading">
                    <span class="explanation-item-icon" aria-hidden="true">
                        <i class="bi bi-chat-left-text"></i>
                    </span>
                    <h3>{{ $websiteContents->get('complaint_title', 'Pengaduan Layanan') }}</h3>
                </div>
                <p>{{ $websiteContents->get('complaint_description') }}</p>
                <a class="explanation-item-cta" href="{{ route('pengaduan.index') }}">
                    {{ $websiteContents->get('complaint_button', 'Sampaikan Pengaduan') }}
                    <i class="bi bi-arrow-right" aria-hidden="true"></i>
                </a>
            </article>
        </div>
    </section>

    <section class="home-about">
            <span class="home-eyebrow">{{ $websiteContents->get('about_label', 'TENTANG KAMI') }}</span>
            <h2>{{ $websiteContents->get('about_title', 'Balai Pengujian Mutu dan Sertifikasi Produk Hewan') }}</h2>
            <p>{{ $websiteContents->get('about_description') }}</p>
    </section>

</div>

@endsection
