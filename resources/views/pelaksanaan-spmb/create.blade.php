<x-layouts.app>
    <div class="mb-6 flex items-center text-sm">
        <a href="{{ route('dashboard') }}" class="text-blue-600 dark:text-blue-400 hover:underline">Dashboard</a>
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mx-2 text-gray-400" fill="none" viewBox="0 0 24 24"
            stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
        </svg>
        <a href="{{ route('pelaksanaan-spmb.index') }}" class="text-blue-600 dark:text-blue-400 hover:underline">Pelaksanaan
            SPMB</a>
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mx-2 text-gray-400" fill="none" viewBox="0 0 24 24"
            stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
        </svg>
        <span class="text-gray-500 dark:text-gray-400">Create</span>
    </div>

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">Tambah Pelaksanaan SPMB</h1>
        <p class="text-gray-600 dark:text-gray-400 mt-1">Tahap 1: input data header SPMB terlebih dahulu.</p>
    </div>

    @if ($errors->any())
        <div class="mb-4 rounded-md bg-red-100 dark:bg-red-900 text-red-700 dark:text-red-200 px-4 py-3">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
        <div class="p-6">
            <form action="{{ route('pelaksanaan-spmb.store') }}" method="POST" class="max-w-3xl">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <x-forms.input label="Judul SPMB" name="judul_spmb" type="text" value="{{ old('judul_spmb') }}" required />
                    </div>
                    <div>
                        <x-forms.input label="Tahun Ajaran" name="tahun_ajaran" type="text" value="{{ old('tahun_ajaran') }}" required />
                    </div>
                    <div>
                        <x-forms.input label="Tahun Data" name="tahun_data" type="number" value="{{ old('tahun_data', date('Y')) }}" required />
                    </div>
                    <div class="flex items-end pb-2">
                        <label class="inline-flex items-center gap-2 text-sm text-gray-700 dark:text-gray-300">
                            <input type="hidden" name="is_published" value="0">
                            <input type="checkbox" name="is_published" value="1" {{ old('is_published') ? 'checked' : '' }}
                                class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                            Publikasikan data
                        </label>
                    </div>
                    <div class="md:col-span-2">
                        <label for="keterangan" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Keterangan</label>
                        <textarea id="keterangan" name="keterangan" rows="3"
                            class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100">{{ old('keterangan') }}</textarea>
                    </div>
                </div>

                <div class="mt-6 flex gap-3">
                    <x-button type="primary">Simpan & Lanjut Isi Detail</x-button>
                    <a href="{{ route('pelaksanaan-spmb.index') }}">
                        <x-button type="secondary">Batal</x-button>
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>
