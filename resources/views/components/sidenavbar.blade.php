<div>
    <!-- ================= NAVBAR ================= -->
    <nav class="fixed top-0 z-50 w-full bg-white border-b border-gray-200">
        <div class="px-3 py-2.5 lg:px-5 lg:pl-3">
            <div class="flex items-center justify-between">

                <!-- Kiri: Tombol Toggle Mobile & Logo LPK -->
                <div class="flex items-center justify-start rtl:justify-end">
                    <button data-drawer-target="logo-sidebar" data-drawer-toggle="logo-sidebar"
                        aria-controls="logo-sidebar" type="button"
                        class="inline-flex items-center p-2 text-sm text-slate-500 rounded-lg sm:hidden hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-slate-200">
                        <span class="sr-only">Buka sidebar</span>
                        <svg class="w-6 h-6" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20">
                            <path clip-rule="evenodd" fill-rule="evenodd"
                                d="M2 4.75A.75.75 0 012.75 4h14.5a.75.75 0 010 1.5H2.75A.75.75 0 012 4.75zm0 10.5a.75.75 0 01.75-.75h7.5a.75.75 0 010 1.5h-7.5a.75.75 0 01-.75-.75zM2 10a.75.75 0 01.75-.75h14.5a.75.75 0 010 1.5H2.75A.75.75 0 012 10z">
                            </path>
                        </svg>
                    </button>

                    <!-- Logo Brand -->
                    <a href="{{ route('dashboard') }}" class="flex items-center ms-2 md:me-24 gap-2.5">
                        <img src="{{ asset('assets/img/logo2.png') }}" class="h-10 sm:h-12 w-auto shrink-0"
                            alt="Logo Konoha">
                        <div class="flex flex-col leading-tight">
                            <div class="flex items-center gap-1">
                                <span class="text-xl font-extrabold tracking-tight text-[#142344]">LPK KONOHA</span>
                            </div>
                            <p
                                class="text-[7px] sm:text-[9px] tracking-[1.5px] sm:tracking-[2px] text-[#c6353b] font-semibold truncate">
                                JAPANESE LANGUAGE CENTER
                            </p>
                            <span class="text-[11px] font-bold text-slate-600 tracking-wider">このは日本語センター</span>
                        </div>
                    </a>
                </div>

                <!-- Kanan: Notifikasi & Profil User -->
                <div class="flex items-center gap-3">
                    <!-- User Profile Dropdown -->
                    <div class="flex items-center ms-2">
                        <button type="button"
                            class="flex items-center gap-3 text-left rounded-lg p-1 hover:bg-slate-50 focus:ring-2 focus:ring-slate-200"
                            aria-expanded="false" data-dropdown-toggle="dropdown-user">
                            <div class="hidden md:block text-right">
                                <p class="text-sm font-semibold text-[#142344]">Admin</p>
                                <p class="text-xs text-slate-500">Kelompok 2</p>
                            </div>
                            <img class="w-9 h-9 rounded-full object-cover border border-slate-300"
                                src="https://ui-avatars.com/api/?name=Admin&background=142344&color=fff"
                                alt="Foto Profil Admin">
                        </button>

                        <!-- Dropdown Menu Profil -->
                        <div class="z-50 hidden my-4 text-base list-none bg-white divide-y divide-slate-100 rounded-lg shadow-lg border border-slate-100"
                            id="dropdown-user">
                            <div class="px-4 py-3">
                                <p class="text-sm font-medium text-slate-900">Admin</p>
                                <p class="text-xs text-slate-500 truncate">kelompok2@lpk-konoha.com</p>
                            </div>
                            <ul class="py-1">
                                {{-- <li><a href="#"
                                        class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-100">Profil
                                        Saya</a></li>
                                <li><a href="#"
                                        class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-100">Pengaturan
                                        Akun</a></li> --}}
                                <li>
                                    <a href="{{ route('logout') }}"
                                        class="block px-4 py-2 text-sm text-[#c6353b] hover:bg-red-50">Keluar</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </nav>

    <!-- ================= SIDEBAR ================= -->
    @php
        $activeClass = 'bg-gradient-to-r from-[#c6353b] to-[#d94e67] text-white shadow-md shadow-[#c6353b]/30';
        $defaultClass = 'text-slate-200 hover:text-white hover:bg-[#1e325c]';

        $activeIcon = 'text-white';
        $defaultIcon = 'text-slate-300 group-hover:text-white';

        $activeBarClass = 'opacity-100 scale-y-100';
        $defaultBarClass = 'opacity-0 scale-y-50';
    @endphp

    <aside id="logo-sidebar"
        class="fixed top-0 left-0 z-40 w-64 h-screen pt-20 transition-transform -translate-x-full bg-[#142344] border-r border-[#0d1933] sm:translate-x-0"
        aria-label="Sidebar">
        <div class="h-full flex flex-col justify-between px-3 pb-5 overflow-y-auto pt-3 bg-[#142344]">
            <ul id="sidebar-menu" class="space-y-1.5 font-medium text-sm">

                <!-- 1. Dashboard -->
                <li class="relative flex items-center">
                    <span
                        class="sidebar-bar absolute -left-3 h-7 w-1 rounded-r-full bg-[#e11d48] shadow-[0_0_10px_rgba(225,29,72,0.8)] transition-all duration-200 {{ request()->routeIs('dashboard') ? $activeBarClass : $defaultBarClass }}"></span>
                    <a href="{{ route('dashboard') }}"
                        class="sidebar-link flex-1 flex items-center px-3.5 py-2.5 rounded-full font-semibold group transition-all {{ request()->routeIs('dashboard') ? $activeClass : $defaultClass }}">
                        <svg class="sidebar-icon w-5 h-5 transition-colors {{ request()->routeIs('dashboard') ? $activeIcon : $defaultIcon }}"
                            fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                        <span class="ms-3">Dashboard</span>
                    </a>
                </li>

                <!-- 2. Siswa -->
                <li class="relative flex items-center">
                    <span
                        class="sidebar-bar absolute -left-3 h-7 w-1 rounded-r-full bg-[#e11d48] shadow-[0_0_10px_rgba(225,29,72,0.8)] transition-all duration-200 {{ request()->routeIs('siswa') ? $activeBarClass : $defaultBarClass }}"></span>
                    <a href="{{ route('siswa.index') }}"
                        class="sidebar-link flex-1 flex items-center px-3.5 py-2.5 rounded-full font-semibold group transition-all {{ request()->routeIs('siswa.index') ? $activeClass : $defaultClass }}">
                        <svg class="sidebar-icon w-5 h-5 transition-colors {{ request()->routeIs('siswa.index') ? $activeIcon : $defaultIcon }}"
                            fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                        <span class="ms-3">Siswa</span>
                    </a>
                </li>

                <!-- 3. Guru -->
                <li class="relative flex items-center">
                    <span
                        class="sidebar-bar absolute -left-3 h-7 w-1 rounded-r-full bg-[#e11d48] shadow-[0_0_10px_rgba(225,29,72,0.8)] transition-all duration-200 {{ request()->routeIs('guru.*') ? $activeBarClass : $defaultBarClass }}"></span>
                    <a href="{{ route('guru.index') }}"
                        class="sidebar-link flex-1 flex items-center px-3.5 py-2.5 rounded-full font-semibold group transition-all {{ request()->routeIs('guru.index') ? $activeClass : $defaultClass }}">
                        <svg class="sidebar-icon w-5 h-5 transition-colors {{ request()->routeIs('guru.index') ? $activeIcon : $defaultIcon }}"
                            fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <span class="ms-3">Guru</span>
                    </a>
                </li>

                <!-- 4. Kelas & Jadwal -->
                <li class="relative flex items-center">
                    <span
                        class="sidebar-bar absolute -left-3 h-7 w-1 rounded-r-full bg-[#e11d48] shadow-[0_0_10px_rgba(225,29,72,0.8)] transition-all duration-200 {{ request()->routeIs('kelas.index') ? $activeBarClass : $defaultBarClass }}"></span>
                    <a href="{{ route('kelas.index') }}"
                        class="sidebar-link flex-1 flex items-center px-3.5 py-2.5 rounded-full font-semibold group transition-all {{ request()->routeIs('kelas.index') ? $activeClass : $defaultClass }}">
                        <svg class="sidebar-icon w-5 h-5 transition-colors {{ request()->routeIs('kelas.index') ? $activeIcon : $defaultIcon }}"
                            fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        <span class="ms-3">Kelas & Jadwal</span>
                    </a>
                </li>

                <!-- 5. Nilai & Absensi -->
                <li class="relative flex items-center">
                    <span
                        class="sidebar-bar absolute -left-3 h-7 w-1 rounded-r-full bg-[#e11d48] shadow-[0_0_10px_rgba(225,29,72,0.8)] transition-all duration-200 {{ request()->routeIs('nilai-absen.index') ? $activeBarClass : $defaultBarClass }}"></span>
                    <a href="{{ route('nilai-absen.index') }}"
                        class="sidebar-link flex-1 flex items-center px-3.5 py-2.5 rounded-full font-semibold group transition-all {{ request()->routeIs('nilai-absen.index') ? $activeClass : $defaultClass }}">
                        <svg class="sidebar-icon w-5 h-5 transition-colors {{ request()->routeIs('nilai-absen.index') ? $activeIcon : $defaultIcon }}"
                            fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                        </svg>
                        <span class="ms-3">Nilai & Absensi</span>
                    </a>
                </li>

                <!-- 6. Sertifikasi -->
                <li class="relative flex items-center">
                    <span
                        class="sidebar-bar absolute -left-3 h-7 w-1 rounded-r-full bg-[#e11d48] shadow-[0_0_10px_rgba(225,29,72,0.8)] transition-all duration-200 {{ request()->routeIs('sertifikasi') ? $activeBarClass : $defaultBarClass }}"></span>
                    <a href="{{ route('sertifikasi') }}"
                        class="sidebar-link flex-1 flex items-center px-3.5 py-2.5 rounded-full font-semibold group transition-all {{ request()->routeIs('sertifikasi') ? $activeClass : $defaultClass }}">
                        <svg class="sidebar-icon w-5 h-5 transition-colors {{ request()->routeIs('sertifikasi') ? $activeIcon : $defaultIcon }}"
                            fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" />
                        </svg>
                        <span class="ms-3">Sertifikasi</span>
                    </a>
                </li>

                <!-- 7. Pembayaran -->
                <li class="relative flex items-center">
                    <span
                        class="sidebar-bar absolute -left-3 h-7 w-1 rounded-r-full bg-[#e11d48] shadow-[0_0_10px_rgba(225,29,72,0.8)] transition-all duration-200 {{ request()->routeIs('pembayaran.*') ? $activeBarClass : $defaultBarClass }}"></span>
                    <a href="{{ route('pembayaran.index') }}"
                        class="sidebar-link flex-1 flex items-center px-3.5 py-2.5 rounded-full font-semibold group transition-all {{ request()->routeIs('pembayaran.*') ? $activeClass : $defaultClass }}">
                        <svg class="sidebar-icon w-5 h-5 transition-colors {{ request()->routeIs('pembayaran.*') ? $activeIcon : $defaultIcon }}"
                            fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        <span class="ms-3">Pembayaran</span>
                    </a>
                </li>

            </ul>

            <!-- Motto LPK di Bagian Bawah Sidebar -->
            <div class="mt-auto pt-9 pb-2 px-2 text-center select-none">
                <div class="relative border border-slate-500/40 rounded-xl pt-7 pb-3.5 px-3 bg-[#142344]/60">
                    <div class="absolute -top-5 left-1/2 -translate-x-1/2 bg-[#142344] px-2 text-4xl leading-none">
                        🌸
                    </div>

                    <p class="text-xs leading-relaxed text-slate-200 font-normal">
                        &ldquo;Disiplin, Terampil, Mandiri,<br>dan Berdaya Saing Global&rdquo;
                    </p>
                    <p class="text-[10.5px] text-slate-400 mt-1">
                        (Motto LPK)
                    </p>
                </div>
            </div>
        </div>
    </aside>

    <!-- Script Fallback untuk Menu yang Masih Menggunakan href="#" -->
    @push('script')
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const items = document.querySelectorAll('#sidebar-menu > li');
                const activeClasses = [
                    'bg-gradient-to-r',
                    'from-[#c6353b]',
                    'to-[#d94e67]',
                    'text-white',
                    'shadow-md',
                    'shadow-[#c6353b]/30'
                ];
                const defaultClasses = [
                    'text-slate-200',
                    'hover:text-white',
                    'hover:bg-[#1e325c]'
                ];

                items.forEach(item => {
                    const link = item.querySelector('.sidebar-link');
                    if (!link) return;

                    link.addEventListener('click', function() {
                        items.forEach(otherItem => {
                            const otherLink = otherItem.querySelector('.sidebar-link');
                            const otherIcon = otherItem.querySelector('.sidebar-icon');
                            const otherBar = otherItem.querySelector('.sidebar-bar');

                            if (otherLink) {
                                otherLink.classList.remove(...activeClasses);
                                otherLink.classList.add(...defaultClasses);
                            }
                            if (otherIcon) {
                                otherIcon.classList.remove('text-white');
                                otherIcon.classList.add('text-slate-300',
                                    'group-hover:text-white');
                            }
                            if (otherBar) {
                                otherBar.classList.remove('opacity-100', 'scale-y-100');
                                otherBar.classList.add('opacity-0', 'scale-y-50');
                            }
                        });

                        this.classList.remove(...defaultClasses);
                        this.classList.add(...activeClasses);

                        const activeIcon = this.querySelector('.sidebar-icon');
                        if (activeIcon) {
                            activeIcon.classList.remove('text-slate-300', 'group-hover:text-white');
                            activeIcon.classList.add('text-white');
                        }

                        const activeBar = item.querySelector('.sidebar-bar');
                        if (activeBar) {
                            activeBar.classList.remove('opacity-0', 'scale-y-50');
                            activeBar.classList.add('opacity-100', 'scale-y-100');
                        }
                    });
                });
            });
        </script>
    @endpush
</div>
