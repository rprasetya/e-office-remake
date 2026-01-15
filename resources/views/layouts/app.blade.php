<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'E-Office FT')</title>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
  <style>
    .scrollbar-hide::-webkit-scrollbar {
      display: none;
    }

    .scrollbar-hide {
      -ms-overflow-style: none;
      scrollbar-width: none;
    }

    .squircle {
      border-radius: 12px;
    }

    [x-cloak] {
      display: none !important;
    }
  </style>
</head>

<body class="font-sans antialiased text-gray-900 bg-gray-100">

  <div x-data="{
      sidebarOpen: window.innerWidth >= 1024,
      isMobile: window.innerWidth < 1024,
      init() {
          window.addEventListener('resize', () => {
              this.isMobile = window.innerWidth < 1024;
              // Reset ke default jika resize ekstrem
              if (this.isMobile) this.sidebarOpen = false;
              else this.sidebarOpen = true;
          });
      }
  }" class="relative flex h-screen overflow-hidden bg-gray-100">

    {{-- 1. BACKDROP (Mobile Only) --}}
    <div x-show="sidebarOpen && isMobile" x-transition:enter="transition-opacity ease-linear duration-300"
      x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
      x-transition:leave="transition-opacity ease-linear duration-300" x-transition:leave-start="opacity-100"
      x-transition:leave-end="opacity-0" @click="sidebarOpen = false" class="fixed inset-0 z-20 bg-black/50 lg:hidden">
    </div>

    {{-- 2. SIDEBAR --}}
    <aside
      :class="isMobile
          ?
          (sidebarOpen ? 'translate-x-0 w-64' : '-translate-x-full w-64') :
          (sidebarOpen ? 'w-64' : 'w-20') /* Disini kuncinya: w-20 saat collapse desktop */"
      class="fixed inset-y-0 left-0 flex flex-col transition-all duration-300 bg-gray-100 border-r border-gray-200 
                      lg:static lg:translate-x-0 shadow-xl lg:shadow-none z-40">

      {{-- Header Sidebar --}}
      <div class="flex items-center h-16 border-b border-gray-200 shrink-0 transition-all duration-300"
        :class="sidebarOpen ? 'justify-center px-4' : 'justify-center px-0'">

        {{-- Logo / Judul --}}
        <span class="font-bold text-xl text-primary-600 whitespace-nowrap overflow-hidden transition-all duration-300"
          x-show="sidebarOpen || isMobile">
          E-Office FT
        </span>

        {{-- Logo Mini (Opsional: Muncul saat sidebar kecil) --}}
        <span class="font-bold text-xl text-primary-600 lg:block hidden" x-show="!sidebarOpen && !isMobile">
          FT
        </span>

      </div>

      {{-- Isi Menu --}}
      <div class="flex-1 overflow-y-auto overflow-x-hidden scrollbar-hide py-4" :class="sidebarOpen ? 'px-3' : 'px-2'">
        @include('components.sidebar')
      </div>

    </aside>

    {{-- 3. MAIN CONTENT --}}
    <main class="flex-1 flex flex-col h-screen overflow-hidden relative w-full transition-all duration-300">

      {{-- Header Navbar --}}
      <header
        class="h-16 bg-gray-100 border-b border-gray-200 flex items-center justify-between px-4 sm:px-6 shrink-0 z-10">
        <div class="flex items-center gap-4">
          <button @click="sidebarOpen = !sidebarOpen"
            class="p-2 -ml-2 rounded-md text-gray-600 hover:bg-gray-100 transition-colors">
            <i class="ti ti-menu-2 text-xl"></i>
          </button>
          <h2 class="font-semibold text-gray-800 text-sm md:text-base truncate">
            @yield('breadcrumb_active', 'Dashboard')
          </h2>
        </div>
        <div class="flex items-center gap-3">
          <div
            class="w-8 h-8 rounded-full bg-primary-100 text-primary-600 flex items-center justify-center text-xs font-bold">
            RP
          </div>
        </div>
      </header>

      {{-- Content Body --}}
      <div class="flex-1 overflow-y-auto p-6 scrollbar-hide">
        @yield('content')
      </div>
    </main>
  </div>
</body>

</html>
