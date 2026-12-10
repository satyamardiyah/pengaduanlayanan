<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use App\Models\WebsiteContent;
use App\Models\WebsiteBanner;

class HomeController extends Controller
{
    public function index()
    {
        $total = Pengaduan::count();
        $baru = Pengaduan::forWorkflowStatus('baru')->count();
        $diproses = Pengaduan::forWorkflowStatus('diproses')->count();
        $selesai = Pengaduan::forWorkflowStatus('selesai')->count();

        $defaults = [
            'hero_title' => ['Judul utama', 'beranda', 'text', 'Selamat Datang di'],
            'hero_highlight' => ['Nama singkatan', 'beranda', 'text', 'BPMSPH'],
            'hero_description' => ['Deskripsi utama', 'beranda', 'textarea', 'Kami berkomitmen menjaga mutu dan keamanan produk hewan melalui layanan pengujian dan sertifikasi yang profesional. Temukan informasi layanan publik BPMSPH di sini.'],
            'hero_button' => ['Teks tombol utama', 'beranda', 'text', 'Kenali Layanan'],
            'services_label' => ['Label bagian layanan', 'beranda', 'text', 'LAYANAN PUBLIK'],
            'services_title' => ['Judul bagian layanan', 'beranda', 'text', 'Mengenal Layanan Kami'],
            'services_description' => ['Deskripsi bagian layanan', 'beranda', 'textarea', 'Layanan yang mendukung pelayanan publik yang terbuka dan berintegritas.'],
            'complaint_title' => ['Judul Pengaduan', 'beranda', 'text', 'Pengaduan Layanan'],
            'complaint_description' => ['Deskripsi Pengaduan', 'beranda', 'textarea', 'Pengaduan Layanan merupakan sarana bagi masyarakat untuk menyampaikan kritik, saran, maupun keluhan terkait pelayanan BPMSPH. Setiap pengaduan menjadi bahan evaluasi untuk meningkatkan kualitas pelayanan publik.'],
            'complaint_button' => ['Tombol Pengaduan', 'beranda', 'text', 'Sampaikan Pengaduan'],
            'pakta_title' => ['Judul Pakta Integritas', 'beranda', 'text', 'Pakta Integritas'],
            'pakta_description' => ['Deskripsi Pakta Integritas', 'beranda', 'textarea', 'Pakta Integritas merupakan komitmen untuk menjunjung tinggi integritas, kejujuran, tanggung jawab, dan transparansi dalam pelaksanaan tugas serta penyelenggaraan pelayanan di lingkungan BPMSPH.'],
            'pakta_button' => ['Tombol Pakta Integritas', 'beranda', 'text', 'Akses Pakta Integritas'],
            'about_label' => ['Label Tentang Kami', 'beranda', 'text', 'TENTANG KAMI'],
            'about_title' => ['Judul Tentang Kami', 'beranda', 'text', 'Balai Pengujian Mutu dan Sertifikasi Produk Hewan'],
            'about_description' => ['Deskripsi Tentang Kami', 'beranda', 'textarea', 'BPMSPH merupakan Unit Pelaksana Teknis di bawah Direktorat Jenderal Peternakan dan Kesehatan Hewan, Kementerian Pertanian. BPMSPH melaksanakan pengujian dan sertifikasi untuk mendukung mutu serta keamanan produk hewan.'],
        ];

        foreach ($defaults as $key => [$label, $group, $type, $value]) {
            WebsiteContent::firstOrCreate(
                ['key' => $key],
                compact('label', 'group', 'type', 'value')
            );
        }

        $websiteContents = WebsiteContent::pluck('value', 'key');

        $banners = WebsiteBanner::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->filter(fn (WebsiteBanner $banner) => filled($banner->image))
            ->values();

        return view('welcome', compact(
    'total',
    'baru',
    'diproses',
    'selesai',
    'websiteContents',
    'banners'
        ));
    }

    public function contact()
{
    $defaults = [
        'contact_title' => [
            'Judul halaman kontak',
            'kontak',
            'text',
            'Kontak BPMSPH'
        ],
        'contact_description' => [
            'Deskripsi halaman kontak',
            'kontak',
            'textarea',
            'Informasi kontak Balai Pengujian Mutu dan Sertifikasi Produk Hewan.'
        ],
        'contact_address' => [
            'Alamat',
            'kontak',
            'textarea',
            "Balai Pengujian Mutu dan Sertifikasi Produk Hewan\nJl. Pemuda No. 29A, Tanah Sareal, Kota Bogor,\nJawa Barat 16161"
        ],
        'contact_phone' => [
            'Nomor telepon',
            'kontak',
            'text',
            '(0251) 8338902'
        ],
        'contact_email' => [
            'Email',
            'kontak',
            'text',
            'bpmsph@pertanian.go.id'
        ],
    ];

    foreach ($defaults as $key => [$label, $group, $type, $value]) {
        WebsiteContent::firstOrCreate(
            ['key' => $key],
            compact('label', 'group', 'type', 'value')
        );
    }

    $websiteContents = WebsiteContent::pluck('value', 'key');

    return view('kontak', compact('websiteContents'));
}
}
