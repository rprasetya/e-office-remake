<div x-data="{
    currentUrl: window.location.href.split(/[?#]/)[0],

    isActive(url) {
        if (url.endsWith('#')) return false;
        return this.currentUrl === url.split(/[?#]/)[0];
    },

    hasActiveChild(el) {
        return Array.from(el.querySelectorAll('a')).some(a => {
            if (a.href.endsWith('#')) return false;
            return a.href.split(/[?#]/)[0] === this.currentUrl;
        });
    }
}" class="flex flex-col h-full space-y-2">

  {{-- MENU LINK TUNGGAL --}}

  {{-- 1. Judul TA --}}
  <a href="{{ route('mahasiswa.lihat_judul_skripsi') }}"
    :class="[
        isActive($el.href) ? 'text-primary-500 font-bold bg-primary-50' :
        'text-gray-600 hover:text-primary-500 hover:bg-gray-50',
        sidebarOpen ? 'justify-start px-3' : 'justify-center px-0'
    ]"
    class="flex items-center gap-3 py-3 squircle squircle-md transition-all duration-200 group relative"
    title="Judul Tugas Akhir">

    {{-- UPDATED: text-lg (mobile) -> md:text-xl (desktop) --}}
    <i class="ti ti-book-2 text-lg md:text-xl shrink-0 transition-transform duration-200"
      :class="!sidebarOpen && 'group-hover:scale-110'"></i>

    {{-- UPDATED: text-sm (mobile) -> md:text-base (desktop) --}}
    <span class="truncate text-sm md:text-base font-medium whitespace-nowrap transition-all duration-300 origin-left"
      x-show="sidebarOpen" x-transition:enter="transition ease-out duration-100"
      x-transition:enter-start="opacity-0 scale-90" x-transition:enter-end="opacity-100 scale-100">
      Judul Tugas Akhir
    </span>
  </a>

  {{-- 2. Template --}}
  <a href="{{ route('mahasiswa.lihat_template_skripsi') }}"
    :class="[
        isActive($el.href) ? 'text-primary-500 font-bold bg-primary-50' :
        'text-gray-600 hover:text-primary-500 hover:bg-gray-50',
        sidebarOpen ? 'justify-start px-3' : 'justify-center px-0'
    ]"
    class="flex items-center gap-3 py-3 squircle squircle-md transition-all duration-200 group" title="Template TA">

    <i class="ti ti-download text-lg md:text-xl shrink-0 transition-transform duration-200"
      :class="!sidebarOpen && 'group-hover:scale-110'"></i>

    <span class="truncate text-sm md:text-base font-medium whitespace-nowrap transition-all duration-300 origin-left"
      x-show="sidebarOpen" x-transition:enter="transition ease-out duration-100"
      x-transition:enter-start="opacity-0 scale-90" x-transition:enter-end="opacity-100 scale-100">
      Template TA
    </span>
  </a>

  {{-- 3. Jadwal --}}
  <a href="{{ route('mahasiswa.lihat_jadwal_skripsi') }}"
    :class="[
        isActive($el.href) ? 'text-primary-500 font-bold bg-primary-50' :
        'text-gray-600 hover:text-primary-500 hover:bg-gray-50',
        sidebarOpen ? 'justify-start px-3' : 'justify-center px-0'
    ]"
    class="flex items-center gap-3 py-3 squircle squircle-md transition-all duration-200 group" title="Jadwal Seminar">

    <i class="ti ti-calendar text-lg md:text-xl shrink-0 transition-transform duration-200"
      :class="!sidebarOpen && 'group-hover:scale-110'"></i>

    <span class="truncate text-sm md:text-base font-medium whitespace-nowrap transition-all duration-300 origin-left"
      x-show="sidebarOpen" x-transition:enter="transition ease-out duration-100"
      x-transition:enter-start="opacity-0 scale-90" x-transition:enter-end="opacity-100 scale-100">
      Jadwal Seminar
    </span>
  </a>

  {{-- DROPDOWN: TUGAS AKHIRKU --}}
  <div x-data="{
      expanded: false,
      init() {
          const isChildActive = this.hasActiveChild($el);
          if (isChildActive) {
              this.expanded = true;
          } else {
              const stored = localStorage.getItem('sidebar_tugas_akhir_expanded');
              if (stored !== null) this.expanded = JSON.parse(stored);
          }
          this.$watch('expanded', value => localStorage.setItem('sidebar_tugas_akhir_expanded', value));
      }
  }" x-init="init()" class="relative">

    <button @click="if(!sidebarOpen) { sidebarOpen = true; expanded = true; } else { expanded = !expanded; }"
      class="flex items-center gap-3 transition-all group relative text-gray-600 hover:bg-gray-200 py-3 squircle squircle-md w-full"
      :class="sidebarOpen ? 'justify-between px-3' : 'justify-center px-0'" title="Tugas Akhirku">

      <div class="flex items-center gap-3 overflow-hidden">
        <i class="ti ti-briefcase text-lg md:text-xl shrink-0"></i>
        {{-- UPDATED: text-sm (mobile) -> md:text-base (desktop) --}}
        <span class="font-bold text-sm md:text-base whitespace-nowrap truncate tracking-wide" x-show="sidebarOpen">
          Tugas Akhirku
        </span>
      </div>

      <i class="ti ti-chevron-down text-xs transition-transform duration-300" x-show="sidebarOpen"
        :class="expanded ? 'rotate-180' : ''">
      </i>
    </button>

    {{-- Dropdown Content --}}
    <div x-show="expanded && sidebarOpen" x-collapse x-cloak class="mt-1 space-y-1 pl-0">

      {{-- Sub Item 1 --}}
      <a href="{{ route('mahasiswa.lihat_bimbingan_skripsi') }}"
        :class="isActive($el.href) ? 'text-primary-500 bg-primary-50 font-bold' :
            'text-gray-600 hover:text-primary-500 hover:bg-primary-50'"
        class="flex items-center gap-3 py-2 squircle squircle-md transition-colors pl-10 pr-3">
        {{-- UPDATED Sub Icon: text-base (mobile) -> md:text-lg (desktop) --}}
        <i class="ti ti-list text-base md:text-lg opacity-70 shrink-0"></i>
        {{-- UPDATED Sub Text: text-xs (mobile) -> md:text-sm (desktop) --}}
        <span class="truncate text-xs md:text-sm">Bimbingan</span>
      </a>

      {{-- Sub Item 2 --}}
      <a href="{{ route('mahasiswa.lihat_data_proposal') }}"
        :class="isActive($el.href) ? 'text-primary-500 bg-primary-50 font-bold' :
            'text-gray-500 hover:text-primary-500 hover:bg-primary-50'"
        class="flex items-center gap-3 py-2 squircle squircle-md transition-colors pl-10 pr-3">
        <i class="ti ti-chart-bar text-base md:text-lg opacity-70 shrink-0"></i>
        <span class="truncate text-xs md:text-sm">Data Proposal</span>
      </a>

      {{-- Sub Item 3 --}}
      <a href="{{ route('mahasiswa.lihat_data_hasil') }}"
        :class="isActive($el.href) ? 'text-primary-500 bg-primary-50 font-bold' :
            'text-gray-500 hover:text-primary-500 hover:bg-primary-50'"
        class="flex items-center gap-3 py-2 squircle squircle-md transition-colors pl-10 pr-3">
        <i class="ti ti-checkbox text-base md:text-lg opacity-70 shrink-0"></i>
        <span class="truncate text-xs md:text-sm">Data Hasil</span>
      </a>

      {{-- Sub Item 4 --}}
      <a href="{{ route('mahasiswa.lihat_data_pendadaran') }}"
        :class="isActive($el.href) ? 'text-primary-500 bg-primary-50 font-bold' :
            'text-gray-600 hover:text-primary-500 hover:bg-primary-50'"
        class="flex items-center gap-3 py-2 squircle squircle-md transition-colors pl-10 pr-3">
        <i class="ti ti-user-circle text-base md:text-lg opacity-70 shrink-0"></i>
        <span class="truncate text-xs md:text-sm">Data Pendadaran</span>
      </a>
    </div>
  </div>

  {{-- DROPDOWN: LAYANAN --}}
  <div x-data="{
      expanded: false,
      init() {
          const isChildActive = this.hasActiveChild($el);
          if (isChildActive) {
              this.expanded = true;
          } else {
              const stored = localStorage.getItem('sidebar_layanan_expanded');
              if (stored !== null) this.expanded = JSON.parse(stored);
          }
          this.$watch('expanded', value => localStorage.setItem('sidebar_layanan_expanded', value));
      }
  }" x-init="init()" class="relative">

    <button @click="if(!sidebarOpen) { sidebarOpen = true; expanded = true; } else { expanded = !expanded; }"
      class="flex items-center gap-3 transition-all group relative text-gray-600 hover:bg-gray-200 py-3 squircle squircle-md w-full"
      :class="sidebarOpen ? 'justify-between px-3' : 'justify-center px-0'" title="Layanan Gears-FT">

      <div class="flex items-center gap-3 overflow-hidden">
        <i class="ti ti-apps text-lg md:text-xl shrink-0"></i>
        <span class="font-bold text-sm md:text-base whitespace-nowrap truncate tracking-wide" x-show="sidebarOpen">
          Layanan Gears-FT
        </span>
      </div>

      <i class="ti ti-chevron-down text-xs transition-transform duration-300" x-show="sidebarOpen"
        :class="expanded ? 'rotate-180' : ''">
      </i>
    </button>

    <div x-show="expanded && sidebarOpen" x-collapse x-cloak class="mt-1 space-y-1 pl-0">
      <a href="{{ route('mahasiswa.aplikasi') }}"
        :class="isActive($el.href) ? 'text-primary-500 bg-primary-50 font-bold' :
            'text-gray-500 hover:text-primary-500 hover:bg-primary-50'"
        class="flex items-center gap-3 py-2 squircle squircle-md transition-colors pl-10 pr-3">
        <i class="ti ti-exchange text-base md:text-lg opacity-70 shrink-0"></i>
        <span class="truncate text-xs md:text-sm">Pindah Aplikasi</span>
      </a>
    </div>
  </div>

  {{-- BOTTOM LOGOUT --}}
  <div class="mt-auto pt-4 border-t border-gray-200">
    <a href="{{ url('/') }}" :class="sidebarOpen ? 'justify-start px-3' : 'justify-center px-0'"
      class="flex items-center gap-3 py-3 hover:bg-gray-200 text-danger-600 hover:bg-danger-50 squircle squircle-md transition-colors w-full"
      title="Keluar">
      <i class="ti ti-logout text-lg md:text-xl shrink-0"></i>
      <span class="font-medium text-sm md:text-base whitespace-nowrap truncate" x-show="sidebarOpen">Keluar</span>
    </a>
  </div>

</div>
