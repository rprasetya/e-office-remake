@extends('layouts.app')

@section('title', 'Data Proposal - E-Office FT')
@section('breadcrumb_active', 'Data Proposal')

@section('content')
  <div class="flex flex-col h-full overflow-y-auto scrollbar-hide space-y-6">

    <div class="">
      <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
          <h1 class="text-xl font-bold text-gray-800 tracking-tight">Manajemen Proposal</h1>
          <p class="text-xs text-gray-500 mt-1">Kelola data proposal, bimbingan, dan jadwal seminar Anda.</p>
        </div>

        <div
          class="hidden md:flex items-center gap-2 px-4 py-2 bg-emerald-50 text-emerald-700 text-xs font-semibold squircle squircle-md border border-emerald-100">
          <i class="ti ti-quote text-lg"></i>
          <span>"Skripsi yang baik adalah skripsi yang selesai"</span>
        </div>
      </div>
    </div>

    <div class="space-y-6 mx-auto w-full">

      <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <div class="lg:col-span-2" x-data="{ expanded: false }">
          <div class="bg-emerald-50 border border-emerald-100 p-4 squircle squircle-lg relative overflow-hidden transition-all h-full">
            <div class="flex justify-between items-start z-10 relative">
              <div class="flex gap-4">
                <div class="p-2.5 bg-white text-emerald-600 shadow-sm squircle squircle-md h-fit shrink-0">
                  <i class="ti ti-info-circle text-xl"></i>
                </div>
                <div>
                  <h3 class="font-bold text-emerald-900 text-sm">Petunjuk Umum</h3>
                  <div class="text-xs text-emerald-700 mt-1 leading-relaxed space-y-1" x-show="expanded" x-collapse>
                    <p>1. Pastikan Topik/Judul bebas plagiasi dan duplikasi.</p>
                    <p>2. Segera koordinasi dengan Dosen Pembimbing setelah disetujui.</p>
                    <p>3. Surat Ijin Penelitian bisa diajukan minimal sudah memiliki Judul.</p>
                  </div>
                  <p class="text-xs text-emerald-700 mt-1 font-medium" x-show="!expanded">Klik panah untuk melihat petunjuk
                    lengkap...</p>
                </div>
              </div>
              <button @click="expanded = !expanded"
                class="text-emerald-500 hover:text-emerald-700 hover:bg-emerald-100 p-1 rounded-md transition-colors">
                <i class="ti ti-chevron-down transition-transform duration-300" :class="expanded ? 'rotate-180' : ''"></i>
              </button>
            </div>
          </div>
        </div>

        <div class="lg:col-span-1">
          <div
            class="bg-white border border-gray-100 p-4 squircle squircle-lg shadow-sm flex items-center justify-between h-full group hover:border-emerald-200 transition-all relative overflow-hidden">
            <div class="absolute right-0 top-0 w-16 h-16 bg-emerald-50 rounded-bl-full -mr-8 -mt-8 opacity-50"></div>
            <div>
              <p class="text-xs text-gray-500 font-bold uppercase tracking-wider mb-1">Sisa Batas Waktu</p>
              <div class="flex items-baseline gap-1 text-emerald-600">
                <i class="ti ti-clock-hour-4 text-xl"></i>
                <span class="text-2xl font-bold tracking-tight">4 <span
                    class="text-sm font-normal text-gray-400">bln</span> 21 <span
                    class="text-sm font-normal text-gray-400">hari</span></span>
              </div>
            </div>
            <div
              class="h-10 w-10 bg-emerald-50 text-emerald-500 flex items-center justify-center squircle squircle-md z-10">
              <i class="ti ti-hourglass-low text-xl"></i>
            </div>
          </div>
        </div>
      </div>

      <div class="bg-white border border-gray-100 squircle squircle-xl overflow-hidden relative group">
        <div class="h-1.5 w-full bg-emerald-500 absolute top-0 left-0"></div>

        <div class="p-6">
          <div class="flex flex-col md:flex-row gap-4 justify-between items-center mb-8 border-b border-gray-50 pb-6">
            <div class="space-y-3 flex-1">
              <div class="flex items-center gap-3">
                <span
                  class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-emerald-100/20 border border-emerald-100 text-gray-600 text-[10px] font-bold uppercase tracking-wider squircle squircle-sm">
                  <i class="ti ti-file-text"></i> Proposal
                </span>
              </div>

              <h2 class="text-lg md:text-xl font-bold text-gray-800 leading-snug">
                Pengembangan Sistem Informasi Manajemen Katalog pada BUMK Rindang Jaya Kampung Tembudan Menggunakan Metode
                Rapid Application Development (RAD)
              </h2>

              <div class="flex items-center gap-2 text-sm text-gray-500 pt-1">
                <img src="https://ui-avatars.com/api/?name=Farhan+Imannudin&background=random"
                  class="w-5 h-5 rounded-full" alt="Avatar">
                <span class="font-medium text-gray-700">Farhan Imannudin</span>
                <span class="text-gray-300">•</span>
                <span>2309116028</span>
              </div>
            </div>

            <div class="flex flex-col items-center gap-3 shrink-0">
              <div class="text-center">
                <span class="block text-[10px] text-gray-400 uppercase font-bold tracking-wide">Total Nilai</span>
                <span class="text-3xl font-extrabold text-emerald-600">83.45</span>
              </div>
              <span
                class="px-3 py-1 bg-green-50 text-green-600 border border-green-100 text-xs font-bold squircle squircle-md flex items-center gap-1">
                <i class="ti ti-circle-check-filled"></i> Lulus / Selesai
              </span>
            </div>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">

            <div class="space-y-4">
              <h4 class="text-xs font-bold text-gray-400 uppercase tracking-wider flex items-center gap-2">
                <i class="ti ti-chart-pie text-gray-600"></i> Statistik Progress
              </h4>

              <div class="grid grid-cols-2 gap-3">
                <div
                  class="p-3 bg-white squircle squircle-lg border border-gray-100 text-center shadow-sm relative overflow-hidden">
                  <div class="relative z-10">
                    <span class="text-[10px] text-gray-500 font-bold uppercase block mb-1">Bimbingan</span>
                    <div class="flex items-center justify-center gap-1 text-emerald-700 font-bold text-xl">
                      12
                      <span class="text-[10px] font-normal text-gray-400 self-end mb-1">x</span>
                    </div>
                    <div
                      class="mt-1 inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[9px] bg-green-100 text-green-700 font-bold">
                      <i class="ti ti-check"></i> OK
                    </div>
                  </div>
                </div>

                <div
                  class="p-3 bg-white squircle squircle-lg border border-gray-100 text-center shadow-sm relative overflow-hidden">
                  <div class="relative z-10">
                    <span class="text-[10px] text-gray-500 font-bold uppercase block mb-1">Nonton Seminar</span>
                    <div class="flex items-center justify-center gap-1 text-orange-600 font-bold text-xl">
                      21
                      <span class="text-[10px] font-normal text-gray-400 self-end mb-1">x</span>
                    </div>
                    <div
                      class="mt-1 inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[9px] bg-green-100 text-green-700 font-bold">
                      <i class="ti ti-check"></i> OK
                    </div>
                  </div>
                </div>
              </div>

              <a href="#"
                class="flex items-center justify-center gap-2 w-full py-2.5 bg-white border-2 border-dashed border-gray-200 text-gray-500 hover:text-emerald-600 hover:border-emerald-300 hover:bg-emerald-50 font-bold text-sm squircle squircle-md transition-all group/btn">
                <i class="ti ti-external-link group-hover/btn:scale-110 transition-transform"></i>
                Lihat Detail Bimbingan
              </a>
            </div>

            <div class="space-y-4">
              <h4 class="text-xs font-bold text-gray-400 uppercase tracking-wider flex items-center gap-2">
                <i class="ti ti-users text-gray-600"></i> Dosen Pembimbing
              </h4>

              <div class="space-y-3">
                <div
                  class="flex items-start gap-3 p-3 squircle squircle-md border border-transparent hover:border-gray-200 transition-colors">
                  <div
                    class="w-8 h-8 rounded-full bg-white flex items-center justify-center text-xs font-bold text-emerald-600 shadow-sm border border-gray-100 shrink-0">
                    P1
                  </div>
                  <div class="flex-1 min-w-0">
                    <p class="text-xs font-bold text-gray-800 truncate">Muhammad Labib Jundillah, S.Kom., M.Kom.</p>
                    <div class="flex items-center gap-1 mt-1">
                      <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span>
                      <span class="text-[10px] text-gray-500">Status: <span
                          class="text-green-600 font-bold">Disetujui</span></span>
                    </div>
                  </div>
                </div>

                <div
                  class="flex items-start gap-3 p-3 squircle squircle-md border border-transparent hover:border-gray-200 transition-colors">
                  <div
                    class="w-8 h-8 rounded-full bg-white flex items-center justify-center text-xs font-bold text-emerald-600 shadow-sm border border-gray-100 shrink-0">
                    P2
                  </div>
                  <div class="flex-1 min-w-0">
                    <p class="text-xs font-bold text-gray-800 truncate">Vina Zahrotun Kamila, S.Kom, M.Kom</p>
                    <div class="flex items-center gap-1 mt-1">
                      <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span>
                      <span class="text-[10px] text-gray-500">Status: <span
                          class="text-green-600 font-bold">Disetujui</span></span>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="space-y-4">
              <h4 class="text-xs font-bold text-gray-400 uppercase tracking-wider flex items-center gap-2">
                <i class="ti ti-calendar-event text-gray-600"></i> Pelaksanaan Seminar
              </h4>

              <div
                class="p-3 bg-linear-to-br from-emerald-500 to-emerald-600 text-white squircle squircle-md flex items-center gap-3 shadow-sm shadow-emerald-500/20">
                <div class="bg-white/20 p-2 squircle squircle-sm backdrop-blur-sm">
                  <i class="ti ti-calendar text-xl"></i>
                </div>
                <div>
                  <p class="text-[10px] text-white/80 font-bold uppercase">Tanggal Seminar</p>
                  <p class="text-sm font-bold">04 Juni 2025</p>
                </div>
              </div>

              <div class="space-y-2 pt-1 px-3">
                <div class="flex items-center gap-2 text-xs text-gray-600">
                  <i class="ti ti-user-check text-gray-400"></i>
                  <span class="font-semibold">Putut Pamilih Widagdo, S.Kom., M.Kom</span>
                  <span class="text-[9px] px-1.5 py-0.5 text-gray-500 rounded ml-auto">Penguji 1</span>
                </div>
                <div class="border-t border-dashed border-gray-100"></div>
                <div class="flex items-center gap-2 text-xs text-gray-600">
                  <i class="ti ti-user-check text-gray-400"></i>
                  <span class="font-semibold">Hario Jati Setyadi, S.Kom., M.Kom</span>
                  <span class="text-[9px] px-1.5 py-0.5 text-gray-500 rounded ml-auto">Penguji 2</span>
                </div>
              </div>
            </div>

          </div>
        </div>

        <div class="px-6 py-4 border-t border-gray-100 flex flex-col sm:flex-row justify-between items-center gap-4">
          <div class="flex items-center gap-2 text-xs text-gray-400">
            <i class="ti ti-clock-edit"></i>
            <span class="italic">Terakhir diupdate: 2 hari yang lalu</span>
          </div>

          <div class="flex gap-3 w-full sm:w-auto">
            <button
              class="flex-1 sm:flex-none flex items-center justify-center gap-2 px-5 py-2.5 bg-emerald-600 text-white font-bold text-sm squircle squircle-md hover:bg-emerald-700 hover:shadow-lg hover:shadow-emerald-500/20 transition-all active:scale-95">
              <i class="ti ti-printer"></i>
              Cetak Berita Acara
            </button>
          </div>
        </div>
      </div>

    </div>
  </div>
@endsection
