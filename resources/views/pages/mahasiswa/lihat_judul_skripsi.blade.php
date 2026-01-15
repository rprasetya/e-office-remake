@extends('layouts.app')

@section('title', 'Judul Tugas Akhir - E-Office FT')
@section('breadcrumb_active', 'Judul Tugas Akhir')

@section('content')
  {{-- Container Utama --}}
  <div class="space-y-6 mx-auto pb-10">

    {{-- HEADER --}}
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
      <div>
        <h1 class="text-2xl font-bold text-gray-900 tracking-tight">
          Judul Tugas Akhir
        </h1>
        <p class="text-gray-500 text-sm mt-1">
          Daftar judul skripsi aktif mahasiswa Prodi Sistem Informasi.
        </p>
      </div>
    </div>

    {{-- ALERT INFO --}}
    <div class="bg-emerald-50/80 border-l-4 border-emerald-500 p-4 sm:p-5 shadow-sm squircle squircle-md">
      <div class="flex gap-3 sm:gap-4">
        <div class="shrink-0 mt-1">
          <i class="ti ti-info-circle text-emerald-600 text-xl"></i>
        </div>
        <div class="space-y-2">
          <h3 class="font-bold text-emerald-800 text-sm">Ketentuan & Informasi Penting</h3>
          <ul
            class="text-xs sm:text-sm text-emerald-700/80 space-y-1 list-disc pl-4 marker:text-emerald-400 leading-relaxed">
            <li>Judul yang ditampilkan adalah karya ilmiah mahasiswa, <strong>dilarang keras melakukan plagiat</strong>.
            </li>
            <li>Segera daftarkan diri ke sistem E-Tugas Akhir setelah judul disetujui untuk pembagian Dosen.</li>
            <li>Batas waktu pengerjaan Skripsi adalah <strong>1 TAHUN</strong> (2 Semester) sejak Seminar Proposal.</li>
          </ul>
        </div>
      </div>
    </div>

    {{-- SEARCH & FILTER (STATIS) --}}
    <div class="flex flex-col md:flex-row gap-3 md:gap-4 justify-between items-center py-2">
      {{-- Search Input --}}
      <div class="relative w-full md:w-96 group">
        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
          <i class="ti ti-search text-gray-400 group-focus-within:text-primary-500 transition-colors"></i>
        </div>
        <input type="text"
          class="block w-full pl-10 pr-3 py-2.5 bg-white border-none shadow-sm text-gray-700 placeholder-gray-400 focus:ring-2 focus:ring-primary-500 focus:border-primary-500 squircle squircle-md transition-all text-sm"
          placeholder="Cari Judul, Nama, atau NIM...">
      </div>

      {{-- Filters --}}
      <div class="flex items-center gap-2 w-full md:w-auto">
        <div class="relative flex-1 md:flex-none" x-data="{ open: false }">
          <button @click="open = !open" @click.away="open = false"
            class="flex w-full md:w-auto justify-center items-center gap-2 px-4 py-2.5 bg-white text-gray-600 text-sm font-medium shadow-sm squircle squircle-md hover:bg-gray-50 transition-colors">
            <i class="ti ti-filter"></i>
            <span>Filter</span>
            <i class="ti ti-chevron-down text-xs ml-1"></i>
          </button>
          <div x-show="open" x-transition x-cloak
            class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg border border-gray-100 py-1 z-20">
            <a href="#"
              class="block px-4 py-2 text-sm text-gray-700 hover:bg-primary-50 hover:text-primary-600">Terbaru</a>
            <a href="#"
              class="block px-4 py-2 text-sm text-gray-700 hover:bg-primary-50 hover:text-primary-600">Akan
              Kedaluwarsa</a>
            <a href="#"
              class="block px-4 py-2 text-sm text-gray-700 hover:bg-primary-50 hover:text-primary-600">Status Selesai</a>
          </div>
        </div>
        <div
          class="flex items-center gap-2 bg-white px-3 py-2.5 shadow-sm squircle squircle-md text-sm text-gray-500 shrink-0">
          <span class="text-xs font-bold uppercase tracking-wider text-gray-400 hidden sm:inline">View:</span>
          <select class="bg-transparent border-none p-0 text-gray-700 font-bold focus:ring-0 cursor-pointer text-sm">
            <option>10</option>
            <option>20</option>
            <option>50</option>
          </select>
        </div>
      </div>
    </div>

    {{-- LIST DATA --}}
    <div class="space-y-4">

      {{-- CARD 1: Belum Ada Judul --}}
      {{-- Tambahkan x-data="{ expanded: false }" di container utama card --}}
      <div x-data="{ expanded: false }"
        class="group bg-white p-5 sm:p-6 squircle squircle-xl shadow-sm hover:shadow-md border border-transparent hover:border-primary-200 transition-all duration-300 relative overflow-hidden">

        <div class="flex flex-col lg:flex-row gap-6 items-start">

          {{-- KIRI: Info & Judul --}}
          {{-- Gunakan transition-all dan logic width dinamis --}}
          <div class="transition-all duration-300 ease-in-out" :class="expanded ? 'w-full lg:w-7/12' : 'w-full'">
            <div class="space-y-3 h-full flex flex-col">
              <div class="flex items-center gap-3">
                <div
                  class="w-10 h-10 shrink-0 bg-gray-100 text-gray-600 font-bold flex items-center justify-center squircle squircle-md text-xs sm:text-sm">
                  FI
                </div>
                <div class="flex flex-col sm:flex-row sm:items-center gap-1 sm:gap-3 w-full justify-between">
                  <div>
                    <h4 class="text-gray-900 font-bold text-sm leading-tight">Farhan Imannudin</h4>
                    <span class="text-[11px] text-gray-400 font-mono">2309116028</span>
                  </div>
                  <span
                    class="inline-flex w-fit items-center px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wide bg-warning-50 text-warning-700 border border-warning-100">
                    Proses
                  </span>
                </div>
              </div>

              <div class="space-y-1">
                <h2
                  class="text-base sm:text-lg font-bold text-gray-800 leading-snug group-hover:text-primary-600 transition-colors">
                  -- (Judul Belum Diinput)
                </h2>
                <p class="text-xs text-gray-400 italic">Judul belum diajukan atau sedang dalam proses review awal.</p>
              </div>

              {{-- TOMBOL TOGGLE (Muncul di Kiri) --}}
              <div class="pt-2 mt-auto">
                <button @click="expanded = !expanded"
                  class="flex items-center justify-between w-full bg-primary-100/40 gap-1.5 text-xs font-bold text-primary-600 hover:text-primary-700 bg-primary-50 hover:bg-primary-100 px-3 py-1.5 rounded-lg transition-colors focus:outline-none focus:ring-1 focus:ring-primary-500 focus:ring-offset-1">
                  <span x-text="expanded ? 'Tutup Detail' : 'Lihat Pembimbing & Status'"></span>
                  <i class="ti ti-chevron-down transition-transform duration-300"
                    :class="expanded ? 'rotate-180' : ''"></i>
                </button>
              </div>
            </div>
          </div>

          {{-- KANAN: Detail (Collapsible) --}}
          {{-- Tambahkan x-show, x-collapse, dan border logic --}}
          <div x-show="expanded" x-collapse
            class="w-full lg:w-5/12 border-t lg:border-t-0 lg:border-l border-gray-100 pt-4 lg:pt-0 lg:pl-6 flex flex-col justify-between"
            style="display: none;"> {{-- Default style none untuk mencegah FOUC --}}

            <div class="grid grid-cols-2 gap-x-4 gap-y-3 mb-3 animate-fade-in-down">
              {{-- Pembimbing 1 --}}
              <div class="flex flex-col">
                <div class="flex justify-between items-center mb-1">
                  <span class="text-[10px] text-gray-400 uppercase font-semibold">Pembimbing 1</span>
                  <i class="ti ti-clock text-[10px] text-warning-500"></i>
                </div>
                <span class="text-xs font-semibold text-gray-700 truncate block w-full">Putut Pamilih Widagdo, S.Kom.,
                  M.Kom</span>
              </div>
              {{-- Pembimbing 2 --}}
              <div class="flex flex-col">
                <div class="flex justify-between items-center mb-1">
                  <span class="text-[10px] text-gray-400 uppercase font-semibold">Pembimbing 2</span>
                  <i class="ti ti-clock text-[10px] text-warning-500"></i>
                </div>
                <span class="text-xs font-semibold text-gray-700 truncate block w-full">Muhammad Labib Jundillah, S.Kom.,
                  M.Kom.</span>
              </div>
              {{-- Penguji 1 --}}
              <div class="flex flex-col">
                <div class="flex justify-between items-center mb-1">
                  <span class="text-[10px] text-gray-400 uppercase font-semibold">Penguji 1</span>
                  <i class="ti ti-clock text-[10px] text-warning-500"></i>
                </div>
                <span class="text-xs font-semibold text-gray-700 truncate block w-full">Dr. Ir. Nataniel Dengen, S.Si.,
                  M.Si.</span>
              </div>
              {{-- Penguji 2 --}}
              <div class="flex flex-col">
                <div class="flex justify-between items-center mb-1">
                  <span class="text-[10px] text-gray-400 uppercase font-semibold">Penguji 2</span>
                  <i class="ti ti-clock text-[10px] text-warning-500"></i>
                </div>
                <span class="text-xs font-semibold text-gray-700 truncate block w-full">Dr. Ir. Abdul Kahar, S.T., M.Si.,
                  IPM.</span>
              </div>
            </div>

            <div class="flex items-center gap-2 px-3 py-2 bg-danger-50 rounded border border-danger-100 mt-2">
              <i class="ti ti-hourglass-low text-danger-600 text-xs"></i>
              <div class="flex justify-between w-full text-[10px] sm:text-xs">
                <span class="font-medium text-danger-700">Sisa Waktu</span>
                <span class="font-bold text-danger-800">0 Bulan 0 Hari</span>
              </div>
            </div>
          </div>

        </div>
      </div>

      {{-- CARD 2: Ada Judul --}}
      <div x-data="{ expanded: false }"
        class="group bg-white p-5 sm:p-6 squircle squircle-xl shadow-sm hover:shadow-md border border-transparent hover:border-primary-200 transition-all duration-300 relative overflow-hidden">

        <div class="flex flex-col lg:flex-row gap-6 items-start">

          {{-- KIRI --}}
          <div class="transition-all duration-300 ease-in-out" :class="expanded ? 'w-full lg:w-7/12' : 'w-full'">
            <div class="space-y-3 h-full flex flex-col">
              <div class="flex items-center gap-3">
                <div
                  class="w-10 h-10 shrink-0 bg-primary-50 text-primary-600 font-bold flex items-center justify-center squircle squircle-md text-xs sm:text-sm">
                  AP
                </div>
                <div class="flex flex-col sm:flex-row sm:items-center gap-1 sm:gap-3 w-full justify-between">
                  <div>
                    <h4 class="text-gray-900 font-bold text-sm leading-tight">Agnesia Prawini T.</h4>
                    <span class="text-[11px] text-gray-400 font-mono">2209116068</span>
                  </div>
                  <span
                    class="inline-flex w-fit items-center px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wide bg-blue-50 text-blue-700 border border-blue-100">
                    Semhas
                  </span>
                </div>
              </div>

              <h2
                class="text-base sm:text-lg font-bold text-gray-800 leading-snug group-hover:text-primary-600 transition-colors">
                Analisis Akseptasi Teknologi pada Disdukcapil Berau dengan Pendekatan Perceived Usefulness
              </h2>

              {{-- TOMBOL TOGGLE --}}
              <div class="pt-2 mt-auto">
                <button @click="expanded = !expanded"
                  class="flex items-center justify-between w-full gap-1.5 text-xs font-bold text-primary-600 hover:text-primary-700 bg-primary-100/40 hover:bg-primary-100 px-3 py-1.5 rounded-lg transition-colors focus:outline-none focus:ring-1 focus:ring-primary-500 focus:ring-offset-1">
                  <span x-text="expanded ? 'Tutup Detail' : 'Lihat Pembimbing & Status'"></span>
                  <i class="ti ti-chevron-down transition-transform duration-300"
                    :class="expanded ? 'rotate-180' : ''"></i>
                </button>
              </div>
            </div>
          </div>

          {{-- KANAN --}}
          <div x-show="expanded" x-collapse
            class="w-full lg:w-5/12 border-t lg:border-t-0 lg:border-l border-gray-100 pt-4 lg:pt-0 lg:pl-6 flex flex-col justify-between"
            style="display: none;">

            <div class="grid grid-cols-2 gap-x-4 gap-y-3 mb-3">
              {{-- Pembimbing 1 --}}
              <div class="flex flex-col">
                <div class="flex justify-between items-center mb-1">
                  <span class="text-[10px] text-gray-400 uppercase font-semibold">Pembimbing 1</span>
                  <span class="text-[9px] font-bold text-success-600 bg-success-50 px-1.5 py-0.5 rounded">Selesai</span>
                </div>
                <span class="text-xs font-semibold text-gray-700 truncate block w-full">Muhammad Labib Jundillah, S.Kom.,
                  M.Kom.</span>
              </div>
              {{-- Pembimbing 2 --}}
              <div class="flex flex-col">
                <div class="flex justify-between items-center mb-1">
                  <span class="text-[10px] text-gray-400 uppercase font-semibold">Pembimbing 2</span>
                  <span class="text-[9px] font-bold text-warning-600 bg-warning-50 px-1.5 py-0.5 rounded">Revisi</span>
                </div>
                <span class="text-xs font-semibold text-gray-700 truncate block w-full">Hario Jati Setyadi, S.Kom.,
                  M.Kom</span>
              </div>
              {{-- Penguji 1 --}}
              <div class="flex flex-col">
                <div class="flex justify-between items-center mb-1">
                  <span class="text-[10px] text-gray-400 uppercase font-semibold">Penguji 1</span>
                  <span class="text-[9px] font-bold text-success-600 bg-success-50 px-1.5 py-0.5 rounded">Selesai</span>
                </div>
                <span class="text-xs font-semibold text-gray-700 truncate block w-full">Riftika Rizawanti, S.Pd.,
                  MCS</span>
              </div>
              {{-- Penguji 2 --}}
              <div class="flex flex-col">
                <div class="flex justify-between items-center mb-1">
                  <span class="text-[10px] text-gray-400 uppercase font-semibold">Penguji 2</span>
                  <span class="text-[9px] font-bold text-gray-400 bg-gray-100 px-1.5 py-0.5 rounded">Menunggu</span>
                </div>
                <span class="text-xs font-semibold text-gray-700 truncate block w-full">Ir. M Ibadurrahman Arrasyid
                  Supriyanto</span>
              </div>
            </div>

            <div class="flex items-center gap-2 px-3 py-2 bg-white border border-gray-200 rounded mt-2 shadow-sm">
              <i class="ti ti-calendar-time text-gray-500 text-xs"></i>
              <div class="flex justify-between w-full text-[10px] sm:text-xs">
                <span class="font-medium text-gray-500">Sisa Waktu</span>
                <span class="font-bold text-gray-800">8 Bulan 20 Hari</span>
              </div>
            </div>
          </div>

        </div>
      </div>

    </div>

    {{-- PAGINATION --}}
    <div class="flex flex-col sm:flex-row items-center justify-between gap-4 pt-4 border-t border-gray-200">
      <p class="text-xs text-gray-500 text-center sm:text-left">
        Menampilkan <span class="font-bold text-gray-700">1</span> sampai <span class="font-bold text-gray-700">2</span>
        dari <span class="font-bold text-gray-700">2</span> data
      </p>

      <div class="flex gap-1.5 sm:gap-2">
        <button
          class="w-8 h-8 sm:w-auto sm:h-auto px-0 sm:px-3 sm:py-2 flex items-center justify-center bg-white border border-gray-200 squircle squircle-md text-gray-400 hover:text-primary-600 hover:border-primary-200 transition-colors disabled:opacity-50">
          <i class="ti ti-chevron-left"></i>
        </button>
        <button
          class="w-8 h-8 sm:w-auto sm:h-auto px-0 sm:px-3 sm:py-2 flex items-center justify-center bg-primary-600 text-white shadow-lg shadow-primary-600/30 squircle squircle-md text-sm font-bold">1</button>
        <button
          class="w-8 h-8 sm:w-auto sm:h-auto px-0 sm:px-3 sm:py-2 flex items-center justify-center bg-white border border-gray-200 squircle squircle-md text-gray-500 hover:text-primary-600 hover:border-primary-200 transition-colors text-sm">2</button>
        <button
          class="w-8 h-8 sm:w-auto sm:h-auto px-0 sm:px-3 sm:py-2 flex items-center justify-center bg-white border border-gray-200 squircle squircle-md text-gray-500 hover:text-primary-600 hover:border-primary-200 transition-colors text-sm">3</button>
        <button
          class="w-8 h-8 sm:w-auto sm:h-auto px-0 sm:px-3 sm:py-2 flex items-center justify-center bg-white border border-gray-200 squircle squircle-md text-gray-400 hover:text-primary-600 hover:border-primary-200 transition-colors">
          <i class="ti ti-chevron-right"></i>
        </button>
      </div>
    </div>

  </div>
@endsection
