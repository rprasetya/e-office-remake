@extends('layouts.app')

@section('title', 'Jadwal Seminar - E-Office FT')
@section('breadcrumb_active', 'Jadwal Seminar')

@section('content')
  <div class="space-y-6 max-w-7xl mx-auto" x-data="{ currentFilter: 'all' }">

    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
      <div>
        <h1 class="text-2xl font-bold text-gray-900 tracking-tight">
          Jadwal Seminar
        </h1>
        <p class="text-gray-500 text-sm mt-1">
          Jadwal pelaksanaan Seminar Proposal, Seminar Hasil, dan Sidang Pendadaran.
        </p>
      </div>
    </div>

    <div
      class="bg-linear-to-br from-primary-600 to-primary-800 rounded-2xl p-5 text-white shadow-lg relative overflow-hidden">
      <i class="ti ti-calendar-event absolute -right-6 -bottom-6 text-9xl text-white/10 rotate-12"></i>
      <h4 class="font-bold text-lg mb-2 relative z-10">Ingin Daftar Seminar?</h4>
      <p class="text-primary-100 text-xs mb-4 leading-relaxed relative z-10 max-w-[90%]">
        Pastikan berkas sudah lengkap sebelum mendaftar seminar atau sidang.
      </p>
      <a href="#"
        class="inline-block px-4 py-2 bg-white/20 hover:bg-white text-white hover:text-primary-700 text-xs font-bold rounded-lg backdrop-blur-sm transition-all relative z-10 border border-white/30">
        Daftar Sekarang
      </a>
    </div>


    <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
      <button @click="currentFilter = 'all'"
        :class="currentFilter === 'all' ? 'ring-2 ring-primary-500 bg-primary-100/20' :
            'bg-primary-100/20 hover:bg-gray-50'"
        class="flex items-center gap-3 p-3 rounded-xl border border-gray-200 shadow-sm transition-all group">
        <div
          class="w-8 h-8 rounded-lg bg-primary-100 text-primary-600 flex items-center justify-center group-hover:bg-primary-100 transition-all">
          <i class="ti ti-layout-grid"></i>
        </div>
        <div class="text-left">
          <div class="text-xs text-gray-400 font-medium group-hover:text-primary-600">Total Agenda</div>
          <div class="text-sm font-bold text-gray-800">42 Sesi</div>
        </div>
      </button>

      <button @click="currentFilter = 'proposal'"
        :class="currentFilter === 'proposal' ? 'ring-2 ring-emerald-500 bg-emerald-50' : 'bg-white hover:bg-emerald-50/50'"
        class="flex items-center gap-3 p-3 rounded-xl border border-gray-200 shadow-sm transition-all group">
        <div class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-600 flex items-center justify-center">
          <span class="text-xs font-bold">P</span>
        </div>
        <div class="text-left">
          <div class="text-xs text-gray-400 font-medium group-hover:text-emerald-600">Proposal</div>
          <div class="text-sm font-bold text-gray-800">18 Sesi</div>
        </div>
      </button>

      <button @click="currentFilter = 'hasil'"
        :class="currentFilter === 'hasil' ? 'ring-2 ring-blue-500 bg-blue-50' : 'bg-white hover:bg-blue-50/50'"
        class="flex items-center gap-3 p-3 rounded-xl border border-gray-200 shadow-sm transition-all group">
        <div class="w-8 h-8 rounded-lg bg-blue-100 text-blue-600 flex items-center justify-center">
          <span class="text-xs font-bold">H</span>
        </div>
        <div class="text-left">
          <div class="text-xs text-gray-400 font-medium group-hover:text-blue-600">Semhas</div>
          <div class="text-sm font-bold text-gray-800">12 Sesi</div>
        </div>
      </button>

      <button @click="currentFilter = 'sidang'"
        :class="currentFilter === 'sidang' ? 'ring-2 ring-red-500 bg-red-50' : 'bg-white hover:bg-red-50/50'"
        class="flex items-center gap-3 p-3 rounded-xl border border-gray-200 shadow-sm transition-all group">
        <div class="w-8 h-8 rounded-lg bg-red-100 text-red-600 flex items-center justify-center">
          <span class="text-xs font-bold">S</span>
        </div>
        <div class="text-left">
          <div class="text-xs text-gray-400 font-medium group-hover:text-red-600">Sidang</div>
          <div class="text-sm font-bold text-gray-800">12 Sesi</div>
        </div>
      </button>
    </div>

    <div class="grid grid-cols-1 gap-6 items-start">
      <div class="space-y-4">
        <div class="">
          <div class="flex justify-between items-baseline mb-4">
            <h3 class="font-bold text-gray-800">Agenda Terdekat</h3>
            <a href="#" class="text-xs text-primary-600 hover:underline">Lihat Semua</a>
          </div>

          <div class="space-y-4 relative">
            <div class="absolute left-4.75 top-2 bottom-2 w-0.5  z-0"></div>

            <div class="relative z-10">
              <div class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2 inline-block pr-2">
                Hari Ini</div>

              <div
                class="group bg-white rounded-xl p-3 border border-blue-200 shadow-sm hover:shadow-md transition-all flex gap-3 cursor-pointer">
                <div
                  class="w-12 h-12 bg-blue-50 rounded-lg flex flex-col items-center justify-center shrink-0 border border-blue-100">
                  <span class="text-[10px] uppercase font-bold text-blue-400 leading-none">Jan</span>
                  <span class="text-lg font-bold text-blue-700 leading-none">14</span>
                </div>
                <div>
                  <span
                    class="inline-flex items-center px-1.5 py-0.5 rounded text-[9px] font-bold uppercase bg-blue-50 text-blue-700 border border-blue-100 mb-1">
                    Semhas
                  </span>
                  <h4 class="text-sm font-bold text-gray-900 leading-tight group-hover:text-blue-600 transition-colors">
                    Viandra Trilia Arinzha
                  </h4>
                  <div class="flex items-center gap-2 mt-1 text-xs text-gray-500">
                    <i class="ti ti-clock"></i> 09:00 WITA
                    <span class="text-gray-300">|</span>
                    <i class="ti ti-map-pin"></i> R. D209
                  </div>
                </div>
              </div>
            </div>

            <div class="relative z-10 pt-2">
              <div class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2 inline-block pr-2">
                Besok</div>

              <div
                class="group bg-white rounded-xl p-3 border border-gray-100 hover:border-emerald-200 shadow-sm hover:shadow-md transition-all flex gap-3 cursor-pointer mb-3">
                <div
                  class="w-12 h-12 bg-gray-50 rounded-lg flex flex-col items-center justify-center shrink-0 group-hover:bg-emerald-50 transition-colors">
                  <span class="text-[10px] uppercase font-bold text-gray-400 leading-none">Jan</span>
                  <span class="text-lg font-bold text-gray-700 leading-none">15</span>
                </div>
                <div>
                  <span
                    class="inline-flex items-center px-1.5 py-0.5 rounded text-[9px] font-bold uppercase bg-emerald-50 text-emerald-700 border border-emerald-100 mb-1">
                    Proposal
                  </span>
                  <h4
                    class="text-sm font-bold text-gray-900 leading-tight group-hover:text-emerald-600 transition-colors">
                    Aufa Tri Hapsari
                  </h4>
                  <div class="flex items-center gap-2 mt-1 text-xs text-gray-500">
                    <i class="ti ti-clock"></i> 10:00 WITA
                    <span class="text-gray-300">|</span>
                    <span class="truncate max-w-20">R. D202</span>
                  </div>
                </div>
              </div>

              <div
                class="group bg-white rounded-xl p-3 border border-gray-100 hover:border-red-200 shadow-sm hover:shadow-md transition-all flex gap-3 cursor-pointer mb-3">
                <div
                  class="w-12 h-12 bg-gray-50 rounded-lg flex flex-col items-center justify-center shrink-0 group-hover:bg-red-50 transition-colors">
                  <span class="text-[10px] uppercase font-bold text-gray-400 leading-none">Jan</span>
                  <span class="text-lg font-bold text-gray-700 leading-none">15</span>
                </div>
                <div>
                  <span
                    class="inline-flex items-center px-1.5 py-0.5 rounded text-[9px] font-bold uppercase bg-red-50 text-red-700 border border-red-100 mb-1">
                    Sidang
                  </span>
                  <h4 class="text-sm font-bold text-gray-900 leading-tight group-hover:text-red-600 transition-colors">
                    Sela Putri Ismalia
                  </h4>
                  <div class="flex items-center gap-2 mt-1 text-xs text-gray-500">
                    <i class="ti ti-clock"></i> 13:00 WITA
                    <span class="text-gray-300">|</span>
                    <span>R. D209</span>
                  </div>
                </div>
              </div>

              <div
                class="group bg-white rounded-xl p-3 border border-gray-100 hover:border-red-200 shadow-sm hover:shadow-md transition-all flex gap-3 cursor-pointer">
                <div
                  class="w-12 h-12 bg-gray-50 rounded-lg flex flex-col items-center justify-center shrink-0 group-hover:bg-red-50 transition-colors">
                  <span class="text-[10px] uppercase font-bold text-gray-400 leading-none">Jan</span>
                  <span class="text-lg font-bold text-gray-700 leading-none">15</span>
                </div>
                <div>
                  <span
                    class="inline-flex items-center px-1.5 py-0.5 rounded text-[9px] font-bold uppercase bg-red-50 text-red-700 border border-red-100 mb-1">
                    Sidang
                  </span>
                  <h4 class="text-sm font-bold text-gray-900 leading-tight group-hover:text-red-600 transition-colors">
                    Ryanda Putra Nasrullah
                  </h4>
                  <div class="flex items-center gap-2 mt-1 text-xs text-gray-500">
                    <i class="ti ti-clock"></i> 14:30 WITA
                    <span class="text-gray-300">|</span>
                    <span>R. D205</span>
                  </div>
                </div>
              </div>

            </div>
          </div>

          <button
            class="w-full mt-5 py-3 text-sm text-gray-500 bg-gray-100 rounded-lg hover:bg-gray-200 hover:text-gray-800 transition-colors font-medium border border-transparent hover:border-gray-200">
            Lihat Jadwal Lengkap
          </button>
        </div>
      </div>

      <div class="rounded-2xl h-full">
        <div class="flex justify-between items-center">
          <h3 class="font-bold text-2xl text-gray-800">Kalender Seminar</h3>

          <div class="flex justify-end items-center mb-4">
            <div class="flex gap-1 text-xs font-medium bg-gray-200 p-1 rounded-lg">
              <button class="px-3 py-1  shadow-sm rounded text-gray-800">Bulan</button>
              <button class="px-3 py-1 text-gray-500 hover:text-gray-800">Minggu</button>
              <button class="px-3 py-1 text-gray-500 hover:text-gray-800">Hari</button>
            </div>
          </div>
        </div>

        <div class="flex justify-end mb-4">
          <div class="flex items-center w-fit bg-gray-50 rounded-xl border border-gray-100 shadow-sm">
            <button
              class="w-10 h-10 flex items-center justify-center hover:bg-gray-200 squircle squircle-md text-gray-500 transition-colors">
              <i class="ti ti-chevron-left"></i>
            </button>
            <div class="flex items-center gap-2 px-2">
              <i class="ti ti-calendar text-primary-600"></i>
              <span class="text-sm font-bold text-gray-700">Januari 2026</span>
            </div>
            <button
              class="w-10 h-10 flex items-center justify-center hover:bg-gray-200 squircle squircle-md text-gray-500 transition-colors">
              <i class="ti ti-chevron-right"></i>
            </button>
          </div>
        </div>

        <div class="rounded-lg overflow-hidden">
          <div class="grid grid-cols-7 bg-gray-100 text-center py-2">
            <span class="text-xs font-semibold text-red-400">Min</span>
            <span class="text-xs font-semibold text-gray-400">Sen</span>
            <span class="text-xs font-semibold text-gray-400">Sel</span>
            <span class="text-xs font-semibold text-gray-400">Rab</span>
            <span class="text-xs font-semibold text-gray-400">Kam</span>
            <span class="text-xs font-semibold text-gray-400">Jum</span>
            <span class="text-xs font-semibold text-red-400">Sab</span>
          </div>

          <div class="grid grid-cols-7 auto-rows-[100px] text-sm">

            <div class="p-2 border-b border-r border-white  text-gray-300 ">28</div>
            <div class="p-2 border-b border-r border-white  text-gray-300">29</div>
            <div class="p-2 border-b border-r border-white  text-gray-300">30</div>
            <div class="p-2 border-b border-r border-white  text-gray-300">31</div>

            <div class="p-2 border-b border-r border-white  hover:bg-gray-50 transition-colors group relative">
              <span class="font-medium text-gray-700">1</span>
              <div class="text-[9px] text-center text-gray-300 mt-4 italic">Tahun Baru</div>
            </div>

            <div class="p-2 border-b border-r border-white  hover:bg-gray-50 transition-colors">
              <span class="font-medium text-gray-700">2</span>
            </div>

            <div class="p-2 border-b border-white  ">
              <span class="font-medium text-red-500">3</span>
            </div>


            <div class="p-2 border-b border-r border-white ">
              <span class="font-medium text-red-500">4</span>
            </div>
            <div class="p-2 border-b border-r border-white  hover:bg-gray-50"><span class="text-gray-700">5</span></div>

            <div class="p-1 border-b border-r border-white  hover:bg-gray-50 relative group">
              <span class="text-gray-700 block px-1">6</span>
              <div
                class="bg-emerald-100 text-emerald-700 text-[10px] px-1.5 py-0.5 rounded border border-emerald-200 truncate mt-1 cursor-pointer hover:bg-emerald-200 transition-colors">
                09:00 - Raya Prasetya
              </div>
              <div
                class="bg-blue-100 text-blue-700 text-[10px] px-1.5 py-0.5 rounded border border-blue-200 truncate mt-1 cursor-pointer hover:bg-blue-200 transition-colors">
                10:00 - Alisya Nisrina Sativa
              </div>
            </div>

            <div class="p-1 border-b border-r border-white  hover:bg-gray-50 relative group">
              <span class="text-gray-700 block px-1">7</span>
              <div
                class="bg-blue-100 text-blue-700 text-[10px] px-1.5 py-0.5 rounded border border-blue-200 truncate mt-1 cursor-pointer hover:bg-blue-200 transition-colors">
                13:00 - Dimas A.
              </div>
              <div
                class="bg-red-100 text-red-700 text-[10px] px-1.5 py-0.5 rounded border border-red-200 truncate mt-0.5 cursor-pointer hover:bg-red-200 transition-colors">
                15:00 - Siti N.
              </div>
            </div>

            <div class="p-2 border-b border-r border-white  hover:bg-gray-50"><span class="text-gray-700">8</span></div>
            <div class="p-2 border-b border-r border-white  hover:bg-gray-50"><span class="text-gray-700">9</span></div>
            <div class="p-2 border-b border-white "><span class="text-red-500">10</span></div>


            <div class="p-2 border-b border-r border-white "><span class="text-red-500">11</span></div>
            <div class="p-2 border-b border-r border-white  hover:bg-gray-50"><span class="text-gray-700">12</span>
            </div>
            <div class="p-2 border-b border-r border-white  hover:bg-gray-50"><span class="text-gray-700">13</span>
            </div>

            <div class="p-1 border-b border-r border-white bg-white hover:bg-gray-200 relative group">
              <span
                class="flex items-center justify-center w-6 h-6 rounded-full bg-primary-600 text-white font-bold text-xs shadow-sm ml-0.5 mt-0.5">14</span>
              <div
                class="bg-blue-100 text-blue-700 text-[10px] px-1.5 py-0.5 rounded border border-blue-200 truncate mt-1 cursor-pointer hover:bg-blue-200 transition-colors font-medium">
                09:00 - Viandra
              </div>
            </div>

            <div class="p-1 border-b border-r border-white  hover:bg-gray-50 relative group">
              <span class="text-gray-700 block px-1">15</span>
              <div class="space-y-0.5 max-h-17.5 overflow-y-auto no-scrollbar">
                <div
                  class="bg-emerald-100 text-emerald-700 text-[10px] px-1.5 py-0.5 rounded border border-emerald-200 truncate cursor-pointer hover:bg-emerald-200">
                  10:00 - Aufa T.
                </div>
                <div
                  class="bg-red-100 text-red-700 text-[10px] px-1.5 py-0.5 rounded border border-red-200 truncate cursor-pointer hover:bg-red-200">
                  13:00 - Sela P.
                </div>
                <div
                  class="bg-red-100 text-red-700 text-[10px] px-1.5 py-0.5 rounded border border-red-200 truncate cursor-pointer hover:bg-red-200">
                  14:30 - Ryanda
                </div>
              </div>
            </div>

            <div class="p-2 border-b border-r border-white  hover:bg-gray-50"><span class="text-gray-700">16</span>
            </div>
            <div class="p-2 border-b border-white "><span class="text-red-500">17</span>
            </div>


            <div class="p-2 border-b border-r border-white "><span class="text-red-500">18</span></div>
            <div class="p-2 border-b border-r border-white  hover:bg-gray-50"><span class="text-gray-700">19</span>
            </div>
            <div class="p-2 border-b border-r border-white  hover:bg-gray-50"><span class="text-gray-700">20</span>
            </div>
            <div class="p-2 border-b border-r border-white  hover:bg-gray-50"><span class="text-gray-700">21</span>
            </div>
            <div class="p-2 border-b border-r border-white  hover:bg-gray-50"><span class="text-gray-700">22</span>
            </div>
            <div class="p-2 border-b border-r border-white  hover:bg-gray-50"><span class="text-gray-700">23</span>
            </div>
            <div class="p-2 border-b border-white "><span class="text-red-500">24</span>
            </div>


            <div class="p-2 border-r border-white "><span class="text-red-500">25</span>
            </div>
            <div class="p-2 border-r border-white  hover:bg-gray-50"><span class="text-gray-700">26</span>
            </div>
            <div class="p-2 border-r border-white  hover:bg-gray-50"><span class="text-gray-700">27</span>
            </div>
            <div class="p-2 border-r border-white  hover:bg-gray-50"><span class="text-gray-700">28</span>
            </div>
            <div class="p-2 border-r border-white  hover:bg-gray-50"><span class="text-gray-700">29</span>
            </div>
            <div class="p-2 border-r border-white  hover:bg-gray-50"><span class="text-gray-700">30</span>
            </div>
            <div class="p-2 "><span class="text-red-500">31</span></div>

          </div>

        </div>
      </div>


    </div>
  </div>
@endsection
