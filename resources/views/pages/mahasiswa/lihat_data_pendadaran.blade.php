@extends('layouts.app')

@section('title', 'Data Sidang Pendadaran - E-Office FT')
@section('breadcrumb_active', 'Data Sidang')

@section('content')
  <div class="flex flex-col h-full overflow-y-auto scrollbar-hide space-y-6 ">

    {{-- Header Section --}}
    <div class="">
      <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
          <h1 class="text-xl font-bold text-gray-800 tracking-tight">Manajemen Sidang Pendadaran</h1>
          <p class="text-xs text-gray-500 mt-1">Kelola jadwal sidang akhir, berita acara, dan persiapan yudisium.</p>
        </div>

        <div
          class="hidden md:flex items-center gap-2 px-4 py-2 bg-red-50 text-red-700 text-xs font-semibold squircle squircle-md border border-red-100">
          <i class="ti ti-trophy text-lg"></i>
          <span>"Langkah terakhir menuju gelar Sarjana Teknik"</span>
        </div>
      </div>
    </div>

    <div class="space-y-6 mx-auto w-full">

      <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- red Box (Accordion) --}}
        <div class="lg:col-span-2" x-data="{ expanded: false }">
          <div
            class="bg-red-50 border h-full border-red-100 p-4 squircle squircle-lg relative overflow-hidden transition-all">
            <div class="flex justify-between items-start z-10 relative">
              <div class="flex gap-4">
                <div class="p-2.5 bg-white text-red-600 shadow-sm squircle squircle-md h-fit shrink-0">
                  <i class="ti ti-red-circle text-xl"></i>
                </div>
                <div>
                  <h3 class="font-bold text-red-900 text-sm">redrmasi Syarat Pendadaran</h3>
                  <div class="text-xs text-red-700 mt-1 leading-relaxed space-y-1" x-show="expanded" x-collapse>
                    <p>1. Telah menyelesaikan Revisi Seminar Hasil & disetujui Dosen Pembimbing.</p>
                    <p>2. Upload berkas lengkap: <strong>Bebas Pustaka, Bebas Lab, & Sertifikat TOEFL</strong> (Skor Min.
                      450).</p>
                    <p>3. Naskah Skripsi siap uji (Draft Final) yang sudah di-TTD Pembimbing.</p>
                  </div>
                  <p class="text-xs text-red-700 mt-1 font-medium italic" x-show="!expanded">Klik panah untuk melihat
                    syarat lengkap...</p>
                </div>
              </div>
              <button @click="expanded = !expanded"
                class="text-red-500 hover:text-red-700 hover:bg-red-100 p-1 rounded-md transition-colors">
                <i class="ti ti-chevron-down transition-transform duration-300" :class="expanded ? 'rotate-180' : ''"></i>
              </button>
            </div>
          </div>
        </div>

        {{-- Countdown Box --}}
        <div class="lg:col-span-1">
          <div
            class="bg-white border border-gray-100 p-4 squircle squircle-lg shadow-sm flex items-center justify-between h-full group hover:border-red-200 transition-all relative overflow-hidden">
            <div class="absolute right-0 top-0 w-20 h-20 bg-red-50 rounded-bl-full -mr-10 -mt-10 opacity-60"></div>

            <div class="relative z-10">
              <p class="text-xs text-gray-500 font-bold uppercase tracking-wider mb-1">Masa Studi Tersisa</p>
              <div class="flex items-baseline gap-1 text-red-600">
                <i class="ti ti-calendar-time text-xl"></i>
                <span class="text-2xl font-bold tracking-tight">4 <span
                    class="text-sm font-normal text-gray-400">bln</span> 21 <span
                    class="text-sm font-normal text-gray-400">hari</span></span>
              </div>
            </div>
            <div
              class="h-12 w-12 bg-red-50 text-red-500 flex items-center justify-center squircle squircle-md z-10 shadow-sm border border-red-100">
              <i class="ti ti-hourglass-high text-2xl"></i>
            </div>
          </div>
        </div>
      </div>

      {{-- Main Content Card --}}
      <div class="bg-white border border-gray-100 squircle squircle-xl overflow-hidden relative group">

        {{-- Top Strip Color (red) --}}
        <div class="h-1.5 w-full bg-red-500 absolute top-0 left-0"></div>

        <div class="p-6">
          <div class="flex flex-col md:flex-row gap-4 justify-between items-center mb-8 border-b border-gray-50 pb-6">
            <div class="space-y-3 flex-1">
              <div class="flex items-center gap-3">
                <span
                  class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-red-100/20 text-red-700 text-[10px] font-bold uppercase tracking-wider squircle squircle-sm border border-red-100">
                  <i class="ti ti-gavel"></i> Sidang Skripsi
                </span>
                <span class="text-[10px] text-gray-400 font-medium bg-gray-100 px-2 py-0.5 rounded-full">
                  Sesi Terbuka
                </span>
              </div>

              <h2 class="text-lg md:text-xl font-bold text-gray-800 leading-snug">
                Pengembangan Sistem redrmasi Manajemen Katalog pada BUMK Rindang Jaya Kampung Tembudan Menggunakan Metode
                Rapid Application Development (RAD)
              </h2>

              <div class="flex items-center gap-2 text-sm text-gray-500 pt-1">
                <div
                  class="w-6 h-6 rounded-full bg-gray-200 flex items-center justify-center text-[10px] font-bold text-gray-600">
                  RP</div>
                <span class="font-medium text-gray-700">Raya Prasetya</span>
                <span class="text-gray-300">•</span>
                <span class="font-mono">2309116028</span>
              </div>
            </div>

            <div class="flex flex-col items-center gap-3 shrink-0">
              <div class="text-center">
                <span class="block text-[10px] text-gray-400 uppercase font-bold tracking-wide">Nilai Akhir</span>
                <span class="text-3xl font-extrabold text-red-600">85.5</span>
                <span class="block text-xs font-bold text-gray-500 -mt-1">(A)</span>
              </div>
              <span
                class="px-3 py-1 bg-green-50 text-green-600 border border-green-100 text-xs font-bold squircle squircle-md flex items-center gap-1">
                <i class="ti ti-certificate"></i> Lulus Sidang
              </span>
            </div>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">

            {{-- Column 1: Stats --}}
            <div class="space-y-4">
              <h4 class="text-xs font-bold text-gray-400 uppercase tracking-wider flex items-center gap-2">
                <i class="ti ti-chart-pie text-gray-600"></i> Validasi Berkas
              </h4>

              <div class="grid grid-cols-2 gap-3">
                <div
                  class="p-3 bg-white squircle squircle-lg border border-gray-100 text-center shadow-sm relative overflow-hidden group/stat">
                  <div class="relative z-10">
                    <span class="text-[10px] text-gray-500 font-bold uppercase block mb-1">Revisi Semhas</span>
                    <div class="flex items-center justify-center gap-1 text-green-600 font-bold text-xl">
                      ACC
                    </div>
                    <div
                      class="mt-1 inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[9px] bg-green-100 text-green-700 font-bold">
                      <i class="ti ti-check-double"></i> Valid
                    </div>
                  </div>
                </div>

                <div
                  class="p-3 bg-white squircle squircle-lg border border-gray-100 text-center shadow-sm relative overflow-hidden group/stat">
                  <div class="relative z-10">
                    <span class="text-[10px] text-gray-500 font-bold uppercase block mb-1">TOEFL</span>
                    <div class="flex items-center justify-center gap-1 text-red-600 font-bold text-xl">
                      475
                      <span class="text-[10px] font-normal text-gray-400 self-end mb-1">Poin</span>
                    </div>
                    <div
                      class="mt-1 inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[9px] bg-green-100 text-green-700 font-bold">
                      <i class="ti ti-check"></i> Lulus
                    </div>
                  </div>
                </div>
              </div>

              <button
                class="flex items-center justify-center gap-2 w-full py-2.5 bg-red-50 border border-red-200 text-red-600 hover:bg-red-100 font-bold text-xs uppercase tracking-wide squircle squircle-md transition-all group/btn">
                <i class="ti ti-folder-check group-hover/btn:scale-110 transition-transform"></i>
                Cek Kelengkapan Berkas
              </button>
            </div>

            {{-- Column 2: Dosen --}}
            <div class="space-y-4">
              <h4 class="text-xs font-bold text-gray-400 uppercase tracking-wider flex items-center gap-2">
                <i class="ti ti-users text-gray-600"></i> Dosen Pembimbing
              </h4>

              <div class="space-y-3">
                <div
                  class="flex items-start gap-3 p-3 squircle squircle-md border border-transparent hover:border-red-200 transition-colors">
                  <div
                    class="w-8 h-8 rounded-full bg-white flex items-center justify-center text-xs font-bold text-red-600 shadow-sm border border-gray-100 shrink-0">
                    P1
                  </div>
                  <div class="flex-1 min-w-0">
                    <p class="text-xs font-bold text-gray-800 line-clamp-2">Muhammad Labib Jundillah, S.Kom., M.Kom.</p>
                    <div class="flex items-center gap-1.5 mt-1.5">
                      <span
                        class="inline-flex items-center gap-1 px-1.5 py-0.5 bg-green-100 text-green-700 text-[9px] font-bold rounded">
                        <i class="ti ti-check"></i> Setuju Sidang
                      </span>
                    </div>
                  </div>
                </div>

                <div
                  class="flex items-start gap-3 p-3 squircle squircle-md border border-transparent hover:border-red-200 transition-colors">
                  <div
                    class="w-8 h-8 rounded-full bg-white flex items-center justify-center text-xs font-bold text-red-600 shadow-sm border border-gray-100 shrink-0">
                    P2
                  </div>
                  <div class="flex-1 min-w-0">
                    <p class="text-xs font-bold text-gray-800 line-clamp-2">Vina Zahrotun Kamila, S.Kom, M.Kom</p>
                    <div class="flex items-center gap-1.5 mt-1.5">
                      <span
                        class="inline-flex items-center gap-1 px-1.5 py-0.5 bg-green-100 text-green-700 text-[9px] font-bold rounded">
                        <i class="ti ti-check"></i> Setuju Sidang
                      </span>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            {{-- Column 3: Detail Event --}}
            <div class="space-y-4">
              <h4 class="text-xs font-bold text-gray-400 uppercase tracking-wider flex items-center gap-2">
                <i class="ti ti-calendar-event text-gray-600"></i> Jadwal Sidang
              </h4>

              <div
                class="p-3 bg-linear-to-br from-red-600 to-red-700 text-white squircle squircle-md flex items-center gap-3 shadow-sm shadow-red-500/30">
                <div class="bg-white/20 p-2 squircle squircle-sm backdrop-blur-sm">
                  <i class="ti ti-calendar-stats text-xl"></i>
                </div>
                <div>
                  <p class="text-[10px] text-white/80 font-bold uppercase">Tanggal Sidang</p>
                  <p class="text-sm font-bold">20 Desember 2025</p>
                </div>
              </div>

              <div class="p-3 squircle squircle-md space-y-3">
                <div class="flex flex-col gap-1">
                  <div class="flex justify-between items-center">
                    <span class="text-[10px] text-gray-400 uppercase font-bold">Ketua Sidang</span>
                  </div>
                  <p class="text-xs font-bold text-gray-700">Dr. Ir. H. Haviluddin, S.Kom., M.Kom</p>
                </div>
                <div class="border-t border-gray-200"></div>
                <div class="flex flex-col gap-1">
                  <div class="flex justify-between items-center">
                    <span class="text-[10px] text-gray-400 uppercase font-bold">Penguji Utama</span>
                  </div>
                  <p class="text-xs font-bold text-gray-700">Awang Harsa Kridalaksana, M.Kom</p>
                </div>
              </div>
            </div>

          </div>
        </div>

        {{-- Footer Actions --}}
        <div class="px-6 py-4 border-t border-gray-100 flex flex-col sm:flex-row justify-between items-center gap-4">
          <div class="flex items-center gap-2 text-xs text-gray-400">
            <i class="ti ti-clock-edit"></i>
            <span class="italic">Input nilai: 1 jam yang lalu</span>
          </div>

          <div class="flex gap-3 w-full sm:w-auto">
            <a href="#"
              class="flex-1 sm:flex-none flex items-center justify-center gap-2 px-4 py-2 bg-white text-gray-600 border border-gray-200 font-bold text-sm squircle squircle-md hover:bg-gray-50 hover:text-red-600 transition-colors">
              <i class="ti ti-file-description"></i> Revisi Sidang
            </a>

            <button
              class="flex-1 sm:flex-none flex items-center justify-center gap-2 px-5 py-2 bg-red-600 text-white font-bold text-sm squircle squircle-md hover:bg-red-700 hover:shadow-lg hover:shadow-red-500/20 transition-all active:scale-95">
              <i class="ti ti-printer"></i>
              Berita Acara & Pengesahan
            </button>
          </div>
        </div>
      </div>

    </div>
  </div>
@endsection
