@extends('layouts.app')

@section('title', 'Riwayat Bimbingan - E-Office FT')
@section('breadcrumb_active', 'Bimbingan Skripsi')

@section('content')
  <div class="flex flex-col h-full space-y-6">

    {{-- Header Section --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
      <div>
        <h1 class="text-xl font-bold text-gray-800 tracking-tight">Progress Bimbingan Skripsi</h1>
        <p class="text-xs text-gray-500 mt-1">Catatan riwayat asistensi dan revisi dengan dosen pembimbing.</p>
      </div>

      <div class="flex items-center gap-3">
        <span
          class="px-3 py-1.5 bg-white border border-gray-200 text-gray-500 text-xs font-bold squircle squircle-md shadow-sm">
          <i class="ti ti-clock-hour-4 mr-1"></i> Lama Kuliah: <span class="text-gray-800">4 Thn 6 Bln</span>
        </span>
        <button
          class="flex items-center gap-2 px-4 py-2 bg-primary-600 text-white text-xs font-bold squircle squircle-md hover:bg-primary-700 shadow-lg shadow-primary-500/20 transition-all active:scale-95">
          <i class="ti ti-plus"></i> Tambah Bimbingan
        </button>
      </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

      {{-- SIDEBAR INFO (Left Column) --}}
      <div class="lg:col-span-4 space-y-6">

        {{-- Profile Card --}}
        <div class="bg-white border border-gray-100 p-6 squircle squircle-xl shadow-sm relative overflow-hidden group">
          <div
            class="absolute top-0 right-0 w-24 h-24 bg-primary-50 rounded-bl-full -mr-4 -mt-4 transition-transform group-hover:scale-110">
          </div>

          <div class="relative z-10 flex flex-col items-center text-center">
            <div class="w-24 h-24 p-1 bg-white border-2 border-primary-100 rounded-full shadow-sm mb-3">
              {{-- Ganti src dengan foto user --}}
              <img src="https://ui-avatars.com/api/?name=Raya+Prasetya&background=0D8ABC&color=fff" alt="Profile"
                class="w-full h-full rounded-full object-cover">
            </div>
            <h2 class="text-lg font-bold text-gray-800">Raya Prasetya</h2>
            <p class="text-sm text-gray-500 font-mono mb-4">2109116059</p>

            <div class="w-full bg-gray-50 p-3 squircle squircle-md border border-gray-100 text-left space-y-2">
              <div class="flex justify-between items-center text-xs">
                <span class="text-gray-400 font-semibold">Program Studi</span>
                <span class="font-bold text-primary-700">Sistem Informasi</span>
              </div>
              <div class="flex justify-between items-center text-xs">
                <span class="text-gray-400 font-semibold">Total Bimbingan</span>
                <span class="font-bold text-gray-800">12 Kali</span>
              </div>
            </div>
          </div>
        </div>

        {{-- Dosen Pembimbing & Penguji --}}
        <div class="bg-white border border-gray-100 squircle squircle-xl shadow-sm overflow-hidden">
          <div class="px-5 py-3 border-b border-gray-50 bg-gray-50/50 flex justify-between items-center">
            <h3 class="text-xs font-bold text-gray-500 uppercase tracking-wider">Tim Pembimbing</h3>
          </div>
          <div class="p-4 space-y-4">
            {{-- P1 --}}
            <div class="flex gap-3 items-start">
              <div
                class="w-8 h-8 rounded-full bg-primary-50 text-primary-600 flex items-center justify-center text-[10px] font-bold shrink-0 border border-primary-100">
                P1</div>
              <div>
                <p class="text-xs font-bold text-gray-800">Muhammad Labib Jundillah, S.Kom., M.Kom.</p>
                <p class="text-[10px] text-gray-400 mt-0.5">NIP. 199406112020121007</p>
              </div>
            </div>
            {{-- P2 --}}
            <div class="flex gap-3 items-start">
              <div
                class="w-8 h-8 rounded-full bg-primary-50 text-primary-600 flex items-center justify-center text-[10px] font-bold shrink-0 border border-primary-100">
                P2</div>
              <div>
                <p class="text-xs font-bold text-gray-800">Vina Zahrotun Kamila, S.Kom, M.Kom</p>
                <p class="text-[10px] text-gray-400 mt-0.5">NIP. 198911072018032001</p>
              </div>
            </div>
            <div class="border-t border-gray-100 my-2"></div>
            {{-- Penguji 1 --}}
            <div class="flex gap-3 items-start opacity-75">
              <div
                class="w-8 h-8 rounded-full bg-gray-100 text-gray-500 flex items-center justify-center text-[10px] font-bold shrink-0">
                U1</div>
              <div>
                <p class="text-xs font-bold text-gray-700">Putut Pamilih Widagdo, S.Kom., M.Kom</p>
              </div>
            </div>
          </div>
        </div>

        {{-- SOP / Informasi (Accordion Style) --}}
        <div x-data="{ open: false }"
          class="bg-blue-50 border border-blue-100 squircle squircle-lg overflow-hidden transition-all duration-300">
          <button @click="open = !open" class="w-full px-5 py-3 flex items-center justify-between text-left group">
            <div class="flex items-center gap-2">
              <i class="ti ti-book text-blue-600"></i>
              <span class="text-xs font-bold text-blue-800 uppercase tracking-wide">SOP Bimbingan</span>
            </div>
            <i class="ti ti-chevron-down text-blue-500 text-sm transition-transform duration-300"
              :class="open ? 'rotate-180' : ''"></i>
          </button>
          <div x-show="open" x-collapse
            class="px-5 pb-4 text-[11px] text-blue-900/80 leading-relaxed space-y-2 border-t border-blue-100/50 pt-2">
            <p>1. Menentukan topik yang telah ditentukan untuk diajukan menjadi Skripsi.</p>
            <p>2. Proses pembimbingan dilakukan minimal seminggu sekali dan selalu berkoordinasi.</p>
            <p>3. Isilah topik pembimbingan dan oleh siapa pembimbingnya (WAJIB) karena telah terintegrasi dengan sistem.
            </p>
            <p>4. Total keseluruhan Bimbingan Skripsi minimal adalah <strong>12 kali</strong>.</p>
          </div>
        </div>

      </div>

      {{-- MAIN CONTENT (Right Column - Timeline) --}}
      <div class="lg:col-span-8 space-y-6">

        {{-- Judul Skripsi Card --}}
        <div class="bg-white p-6 squircle squircle-xl border border-gray-100 shadow-sm">
          <span
            class="inline-block px-2 py-1 bg-primary-50 text-primary-700 text-[10px] font-bold uppercase tracking-wider rounded mb-3 border border-primary-100">Judul
            Skripsi</span>
          <h2 class="text-lg md:text-xl font-bold text-gray-800 leading-snug">
            Pengembangan Sistem Informasi Manajemen Katalog pada BUMK Rindang Jaya Kampung Tembudan Menggunakan Metode
            Rapid Application Development (RAD)
          </h2>
        </div>

        {{-- Timeline Container --}}
        <div class="relative">
          {{-- Garis Vertikal --}}
          
          <div class="absolute top-0 bottom-0 w-0.5 left-6.5 rounded-full bg-gray-200"></div>
          <div class="space-y-6">
            {{-- ITEM 1 (PENDADARAN - TERBARU) --}}
            <div class="relative flex items-start gap-6 group">
              {{-- Icon / Bullet --}}
              <div class="relative z-10 w-14 flex flex-col items-center">
                <div
                  class="w-10 h-10 rounded-full bg-purple-100 border-4 border-white shadow-sm flex items-center justify-center text-purple-600 font-bold text-sm mb-1 group-hover:scale-110 transition-transform">
                  12
                </div>
                <span class="text-[10px] font-bold text-gray-400">Nov</span>
              </div>

              {{-- Card Content --}}
              <div
                class="flex-1 bg-white border border-gray-100 p-5 squircle squircle-lg shadow-sm group-hover:shadow-md group-hover:border-purple-200 transition-all relative">
                {{-- Arrow Indicator --}}
                <div
                  class="absolute top-5 -left-2 w-4 h-4 bg-white border-l border-b border-gray-100 transform rotate-45 group-hover:border-purple-200 transition-colors">
                </div>

                <div class="flex justify-between items-start mb-2">
                  <div>
                    <span
                      class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[10px] font-bold bg-purple-50 text-purple-700 border border-purple-100 mb-1">
                      <i class="ti ti-school"></i> Pendadaran
                    </span>
                    <h4 class="text-sm font-bold text-gray-800">Konfirmasi terkait publikasi jurnal</h4>
                  </div>
                  <span class="text-xs text-gray-400 font-medium">07 Nov 2025</span>
                </div>

                <div class="flex items-center gap-2 mt-3 pt-3 border-t border-gray-50">
                  <div class="flex items-center gap-2 text-xs text-gray-500">
                    <i class="ti ti-user-check"></i>
                    <span>Pembimbing:</span>
                    <span class="font-bold text-gray-700 bg-gray-100 px-1.5 py-0.5 rounded">Muhammad Labib
                      Jundillah</span>
                  </div>
                  <div class="ml-auto flex gap-1">
                    <button class="p-1.5 text-gray-400 hover:text-blue-600 hover:bg-blue-50 rounded transition-colors"><i
                        class="ti ti-pencil"></i></button>
                    <button class="p-1.5 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded transition-colors"><i
                        class="ti ti-trash"></i></button>
                  </div>
                </div>
              </div>
            </div>

            {{-- ITEM 2 (SEMINAR HASIL) --}}
            <div class="relative flex items-start gap-6 group">
              <div class="relative z-10 w-14 flex flex-col items-center">
                <div
                  class="w-10 h-10 rounded-full bg-orange-100 border-4 border-white shadow-sm flex items-center justify-center text-orange-600 font-bold text-sm mb-1 group-hover:scale-110 transition-transform">
                  09
                </div>
                <span class="text-[10px] font-bold text-gray-400">Agu</span>
              </div>

              <div
                class="flex-1 bg-white border border-gray-100 p-5 squircle squircle-lg shadow-sm group-hover:shadow-md group-hover:border-orange-200 transition-all relative">
                <div
                  class="absolute top-5 -left-2 w-4 h-4 bg-white border-l border-b border-gray-100 transform rotate-45 group-hover:border-orange-200 transition-colors">
                </div>
                <div class="flex justify-between items-start mb-2">
                  <div>
                    <span
                      class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[10px] font-bold bg-orange-50 text-orange-700 border border-orange-100 mb-1">
                      <i class="ti ti-flask"></i> Seminar Hasil
                    </span>
                    <h4 class="text-sm font-bold text-gray-800">Perbaikan pembahasan BAB 4 & Struktur Abstrak</h4>
                  </div>
                  <span class="text-xs text-gray-400 font-medium">26 Agustus 2025</span>
                </div>
                <div class="flex items-center gap-2 mt-3 pt-3 border-t border-gray-50">
                  <div class="flex items-center gap-2 text-xs text-gray-500">
                    <i class="ti ti-user-check"></i>
                    <span>Pembimbing:</span>
                    <span class="font-bold text-gray-700 bg-gray-100 px-1.5 py-0.5 rounded">Vina Zahrotun Kamila</span>
                  </div>
                  <div class="ml-auto flex gap-1">
                    <button class="p-1.5 text-gray-400 hover:text-blue-600 hover:bg-blue-50 rounded transition-colors"><i
                        class="ti ti-pencil"></i></button>
                    <button class="p-1.5 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded transition-colors"><i
                        class="ti ti-trash"></i></button>
                  </div>
                </div>
              </div>
            </div>

            {{-- ITEM 3 (SEMINAR HASIL - LIST POINT) --}}
            <div class="relative flex items-start gap-6 group">
              <div class="relative z-10 w-14 flex flex-col items-center">
                <div
                  class="w-10 h-10 rounded-full bg-orange-100 border-4 border-white shadow-sm flex items-center justify-center text-orange-600 font-bold text-sm mb-1 group-hover:scale-110 transition-transform">
                  07
                </div>
                <span class="text-[10px] font-bold text-gray-400">Agu</span>
              </div>

              <div
                class="flex-1 bg-white border border-gray-100 p-5 squircle squircle-lg shadow-sm group-hover:shadow-md group-hover:border-orange-200 transition-all relative">
                <div
                  class="absolute top-5 -left-2 w-4 h-4 bg-white border-l border-b border-gray-100 transform rotate-45 group-hover:border-orange-200 transition-colors">
                </div>
                <div class="flex justify-between items-start mb-2">
                  <div>
                    <span
                      class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[10px] font-bold bg-orange-50 text-orange-700 border border-orange-100 mb-1">
                      <i class="ti ti-flask"></i> Seminar Hasil
                    </span>
                    <div class="mt-1">
                      <ul class="list-disc list-inside text-sm text-gray-700 space-y-1 marker:text-orange-400">
                        <li>Perbaikan kesimpulan</li>
                        <li>Koreksi bahasa asing</li>
                        <li>Koreksi kalimat lampiran</li>
                        <li>Tambahkan acuan perhitungan metode</li>
                      </ul>
                    </div>
                  </div>
                  <span class="text-xs text-gray-400 font-medium">19 Agustus 2025</span>
                </div>
                <div class="flex items-center gap-2 mt-3 pt-3 border-t border-gray-50">
                  <div class="flex items-center gap-2 text-xs text-gray-500">
                    <i class="ti ti-user-check"></i>
                    <span>Pembimbing:</span>
                    <span class="font-bold text-gray-700 bg-gray-100 px-1.5 py-0.5 rounded">Muhammad Labib
                      Jundillah</span>
                  </div>
                  <div class="ml-auto flex gap-1">
                    <button class="p-1.5 text-gray-400 hover:text-blue-600 hover:bg-blue-50 rounded transition-colors"><i
                        class="ti ti-pencil"></i></button>
                    <button class="p-1.5 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded transition-colors"><i
                        class="ti ti-trash"></i></button>
                  </div>
                </div>
              </div>
            </div>

            {{-- ITEM 4 (PROPOSAL) --}}
            <div class="relative flex items-start gap-6 group">
              <div class="relative z-10 w-14 flex flex-col items-center">
                <div
                  class="w-10 h-10 rounded-full bg-blue-100 border-4 border-white shadow-sm flex items-center justify-center text-blue-600 font-bold text-sm mb-1 group-hover:scale-110 transition-transform">
                  01
                </div>
                <span class="text-[10px] font-bold text-gray-400">Mei</span>
              </div>

              <div
                class="flex-1 bg-white border border-gray-100 p-5 squircle squircle-lg shadow-sm group-hover:shadow-md group-hover:border-blue-200 transition-all relative">
                <div
                  class="absolute top-5 -left-2 w-4 h-4 bg-white border-l border-b border-gray-100 transform rotate-45 group-hover:border-blue-200 transition-colors">
                </div>
                <div class="flex justify-between items-start mb-2">
                  <div>
                    <span
                      class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[10px] font-bold bg-blue-50 text-blue-700 border border-blue-100 mb-1">
                      <i class="ti ti-file-text"></i> Proposal
                    </span>
                    <h4 class="text-sm font-bold text-gray-800">Perbaikan Penulisan Awal</h4>
                  </div>
                  <span class="text-xs text-gray-400 font-medium">08 Mei 2025</span>
                </div>
                <div class="flex items-center gap-2 mt-3 pt-3 border-t border-gray-50">
                  <div class="flex items-center gap-2 text-xs text-gray-500">
                    <i class="ti ti-user-check"></i>
                    <span>Pembimbing:</span>
                    <span class="font-bold text-gray-700 bg-gray-100 px-1.5 py-0.5 rounded">Muhammad Labib
                      Jundillah</span>
                  </div>
                  <div class="ml-auto flex gap-1">
                    <button class="p-1.5 text-gray-400 hover:text-blue-600 hover:bg-blue-50 rounded transition-colors"><i
                        class="ti ti-pencil"></i></button>
                    <button class="p-1.5 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded transition-colors"><i
                        class="ti ti-trash"></i></button>
                  </div>
                </div>
              </div>
            </div>

          </div>

          {{-- End Indicator --}}
          <div class="absolute -bottom-2 left-5.75 w-3 h-3 bg-gray-300 rounded-full border-2 border-white"></div>
        </div>

      </div>

    </div>
  </div>
@endsection
