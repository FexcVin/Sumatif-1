<x-layout>
    <div class="flex flex-col md:flex-row gap-6 items-start">
        <img src="{{ $student['foto'] }}" class="w-64 h-64 object-cover rounded shadow">
        <div>
            <h1 class="text-3xl font-bold">{{ $student['nama'] }}</h1>
            <p class="text-gray-500 mb-2">{{ $student['username'] }}</p>
            <p><strong>Kelas:</strong> {{ $student['kelas'] }}</p>
            <p><strong>Hobi:</strong> {{ $student['hobi'] }}</p>
            <p class="mt-4">{{ $student['deskripsi'] }}</p>
            <x-button href="/students" class="mt-6">Kembali</x-button>
        </div>
    </div>
</x-layout>
