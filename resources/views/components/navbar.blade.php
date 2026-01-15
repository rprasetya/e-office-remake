<div class="flex items-center gap-4 w-full">
  <button @click="sidebarOpen = !sidebarOpen"
    class="p-2 -ml-2 rounded-lg text-gray-500 hover:bg-gray-200 hover:text-gray-700 focus:outline-none transition-colors">
    <i class="ti ti-menu-2 text-xl"></i>
  </button>

  <div class="hidden md:flex items-center gap-2 text-sm text-gray-400">
    <a href="https://e-office.ft.unmul.ac.id/mahasiswa/index" class="hover:text-gray-600 cursor-pointer">Dashboard</a>
    <i class="ti ti-chevron-right text-xs"></i>

    <span class="font-medium text-gray-800">
      @yield('breadcrumb_active', 'Halaman Utama')
    </span>
  </div>
</div>

<div class="flex items-center gap-4 shrink-0">
  <button class="relative p-2 text-gray-400 hover:text-primary-600 transition-colors">
    <i class="ti ti-bell text-xl"></i>
    <span class="absolute top-2 right-2 w-2 h-2 bg-red-500 rounded-full border-2 border-white"></span>
  </button>

  <div class="h-6 w-px bg-gray-200"></div>

  <div class="flex items-center gap-3 cursor-pointer">
    <div class="text-right hidden md:block">
      <p class="text-sm font-bold text-gray-800 leading-none">Raya Prasetya</p>
      <p class="text-[10px] font-bold text-gray-400 mt-1 uppercase tracking-wide">Mahasiswa</p>
    </div>
    <div
      class="h-9 w-9 squircle bg-primary-100 border border-primary-200 flex items-center justify-center text-primary-700 font-bold text-sm">
      RP
    </div>
  </div>
</div>
