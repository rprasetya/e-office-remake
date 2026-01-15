@extends('layouts.app')

@section('title', 'Template TA - E-Office FT')
@section('breadcrumb_active', 'Template TA')

@section('content')
  <div class="space-y-8 md:space-y-8 pb-10">

    {{-- HEADER --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
      <div>
        <h1 class="text-2xl font-bold text-gray-900 tracking-tight">
          Template Tugas Akhir & Skripsi
        </h1>
        <p class="text-gray-500 text-sm mt-1">
          Prodi Sistem Informasi &bull; Fakultas Teknik
        </p>
      </div>
    </div>

    {{-- INFO BOX --}}
    <div class="squircle squircle-2xl relative overflow-hidden">
      <div class="flex gap-4">
        {{-- Icon Desktop --}}
        <div class="shrink-0 flex mt-0.5 justify-center text-info-600">
          <i class="ti ti-info-circle text-2xl"></i>
        </div>

        <div class="relative z-10">
          <h3 class="text-lg font-bold text-gray-800 mb-3 flex items-center gap-4">
            {{-- Icon Mobile --}}
            {{-- <i class="ti ti-info-circle md:hidden text-info-600 text-xl"></i> --}}
            Petunjuk Umum
          </h3>
          <ul class="space-y-2 text-sm text-gray-600 leading-relaxed list-outside list-disc pl-4 marker:text-info-400">
            <li>Tentukan dahulu <strong>Topik / Judul Tugas Akhir</strong> Anda berdasarkan jenis penelitian yang sudah
              disiapkan dan telah dikoordinasikan dengan Dosen Pembimbing.</li>
            <li>Silahkan download template berdasarkan posisi (Proposal atau Full Skripsi) pada jenis penelitian yang
              sesuai.</li>
            <li>Klik tombol download pada menu untuk mengunduh template, kemudian lakukan penamaan ulang (Rename) file
              sesuai keinginan.</li>
            <li>Untuk penamaan file skripsi sebaiknya tidak menggunakan kalimat ambigu, kasar, atau tidak sopan.</li>
            <li>
              <span class="font-bold text-gray-700 block mb-1">Rekomendasi Nama File:</span>
              <div class="flex flex-col gap-2 items-start">
                <code
                  class="px-2 py-0.5 border border-info-200 rounded text-info-700 text-xs font-mono break-all">Proposal_Nama_Rev1.docx</code>
                <code
                  class="px-2 py-0.5 border border-info-200 rounded text-info-700 text-xs font-mono break-all">Presentasi_NIM_JudulSingkat.pptx</code>
              </div>
            </li>
          </ul>
        </div>
      </div>
    </div>

    {{-- SECTION 1: DOKUMEN WORD --}}
    <div>
      <div class="flex items-center gap-3 mb-4 md:mb-6">
        <div
          class=" bg-primary-50 text-primary-600 flex items-center justify-center squircle squircle-md text-xl">
          <i class="ti ti-file-text"></i>
        </div>
        <h2 class="text-lg font-bold text-gray-800">Template Dokumen (Word)</h2>
      </div>

      {{-- TAMPILAN DESKTOP (TABLE) --}}
      <div class="hidden md:block overflow-x-auto squircle squircle-xl ">
        <table class="w-full text-left border-collapse">
          <thead>
            <tr class="border-b border-gray-100 text-xs font-bold text-gray-400 uppercase tracking-wider">
              <th class="py-3 pl-2 w-10 text-center">No</th>
              <th class="py-3 px-4">Nama Template</th>
              <th class="py-3 px-4">Jenis Penelitian</th>
              <th class="py-3 px-4 text-right">Aksi</th>
            </tr>
          </thead>
          <tbody class="text-sm text-gray-600 divide-y divide-gray-50">
            {{-- Item 1 --}}
            <tr class="group hover:bg-gray-50/80 transition-colors">
              <td class="py-4 pl-2 text-center font-bold text-gray-300">1</td>
              <td class="py-4 px-4 font-medium text-gray-800 group-hover:text-primary-600 transition-colors">
                Template Proposal Tugas Akhir / Skripsi
              </td>
              <td class="py-4 px-4">
                <span
                  class="px-2.5 py-1 text-xs font-bold text-indigo-600 bg-indigo-50 border border-indigo-100 squircle squircle-sm">
                  Analisis & Permodelan
                </span>
              </td>
              <td class="py-4 px-4 text-right">
                <a href="#"
                  class="inline-flex items-center gap-2 px-4 py-2 border border-gray-200 text-gray-600 text-xs font-bold squircle squircle-md hover:border-primary-500 hover:bg-primary-50 hover:text-primary-600 transition-all">
                  <i class="ti ti-download"></i> Download
                </a>
              </td>
            </tr>
            {{-- Item 2 --}}
            <tr class="group hover:bg-gray-50/80 transition-colors">
              <td class="py-4 pl-2 text-center font-bold text-gray-300">2</td>
              <td class="py-4 px-4 font-medium text-gray-800 group-hover:text-primary-600 transition-colors">
                Template Tugas Akhir / Skripsi (Lengkap)
              </td>
              <td class="py-4 px-4">
                <span
                  class="px-2.5 py-1 text-xs font-bold text-indigo-600 bg-indigo-50 border border-indigo-100 squircle squircle-sm">
                  Analisis & Permodelan
                </span>
              </td>
              <td class="py-4 px-4 text-right">
                <a href="#"
                  class="inline-flex items-center gap-2 px-4 py-2 border border-gray-200 text-gray-600 text-xs font-bold squircle squircle-md hover:border-primary-500 hover:bg-primary-50 hover:text-primary-600 transition-all">
                  <i class="ti ti-download"></i> Download
                </a>
              </td>
            </tr>
            {{-- Item 3 --}}
            <tr class="group hover:bg-gray-50/80 transition-colors">
              <td class="py-4 pl-2 text-center font-bold text-gray-300">3</td>
              <td class="py-4 px-4 font-medium text-gray-800 group-hover:text-primary-600 transition-colors">
                Template Proposal Tugas Akhir / Skripsi
              </td>
              <td class="py-4 px-4">
                <span
                  class="px-2.5 py-1 text-xs font-bold text-purple-600 bg-purple-50 border border-purple-100 squircle squircle-sm">
                  Aplikasi / Software
                </span>
              </td>
              <td class="py-4 px-4 text-right">
                <a href="#"
                  class="inline-flex items-center gap-2 px-4 py-2 border border-gray-200 text-gray-600 text-xs font-bold squircle squircle-md hover:border-primary-500 hover:bg-primary-50 hover:text-primary-600 transition-all">
                  <i class="ti ti-download"></i> Download
                </a>
              </td>
            </tr>
            {{-- Item 4 --}}
            <tr class="group hover:bg-gray-50/80 transition-colors">
              <td class="py-4 pl-2 text-center font-bold text-gray-300">4</td>
              <td class="py-4 px-4 font-medium text-gray-800 group-hover:text-primary-600 transition-colors">
                Template Tugas Akhir / Skripsi (Lengkap)
              </td>
              <td class="py-4 px-4">
                <span
                  class="px-2.5 py-1 text-xs font-bold text-purple-600 bg-purple-50 border border-purple-100 squircle squircle-sm">
                  Aplikasi / Software
                </span>
              </td>
              <td class="py-4 px-4 text-right">
                <a href="#"
                  class="inline-flex items-center gap-2 px-4 py-2 border border-gray-200 text-gray-600 text-xs font-bold squircle squircle-md hover:border-primary-500 hover:bg-primary-50 hover:text-primary-600 transition-all">
                  <i class="ti ti-download"></i> Download
                </a>
              </td>
            </tr>
            {{-- Item 5 --}}
            <tr class="group hover:bg-gray-50/80 transition-colors">
              <td class="py-4 pl-2 text-center font-bold text-gray-300">5</td>
              <td class="py-4 px-4 font-medium text-gray-800 group-hover:text-primary-600 transition-colors">
                Buku Panduan Penyusunan Skripsi Fakultas Teknik
              </td>
              <td class="py-4 px-4">
                <span
                  class="px-2.5 py-1 text-xs font-bold text-gray-600 bg-gray-100 border border-gray-200 squircle squircle-sm">
                  Semua Topik
                </span>
              </td>
              <td class="py-4 px-4 text-right">
                <a href="#"
                  class="inline-flex items-center gap-2 px-4 py-2 bg-primary-600 border border-primary-600 text-white text-xs font-bold squircle squircle-md hover:bg-primary-700 hover:border-primary-700 transition-all shadow-primary-600/20">
                  <i class="ti ti-download"></i> Download PDF
                </a>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      {{-- TAMPILAN MOBILE (CARDS) --}}
      <div class="grid grid-cols-1 gap-3 md:hidden">

        {{-- Card 1 --}}
        <div class="bg-white p-4 border border-gray-200 shadow-sm squircle squircle-xl flex flex-col gap-3">
          <div class="flex justify-between items-start">
            <span
              class="px-2.5 py-1 text-[10px] uppercase font-bold text-indigo-600 bg-indigo-50 border border-indigo-100 squircle squircle-sm">
              Analisis & Permodelan
            </span>
            <span class="text-xs font-bold text-gray-300">#1</span>
          </div>
          <h3 class="font-bold text-gray-800 text-sm leading-tight">Template Proposal Tugas Akhir / Skripsi</h3>
          <a href="#"
            class="flex items-center justify-center gap-2 px-4 py-2.5 border border-gray-200 text-gray-600 text-xs font-bold squircle squircle-md hover:border-primary-500 hover:bg-primary-50 hover:text-primary-600 active:bg-primary-50 active:scale-95 transition-all w-full">
            <i class="ti ti-download"></i> Download
          </a>
        </div>

        {{-- Card 2 --}}
        <div class="bg-white p-4 border border-gray-200 shadow-sm squircle squircle-xl flex flex-col gap-3">
          <div class="flex justify-between items-start">
            <span
              class="px-2.5 py-1 text-[10px] uppercase font-bold text-indigo-600 bg-indigo-50 border border-indigo-100 squircle squircle-sm">
              Analisis & Permodelan
            </span>
            <span class="text-xs font-bold text-gray-300">#2</span>
          </div>
          <h3 class="font-bold text-gray-800 text-sm leading-tight">Template Tugas Akhir / Skripsi (Lengkap)</h3>
          <a href="#"
            class="flex items-center justify-center gap-2 px-4 py-2.5 border border-gray-200 text-gray-600 text-xs font-bold squircle squircle-md hover:border-primary-500 hover:bg-primary-50 hover:text-primary-600 active:bg-primary-50 active:scale-95 transition-all w-full">
            <i class="ti ti-download"></i> Download
          </a>
        </div>

        {{-- Card 3 --}}
        <div class="bg-white p-4 border border-gray-200 shadow-sm squircle squircle-xl flex flex-col gap-3">
          <div class="flex justify-between items-start">
            <span
              class="px-2.5 py-1 text-[10px] uppercase font-bold text-purple-600 bg-purple-50 border border-purple-100 squircle squircle-sm">
              Aplikasi / Software
            </span>
            <span class="text-xs font-bold text-gray-300">#3</span>
          </div>
          <h3 class="font-bold text-gray-800 text-sm leading-tight">Template Proposal Tugas Akhir / Skripsi</h3>
          <a href="#"
            class="flex items-center justify-center gap-2 px-4 py-2.5 border border-gray-200 text-gray-600 text-xs font-bold squircle squircle-md hover:border-primary-500 hover:bg-primary-50 hover:text-primary-600 active:bg-primary-50 active:scale-95 transition-all w-full">
            <i class="ti ti-download"></i> Download
          </a>
        </div>

        {{-- Card 4 --}}
        <div class="bg-white p-4 border border-gray-200 shadow-sm squircle squircle-xl flex flex-col gap-3">
          <div class="flex justify-between items-start">
            <span
              class="px-2.5 py-1 text-[10px] uppercase font-bold text-purple-600 bg-purple-50 border border-purple-100 squircle squircle-sm">
              Aplikasi / Software
            </span>
            <span class="text-xs font-bold text-gray-300">#4</span>
          </div>
          <h3 class="font-bold text-gray-800 text-sm leading-tight">Template Tugas Akhir / Skripsi (Lengkap)</h3>
          <a href="#"
            class="flex items-center justify-center gap-2 px-4 py-2.5 border border-gray-200 text-gray-600 text-xs font-bold squircle squircle-md hover:border-primary-500 hover:bg-primary-50 hover:text-primary-600 active:bg-primary-50 active:scale-95 transition-all w-full">
            <i class="ti ti-download"></i> Download
          </a>
        </div>

        {{-- Card 5 (Buku Panduan) --}}
        <div
          class="bg-white p-4 border border-gray-200 shadow-sm squircle squircle-xl flex flex-col gap-3 ring-1 ring-primary-100">
          <div class="flex justify-between items-start">
            <span
              class="px-2.5 py-1 text-[10px] uppercase font-bold text-gray-600 bg-gray-100 border border-gray-200 squircle squircle-sm">
              Semua Topik
            </span>
            <span class="text-xs font-bold text-gray-300">#5</span>
          </div>
          <h3 class="font-bold text-primary-700 text-sm leading-tight">Buku Panduan Penyusunan Skripsi Fakultas Teknik
          </h3>
          <a href="#"
            class="flex items-center justify-center gap-2 px-4 py-2.5 bg-primary-600 border border-primary-600 text-white text-xs font-bold squircle squircle-md hover:bg-primary-700 hover:border-primary-700 active:scale-95 transition-all w-full shadow-lg shadow-primary-600/20">
            <i class="ti ti-download"></i> Download PDF
          </a>
        </div>

      </div>
    </div>


    {{-- SECTION 2: PRESENTASI PPT --}}
    <div>
      <div class="flex items-center gap-3 mb-4 md:mb-6">
        <div
          class=" bg-warning-50 text-warning-600 flex items-center justify-center squircle squircle-md text-xl">
          <i class="ti ti-presentation"></i>
        </div>
        <h2 class="text-lg font-bold text-gray-800">Template Presentasi (PPT)</h2>
      </div>

      {{-- TAMPILAN DESKTOP (TABLE) --}}
      <div class="hidden md:block overflow-x-auto squircle squircle-xl">
        <table class="w-full text-left border-collapse">
          <thead>
            <tr class="border-b border-gray-100 text-xs font-bold text-gray-400 uppercase tracking-wider">
              <th class="py-3 pl-2 w-10 text-center">No</th>
              <th class="py-3 px-4">Nama Template</th>
              <th class="py-3 px-4">Kategori</th>
              <th class="py-3 px-4 text-right">Aksi</th>
            </tr>
          </thead>
          <tbody class="text-sm text-gray-600 divide-y divide-gray-50">
            {{-- Item 1 --}}
            <tr class="group hover:bg-gray-50/80 transition-colors">
              <td class="py-4 pl-2 text-center font-bold text-gray-300">1</td>
              <td class="py-4 px-4 font-medium text-gray-800 group-hover:text-warning-600 transition-colors">
                Standar Presentasi Proposal
              </td>
              <td class="py-4 px-4">
                <span
                  class="px-2.5 py-1 text-xs font-bold text-indigo-600 bg-indigo-50 border border-indigo-100 squircle squircle-sm">
                  Analisis Data
                </span>
              </td>
              <td class="py-4 px-4 text-right">
                <a href="#"
                  class="inline-flex items-center gap-2 px-4 py-2 border border-gray-200 text-gray-600 text-xs font-bold squircle squircle-md hover:border-warning-500 hover:bg-warning-50 hover:text-warning-700 transition-all">
                  <i class="ti ti-download"></i> Download
                </a>
              </td>
            </tr>
            {{-- Item 2 --}}
            <tr class="group hover:bg-gray-50/80 transition-colors">
              <td class="py-4 pl-2 text-center font-bold text-gray-300">2</td>
              <td class="py-4 px-4 font-medium text-gray-800 group-hover:text-warning-600 transition-colors">
                Standar Presentasi Seminar Hasil (Semhas)
              </td>
              <td class="py-4 px-4">
                <span
                  class="px-2.5 py-1 text-xs font-bold text-indigo-600 bg-indigo-50 border border-indigo-100 squircle squircle-sm">
                  Analisis Data
                </span>
              </td>
              <td class="py-4 px-4 text-right">
                <a href="#"
                  class="inline-flex items-center gap-2 px-4 py-2 border border-gray-200 text-gray-600 text-xs font-bold squircle squircle-md hover:border-warning-500 hover:bg-warning-50 hover:text-warning-700 transition-all">
                  <i class="ti ti-download"></i> Download
                </a>
              </td>
            </tr>
            {{-- Item 3 --}}
            <tr class="group hover:bg-gray-50/80 transition-colors">
              <td class="py-4 pl-2 text-center font-bold text-gray-300">3</td>
              <td class="py-4 px-4 font-medium text-gray-800 group-hover:text-warning-600 transition-colors">
                Standar Presentasi Proposal
              </td>
              <td class="py-4 px-4">
                <span
                  class="px-2.5 py-1 text-xs font-bold text-purple-600 bg-purple-50 border border-purple-100 squircle squircle-sm">
                  Aplikasi / Sistem
                </span>
              </td>
              <td class="py-4 px-4 text-right">
                <a href="#"
                  class="inline-flex items-center gap-2 px-4 py-2 border border-gray-200 text-gray-600 text-xs font-bold squircle squircle-md hover:border-warning-500 hover:bg-warning-50 hover:text-warning-700 transition-all">
                  <i class="ti ti-download"></i> Download
                </a>
              </td>
            </tr>
            {{-- Item 4 --}}
            <tr class="group hover:bg-gray-50/80 transition-colors">
              <td class="py-4 pl-2 text-center font-bold text-gray-300">4</td>
              <td class="py-4 px-4 font-medium text-gray-800 group-hover:text-warning-600 transition-colors">
                Standar Presentasi Seminar Hasil (Semhas)
              </td>
              <td class="py-4 px-4">
                <span
                  class="px-2.5 py-1 text-xs font-bold text-purple-600 bg-purple-50 border border-purple-100 squircle squircle-sm">
                  Aplikasi / Sistem
                </span>
              </td>
              <td class="py-4 px-4 text-right">
                <a href="#"
                  class="inline-flex items-center gap-2 px-4 py-2 border border-gray-200 text-gray-600 text-xs font-bold squircle squircle-md hover:border-warning-500 hover:bg-warning-50 hover:text-warning-700 transition-all">
                  <i class="ti ti-download"></i> Download
                </a>
              </td>
            </tr>
            {{-- Item 5 --}}
            <tr class="group hover:bg-gray-50/80 transition-colors">
              <td class="py-4 pl-2 text-center font-bold text-gray-300">5</td>
              <td class="py-4 px-4 font-medium text-gray-800 group-hover:text-warning-600 transition-colors">
                Standar Presentasi Pendadaran
                <p class="text-[11px] text-gray-400 font-normal mt-0.5">Menggunakan template Semhas yang telah direvisi
                </p>
              </td>
              <td class="py-4 px-4">
                <span
                  class="px-2.5 py-1 text-xs font-bold text-gray-600 bg-gray-100 border border-gray-200 squircle squircle-sm">
                  Semua Topik
                </span>
              </td>
              <td class="py-4 px-4 text-right">
                <a href="#"
                  class="inline-flex items-center gap-2 px-4 py-2 border border-gray-200 text-gray-600 text-xs font-bold squircle squircle-md hover:border-warning-500 hover:bg-warning-50 hover:text-warning-700 transition-all">
                  <i class="ti ti-download"></i> Download
                </a>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      {{-- TAMPILAN MOBILE (CARDS) --}}
      <div class="grid grid-cols-1 gap-3 md:hidden">

        {{-- Card 1 --}}
        <div class="bg-white p-4 border border-gray-200 shadow-sm squircle squircle-xl flex flex-col gap-3">
          <div class="flex justify-between items-start">
            <span
              class="px-2.5 py-1 text-[10px] uppercase font-bold text-indigo-600 bg-indigo-50 border border-indigo-100 squircle squircle-sm">
              Analisis Data
            </span>
            <span class="text-xs font-bold text-gray-300">#1</span>
          </div>
          <h3 class="font-bold text-gray-800 text-sm leading-tight">Standar Presentasi Proposal</h3>
          <a href="#"
            class="flex items-center justify-center gap-2 px-4 py-2.5 border border-gray-200 text-gray-600 text-xs font-bold squircle squircle-md hover:border-warning-500 hover:bg-warning-50 hover:text-warning-700 active:bg-warning-50 active:scale-95 transition-all w-full">
            <i class="ti ti-download"></i> Download
          </a>
        </div>

        {{-- Card 2 --}}
        <div class="bg-white p-4 border border-gray-200 shadow-sm squircle squircle-xl flex flex-col gap-3">
          <div class="flex justify-between items-start">
            <span
              class="px-2.5 py-1 text-[10px] uppercase font-bold text-indigo-600 bg-indigo-50 border border-indigo-100 squircle squircle-sm">
              Analisis Data
            </span>
            <span class="text-xs font-bold text-gray-300">#2</span>
          </div>
          <h3 class="font-bold text-gray-800 text-sm leading-tight">Standar Presentasi Seminar Hasil (Semhas)</h3>
          <a href="#"
            class="flex items-center justify-center gap-2 px-4 py-2.5 border border-gray-200 text-gray-600 text-xs font-bold squircle squircle-md hover:border-warning-500 hover:bg-warning-50 hover:text-warning-700 active:bg-warning-50 active:scale-95 transition-all w-full">
            <i class="ti ti-download"></i> Download
          </a>
        </div>

        {{-- Card 3 --}}
        <div class="bg-white p-4 border border-gray-200 shadow-sm squircle squircle-xl flex flex-col gap-3">
          <div class="flex justify-between items-start">
            <span
              class="px-2.5 py-1 text-[10px] uppercase font-bold text-purple-600 bg-purple-50 border border-purple-100 squircle squircle-sm">
              Aplikasi / Sistem
            </span>
            <span class="text-xs font-bold text-gray-300">#3</span>
          </div>
          <h3 class="font-bold text-gray-800 text-sm leading-tight">Standar Presentasi Proposal</h3>
          <a href="#"
            class="flex items-center justify-center gap-2 px-4 py-2.5 border border-gray-200 text-gray-600 text-xs font-bold squircle squircle-md hover:border-warning-500 hover:bg-warning-50 hover:text-warning-700 active:bg-warning-50 active:scale-95 transition-all w-full">
            <i class="ti ti-download"></i> Download
          </a>
        </div>

        {{-- Card 4 --}}
        <div class="bg-white p-4 border border-gray-200 shadow-sm squircle squircle-xl flex flex-col gap-3">
          <div class="flex justify-between items-start">
            <span
              class="px-2.5 py-1 text-[10px] uppercase font-bold text-purple-600 bg-purple-50 border border-purple-100 squircle squircle-sm">
              Aplikasi / Sistem
            </span>
            <span class="text-xs font-bold text-gray-300">#4</span>
          </div>
          <h3 class="font-bold text-gray-800 text-sm leading-tight">Standar Presentasi Seminar Hasil (Semhas)</h3>
          <a href="#"
            class="flex items-center justify-center gap-2 px-4 py-2.5 border border-gray-200 text-gray-600 text-xs font-bold squircle squircle-md hover:border-warning-500 hover:bg-warning-50 hover:text-warning-700 active:bg-warning-50 active:scale-95 transition-all w-full">
            <i class="ti ti-download"></i> Download
          </a>
        </div>

        {{-- Card 5 --}}
        <div class="bg-white p-4 border border-gray-200 shadow-sm squircle squircle-xl flex flex-col gap-3">
          <div class="flex justify-between items-start">
            <span
              class="px-2.5 py-1 text-[10px] uppercase font-bold text-gray-600 bg-gray-100 border border-gray-200 squircle squircle-sm">
              Semua Topik
            </span>
            <span class="text-xs font-bold text-gray-300">#5</span>
          </div>
          <div>
            <h3 class="font-bold text-gray-800 text-sm leading-tight">Standar Presentasi Pendadaran</h3>
            <p class="text-[10px] text-gray-400 font-normal mt-1">Menggunakan template Semhas yang telah direvisi</p>
          </div>
          <a href="#"
            class="flex items-center justify-center gap-2 px-4 py-2.5 border border-gray-200 text-gray-600 text-xs font-bold squircle squircle-md hover:border-warning-500 hover:bg-warning-50 hover:text-warning-700 active:bg-warning-50 active:scale-95 transition-all w-full">
            <i class="ti ti-download"></i> Download
          </a>
        </div>

      </div>

    </div>

  </div>
@endsection
