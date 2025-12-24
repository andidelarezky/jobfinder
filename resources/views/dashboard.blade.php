<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Dashboard
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- DASHBOARD ADMIN --}}
            @if(auth()->user()->role === 'admin')
                <div class="bg-white p-6 shadow rounded">
                    <h3 class="text-lg font-bold mb-2">Dashboard Admin</h3>
                    <p>Kelola data lowongan dan lamaran.</p>

                    <a href="/lowongan" class="text-blue-600 underline">Kelola Lowongan</a><br>
                    <a href="/lamaran" class="text-blue-600 underline">Kelola Lamaran</a>
                </div>
            @endif

            {{-- DASHBOARD PELAMAR --}}
            @if(auth()->user()->role === 'pelamar')
                <div class="bg-white p-6 shadow rounded">
                    <h3 class="text-lg font-bold mb-2">Dashboard Pelamar</h3>
                    <p>Lihat lowongan dan kelola lamaran kamu.</p>

                    <a href="/lowongan" class="text-blue-600 underline">Lihat Lowongan</a><br>
                    <a href="/lamaran" class="text-blue-600 underline">Lamaran Saya</a>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
