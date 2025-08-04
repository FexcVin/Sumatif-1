<x-layout>
    <h1 class="text-2xl font-bold mb-6">Daftar Siswa</h1>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach ($students as $student)
            <div class="border rounded p-4 shadow bg-white">
                <img src="{{ $student['foto'] }}" class="w-full h-48 object-cover rounded mb-4">
                <h2 class="text-xl font-semibold">{{ $student['nama'] }}</h2>
                <p class="text-gray-500">{{ $student['username'] }}</p>
                <p class="mt-2">{{ $student['deskripsi'] }}</p>
                <x-button :href="'/students/' . $student['id']" class="mt-4">Lihat Profil</x-button>
            </div>
        @endforeach
    </div>
</x-layout>
