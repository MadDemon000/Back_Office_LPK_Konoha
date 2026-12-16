@extends('layout')

@section('title','Detail Sertifikat - LPK Konoha')

@section('content')

    <div class="mx-auto w-full space-y-6">

        
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <div class="mb-2 flex items-center gap-2">
                    <span class="h-7 w-1 rounded-full bg-[#C82036]"></span>
                    <h1 class="text-2xl font-bold tracking-tight text-[#142344]">
                        Detail Sertifikat
                    </h1>
                </div>
                <p class="ml-3 text-sm text-gray-500">
                    Informasi lengkap sertifikat siswa.
                </p>
            </div>

            
            <a href="{{ route('sertifikasi') }}"
                class="inline-flex items-center gap-2 rounded-lg bg-[#142344] px-4 py-2.5 text-xs font-semibold text-white shadow-sm transition duration-300 hover:-translate-y-0.5 hover:bg-[#C82036] hover:shadow-md">

                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>

                <span>Kembali</span>
            </a>

        </div>

        
        <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

            <div class="border-b border-gray-200 bg-[#142344] px-6 py-5">
                <h2 class="text-lg font-bold text-white">
                    Informasi Sertifikat
                </h2>
                <p class="mt-1 text-sm text-gray-300">
                    LPK Konoha Japanese Language Center
                </p>
            </div>

            <div class="grid grid-cols-1 gap-6 p-6 sm:grid-cols-2">

                <div>
                    <p class="text-sm text-gray-500">Nomor Sertifikat</p>
                    <p class="mt-2 font-semibold text-[#142344]">
                        {{ $sertifikat->nomor_sertifikat }}

                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">ID Siswa</p>
                    <p class="mt-2 font-semibold text-gray-800">
                        {{ $sertifikat->id_siswa }}

                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Nama Siswa</p>
                    <p class="mt-2 font-semibold text-gray-800">
                        {{ $sertifikat->nama }}

                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Tingkat</p>
                    <p class="mt-2 font-semibold text-gray-800">
                        {{ $sertifikat->tingkat }}

                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Tanggal Terbit</p>
                    <p class="mt-2 font-semibold text-gray-800">
                        {{ \Carbon\Carbon::parse($sertifikat->tanggal_terbit)->format('d-m-Y') }}

                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Status</p>
                    <span class="mt-2 inline-flex rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                        Sudah Diterbitkan
                    </span>
                </div>

            </div>

        </div>

    </div>

@endsection

