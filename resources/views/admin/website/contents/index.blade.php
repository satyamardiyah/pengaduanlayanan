@extends('layouts.admin')

@section('title', 'Kelola Konten Website')

@push('styles')
<style>
    .banner-preview-container {
        max-width: 600px;
        position: relative;
    }
    .banner-preview-img {
        width: 100%;
        height: 220px;
        object-fit: cover;
        border-radius: 10px;
        border: 1px solid #dee2e6;
    }
</style>
@endpush

@section('content')
<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <h3 class="fw-bold mb-1">Kelola Konten Website</h3>
            <p class="text-muted mb-0">
                Ubah informasi yang ditampilkan pada halaman publik BPMSPH.
            </p>
        </div>

        <div class="d-flex gap-2 flex-wrap">
            <a href="{{ route('admin.website.services.index') }}"
               class="btn btn-outline-primary">
                <i class="bi bi-list-ul me-1"></i>
                Kelola Layanan Lainnya
            </a>

            <a href="{{ route('home') }}" target="_blank"
               class="btn btn-outline-primary">
                <i class="bi bi-box-arrow-up-right me-1"></i>
                Lihat Website
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert {{ session('success') === 'Tidak ada perubahan yang perlu disimpan.' ? 'alert-danger' : 'alert-success' }}">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali isian berikut:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form id="website-content-form"
          action="{{ route('admin.website.contents.update') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        {{-- BANNER BERANDA --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0">
                    <i class="bi bi-images me-2 text-primary"></i>
                    Banner Beranda
                </h5>
            </div>

            <div class="card-body p-4">
                @if($banner)
                    @php
                        $bannerUrl = str_starts_with($banner->image, 'img/')
                            ? asset($banner->image)
                            : \Illuminate\Support\Facades\Storage::disk('public')->url($banner->image);
                    @endphp

                    <div class="mb-4">
                        <label class="form-label fw-semibold">
                            Preview Banner Saat Ini
                        </label>
                        <div class="banner-preview-container">
                            <img
                                src="{{ $bannerUrl }}"
                                alt="Banner BPMSPH"
                                id="currentBannerPreview"
                                class="banner-preview-img"
                            >
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="banner_image" class="form-label fw-semibold">
                            Ganti Gambar Banner
                        </label>
                        <input
                            type="file"
                            name="banner_image"
                            id="banner_image"
                            class="form-control"
                            accept=".jpg,.jpeg,.png,.webp"
                            onchange="previewImage(this, 'currentBannerPreview')"
                        >
                        <small class="text-muted">
                            Format JPG, JPEG, PNG, atau WEBP. Maksimal 5 MB.
                            <br>
                            <strong>Ukuran ideal banner beranda: 1920 × 600 piksel (rasio 16:5)</strong>.
                        </small>
                    </div>

                @else
                    <div class="mb-4">
                        <label for="banner_image" class="form-label fw-semibold">
                            Tambah Banner Baru
                        </label>
                        <input
                            type="file"
                            name="banner_image"
                            id="banner_image"
                            class="form-control"
                            accept=".jpg,.jpeg,.png,.webp"
                            onchange="previewImage(this, 'newBannerPreview')"
                        >
                        <div id="newBannerPreviewContainer" class="mt-3" style="display: none;">
                            <label class="form-label fw-semibold">Preview Banner Baru</label>
                            <div class="banner-preview-container">
                                <img id="newBannerPreview" src="" class="banner-preview-img">
                            </div>
                        </div>
                        <small class="text-muted">
                            Format JPG, JPEG, PNG, atau WEBP. Maksimal 5 MB.
                            <br>
                            <strong>Ukuran ideal banner beranda: 1920 × 600 piksel (rasio 16:5)</strong>.
                        </small>
                    </div>

                    <div class="alert alert-warning mb-0" id="noBannerAlert">
                        Belum ada banner. Banner perlu ditambahkan terlebih dahulu.
                    </div>
                @endif
            </div>
        </div>

        {{-- KONTEN WEBSITE --}}
        @forelse($contents as $group => $items)
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="fw-bold mb-0">
                        @switch($group)
                            @case('beranda')
                                Konten Beranda
                                @break
                            @case('kontak')
                                Konten Kontak
                                @break
                            @case('footer')
                                <i class="bi bi-layout-text-window-reverse me-2 text-primary"></i>
                                Pengaturan Footer
                                @break
                            @default
                                {{ str_replace('_', ' ', $group) }}
                        @endswitch
                    </h5>
                </div>

                <div class="card-body p-4">
                    @foreach($items as $item)
                        <div class="mb-4">
                            <label for="content-{{ $item->id }}"
                                   class="form-label fw-semibold">
                                {{ $item->label }}
                            </label>

                            @if($item->type === 'textarea')
                                <textarea
                                    name="contents[{{ $item->id }}]"
                                    id="content-{{ $item->id }}"
                                    class="form-control"
                                    rows="4"
                                >{{ old('contents.'.$item->id, $item->value) }}</textarea>
                            @else
                                <input
                                    type="text"
                                    name="contents[{{ $item->id }}]"
                                    id="content-{{ $item->id }}"
                                    class="form-control"
                                    value="{{ old('contents.'.$item->id, $item->value) }}"
                                >
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @empty
            <div class="alert alert-info">
                Belum ada konten yang terdaftar.
            </div>
        @endforelse

        {{-- SIMPAN --}}
        <div class="d-flex justify-content-end mb-4">
            <button type="submit" class="btn btn-primary px-4">
                <i class="bi bi-save me-1"></i>
                Simpan Perubahan
            </button>
        </div>

    </form>
</div>
@endsection

@push('scripts')
<script>
    function previewImage(input, previewId) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const previewImg = document.getElementById(previewId);
                if (previewImg) {
                    previewImg.src = e.target.result;
                }
                const container = document.getElementById('newBannerPreviewContainer');
                if (container) {
                    container.style.display = 'block';
                }
                const alertBox = document.getElementById('noBannerAlert');
                if (alertBox) {
                    alertBox.style.display = 'none';
                }
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        const fileInput = document.getElementById('banner_image');

        // Handle form submit - validasi bahwa ada data (konten atau banner)
        document.getElementById('website-content-form').addEventListener('submit', function (e) {
            const hasContentChanges = Array.from(document.querySelectorAll('input[name^="contents["], textarea[name^="contents["]'))
                .some(el => el.value !== el.defaultValue);

            const hasBanner = fileInput && fileInput.files.length > 0;

            if (!hasContentChanges && !hasBanner) {
                e.preventDefault();
                alert('Tidak ada perubahan yang perlu disimpan.');
            }
        });
    });
</script>
@endpush
