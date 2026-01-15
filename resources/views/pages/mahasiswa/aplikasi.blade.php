@extends('layouts.app')

@section('title', 'Layanan Fakultas Teknik - E-Office FT')
@section('breadcrumb_active', 'Pilih Aplikasi')

@section('content')
  <div class="flex flex-col h-full overflow-y-auto scrollbar-hide space-y-8">

    {{-- Header Section --}}
    <div class="flex flex-col items-center justify-center text-center space-y-3 py-3 bg-white squircle squircle-md">
      <div class="p-3 bg-primary-50 text-primary-600 squircle squircle-lg shadow-sm mb-2">
        <i class="ti ti-apps text-3xl"></i>
      </div>
      <h1 class="text-2xl md:text-3xl font-bold text-gray-800 tracking-tight">Sistem Informasi Layanan</h1>
      <p class="text-gray-500 max-w-2xl mx-auto text-sm md:text-base">
        Fakultas Teknik Universitas Mulawarman terintegrasi satu pintu. Silakan pilih layanan yang Anda butuhkan di bawah
        ini.
      </p>
    </div>

    {{-- Grid Menu Aplikasi --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-2 gap-6 mx-auto w-full  pb-10">

      {{-- 1. E-SURAT --}}
      <a href="https://e-surat2.ft.unmul.ac.id/" target="_blank"
        class="group relative bg-white border border-gray-100 p-6 squircle squircle-xl shadow-sm hover:shadow-xl hover:shadow-red-500/10 hover:-translate-y-1 transition-all duration-300 overflow-hidden">
        <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
          <i class="ti ti-mail text-9xl text-red-500 transform rotate-12 translate-x-4 -translate-y-4"></i>
        </div>

        <div class="relative z-10 flex items-start gap-5">
          <div
            class="w-14 h-14 bg-red-50 text-red-500 flex items-center justify-center squircle squircle-lg shadow-sm group-hover:scale-110 transition-transform duration-300">
            <i class="ti ti-mail text-2xl"></i>
          </div>
          <div class="flex-1">
            <h3 class="text-lg font-bold text-gray-800 group-hover:text-red-600 transition-colors">E-Surat</h3>
            <p class="text-xs text-gray-500 mt-1 leading-relaxed">Layanan persuratan akademik & administrasi mahasiswa
              secara digital.</p>
            <span class="inline-flex items-center gap-1 mt-3 text-xs font-bold text-red-500">
              Buka Aplikasi <i class="ti ti-arrow-right group-hover:translate-x-1 transition-transform"></i>
            </span>
          </div>
        </div>
      </a>

      {{-- 2. E-ROOM --}}
      <a href="https://e-office.ft.unmul.ac.id/mahasiswa/e-room/index"
        class="group relative bg-white border border-gray-100 p-6 squircle squircle-xl shadow-sm hover:shadow-xl hover:shadow-green-500/10 hover:-translate-y-1 transition-all duration-300 overflow-hidden">
        <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
          <i class="ti ti-presentation text-9xl text-green-500 transform rotate-12 translate-x-4 -translate-y-4"></i>
        </div>

        <div class="relative z-10 flex items-start gap-5">
          <div
            class="w-14 h-14 bg-green-50 text-green-500 flex items-center justify-center squircle squircle-lg shadow-sm group-hover:scale-110 transition-transform duration-300">
            <i class="ti ti-presentation text-2xl"></i>
          </div>
          <div class="flex-1">
            <h3 class="text-lg font-bold text-gray-800 group-hover:text-green-600 transition-colors">E-Room</h3>
            <p class="text-xs text-gray-500 mt-1 leading-relaxed">Peminjaman ruang kelas & laboratorium untuk kegiatan
              akademik.</p>
            <span class="inline-flex items-center gap-1 mt-3 text-xs font-bold text-green-500">
              Buka Aplikasi <i class="ti ti-arrow-right group-hover:translate-x-1 transition-transform"></i>
            </span>
          </div>
        </div>
      </a>

      {{-- 3. E-TUGAS AKHIR --}}
      <a href="https://e-office.ft.unmul.ac.id/mahasiswa/e-ta/index"
        class="group relative bg-white border border-gray-100 p-6 squircle squircle-xl shadow-sm hover:shadow-xl hover:shadow-blue-500/10 hover:-translate-y-1 transition-all duration-300 overflow-hidden ring-2 ring-blue-50">
        <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
          <i class="ti ti-school text-9xl text-blue-500 transform rotate-12 translate-x-4 -translate-y-4"></i>
        </div>

        {{-- Badge 'Active' --}}
        <div
          class="absolute top-4 right-4 px-2 py-0.5 bg-blue-100 text-blue-600 text-[10px] font-bold uppercase rounded-full">
          Sedang Diakses
        </div>

        <div class="relative z-10 flex items-start gap-5">
          <div
            class="w-14 h-14 bg-blue-50 text-blue-600 flex items-center justify-center squircle squircle-lg shadow-sm group-hover:scale-110 transition-transform duration-300">
            <i class="ti ti-book text-2xl"></i>
          </div>
          <div class="flex-1">
            <h3 class="text-lg font-bold text-gray-800 group-hover:text-blue-600 transition-colors">E-Tugas Akhir</h3>
            <p class="text-xs text-gray-500 mt-1 leading-relaxed">Manajemen proposal, bimbingan, seminar, hingga sidang
              pendadaran.</p>
            <span class="inline-flex items-center gap-1 mt-3 text-xs font-bold text-blue-600">
              Buka Aplikasi <i class="ti ti-arrow-right group-hover:translate-x-1 transition-transform"></i>
            </span>
          </div>
        </div>
      </a>

      {{-- 4. E-SPKM --}}
      <a href="https://e-office.ft.unmul.ac.id/mahasiswa/e-spkm/index"
        class="group relative bg-white border border-gray-100 p-6 squircle squircle-xl shadow-sm hover:shadow-xl hover:shadow-orange-500/10 hover:-translate-y-1 transition-all duration-300 overflow-hidden">
        <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
          <i class="ti ti-id text-9xl text-orange-500 transform rotate-12 translate-x-4 -translate-y-4"></i>
        </div>

        <div class="relative z-10 flex items-start gap-5">
          <div
            class="w-14 h-14 bg-orange-50 text-orange-500 flex items-center justify-center squircle squircle-lg shadow-sm group-hover:scale-110 transition-transform duration-300">
            <i class="ti ti-certificate text-2xl"></i>
          </div>
          <div class="flex-1">
            <h3 class="text-lg font-bold text-gray-800 group-hover:text-orange-600 transition-colors">E-SPKM</h3>
            <p class="text-xs text-gray-500 mt-1 leading-relaxed">Sistem Poin Kegiatan Mahasiswa untuk administrasi SKPI.
            </p>
            <span class="inline-flex items-center gap-1 mt-3 text-xs font-bold text-orange-500">
              Buka Aplikasi <i class="ti ti-arrow-right group-hover:translate-x-1 transition-transform"></i>
            </span>
          </div>
        </div>
      </a>

      {{-- 5. E-PKL (Coming Soon) --}}
      <div
        class="group relative bg-gray-50 border border-gray-100 p-6 squircle squircle-xl opacity-75 cursor-not-allowed overflow-hidden">
        <div class="absolute top-0 right-0 p-4 opacity-5">
          <i class="ti ti-briefcase text-9xl text-gray-500 transform rotate-12 translate-x-4 -translate-y-4"></i>
        </div>

        <div class="relative z-10 flex items-start gap-5 grayscale">
          <div
            class="w-14 h-14 bg-white text-yellow-500 flex items-center justify-center squircle squircle-lg shadow-sm border border-gray-100">
            <i class="ti ti-briefcase text-2xl"></i>
          </div>
          <div class="flex-1">
            <div class="flex items-center justify-between">
              <h3 class="text-lg font-bold text-gray-600">E-PKL</h3>
              <span class="px-2 py-0.5 bg-yellow-100 text-yellow-700 text-[9px] font-bold uppercase rounded-full">Coming
                Soon</span>
            </div>
            <p class="text-xs text-gray-500 mt-1 leading-relaxed">Sistem informasi Praktik Kerja Lapangan (PKL) mahasiswa.
            </p>
            <span class="inline-flex items-center gap-1 mt-3 text-xs font-bold text-gray-400">
              Segera Hadir
            </span>
          </div>
        </div>
      </div>

      {{-- 6. E-MONITORING (Coming Soon) --}}
      <div
        class="group relative bg-gray-50 border border-gray-100 p-6 squircle squircle-xl opacity-75 cursor-not-allowed overflow-hidden">
        <div class="absolute top-0 right-0 p-4 opacity-5">
          <i class="ti ti-activity text-9xl text-gray-500 transform rotate-12 translate-x-4 -translate-y-4"></i>
        </div>

        <div class="relative z-10 flex items-start gap-5 grayscale">
          <div
            class="w-14 h-14 bg-white text-purple-500 flex items-center justify-center squircle squircle-lg shadow-sm border border-gray-100">
            <i class="ti ti-chart-dots text-2xl"></i>
          </div>
          <div class="flex-1">
            <div class="flex items-center justify-between">
              <h3 class="text-lg font-bold text-gray-600">E-Monitoring</h3>
              <span class="px-2 py-0.5 bg-purple-100 text-purple-700 text-[9px] font-bold uppercase rounded-full">Coming
                Soon</span>
            </div>
            <p class="text-xs text-gray-500 mt-1 leading-relaxed">Monitoring evaluasi perkuliahan dan kinerja dosen.</p>
            <span class="inline-flex items-center gap-1 mt-3 text-xs font-bold text-gray-400">
              Segera Hadir
            </span>
          </div>
        </div>
      </div>

    </div>

    {{-- Footer Info --}}
    <div class="text-center pb-8 mt-auto">
      <p class="text-xs text-gray-400">Butuh bantuan? Hubungi <a href="#"
          class="text-primary-600 hover:underline">Pusat Layanan TI FT</a></p>
    </div>

  </div>
@endsection
