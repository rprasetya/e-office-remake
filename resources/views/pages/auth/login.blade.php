@extends('layouts.guest')

@section('title', 'Login - E-OFFICE FT')

@section('content')
  <div class="w-full max-w-md p-3">

    <div class="text-center space-y-2">
      <img src="{{ asset('images/logo-unmul.png') }}" alt="Logo Unmul"
        class="h-20 mx-auto mb-6 drop-shadow-sm transition-all duration-500">

      <h1 class="text-2xl font-bold text-gray-900 tracking-tight">
        E-OFFICE FT
      </h1>
      <p class="text-sm font-medium text-gray-500 tracking-wide uppercase">
        Universitas Mulawarman
      </p>
    </div>

    <div class="p-6 relative z-10">

      <form onsubmit="event.preventDefault(); window.location.href = '{{ route('mahasiswa.lihat_judul_skripsi') }}';" class="space-y-5">
        @csrf

        <div class="space-y-1.5">
          <label for="username" class="block text-xs font-bold text-gray-500 ml-1 uppercase tracking-wider">
            Akun AIS / User ID
          </label>
          <input type="text" id="username" name="username" value="2109116059"
            class="w-full px-4 py-3 bg-gray-50 border-transparent text-gray-900 placeholder-gray-400 rounded-xl focus:outline-none focus:bg-white focus:ring-1 focus:ring-primary-500 focus:border-primary-800 transition-all duration-200"
            required>
        </div>

        <div class="relative" x-data="{ show: false }">
          <label for="password" class="block text-xs font-bold text-gray-500 ml-1 mb-1.5 uppercase tracking-wider">
            Password
          </label>
          <div class="relative">
            <input :type="show ? 'text' : 'password'" id="password" name="password" value="password123"
              class="w-full pl-4 pr-12 py-3 bg-gray-50 border-transparent text-gray-900 tracking-widest rounded-xl focus:outline-none focus:bg-white focus:ring-1 focus:ring-primary-500 focus:border-primary-800 transition-all duration-200"
              required>
            <button type="button" @click="show = !show"
              class="absolute inset-y-0 right-0 flex items-center px-4 text-gray-500 hover:text-gray-700 focus:outline-none cursor-pointer transition-colors duration-200">
              <i class="ti text-xl" :class="show ? 'ti-eye text-primary-600' : 'ti-eye-off'"></i>
            </button>
          </div>
        </div>

        <div class="pt-2">
          <div class="grid grid-cols-[1.5fr_1fr] gap-3">

            <div class="relative" x-data="{ open: false, val: 'mahasiswa', label: 'Mahasiswa' }" @click.outside="open = false">

              <input type="hidden" name="role" :value="val">

              <button type="button" @click="open = !open"
                class="w-full h-full px-4 py-3 bg-gray-50 text-left flex items-center justify-between rounded-xl hover:bg-gray-100 focus:ring-1 focus:ring-primary-500 transition-all duration-200 group">
                <span x-text="label" class="text-gray-900 text-sm"></span>
                <svg class="w-4 h-4 text-gray-400 transform transition-transform duration-200"
                  :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"></path>
                </svg>
              </button>

              <div x-show="open" x-transition:enter="transition ease-out duration-100"
                x-transition:enter-start="transform opacity-0 scale-95"
                x-transition:enter-end="transform opacity-100 scale-100"
                x-transition:leave="transition ease-in duration-75"
                x-transition:leave-start="transform opacity-100 scale-100"
                x-transition:leave-end="transform opacity-0 scale-95"
                class="absolute bottom-full mb-2 w-full bg-white rounded-xl shadow-xl shadow-gray-200/50 border border-gray-100 overflow-hidden origin-bottom z-50"
                style="display: none;">

                <div @click="val = 'mahasiswa'; label = 'Mahasiswa'; open = false"
                  class="px-4 py-3 hover:bg-primary-500 cursor-pointer text-sm font-medium text-gray-700 hover:text-white transition-colors border-b border-gray-50">
                  <span>Mahasiswa</span>
                </div>
                <div @click="val = 'dosen'; label = 'Dosen'; open = false"
                  class="px-4 py-3 hover:bg-primary-500 cursor-pointer text-sm font-medium text-gray-700 hover:text-white transition-colors border-b border-gray-50">
                  <span>Dosen</span>
                </div>
                <div @click="val = 'staff'; label = 'Staff'; open = false"
                  class="px-4 py-3 hover:bg-primary-500 cursor-pointer text-sm font-medium text-gray-700 hover:text-white transition-colors">
                  <span>Staff</span>
                </div>
              </div>
            </div>

            <button type="submit"
              class="flex items-center justify-center cursor-pointer w-full px-6 py-3 bg-success-800 hover:bg-success-900 text-white font-bold text-sm squircle squircle-lg shadow-lg shadow-success-900/20 transform active:scale-[0.96] transition-all duration-200">
              Masuk
            </button>
          </div>
        </div>
      </form>
    </div>

    <div class="mt-8 text-center">
      <p class="text-[10px] text-gray-400 uppercase tracking-widest">
        &copy; {{ date('Y') }} Fakultas Teknik Universitas Mulawarman
      </p>
    </div>
  </div>
@endsection
