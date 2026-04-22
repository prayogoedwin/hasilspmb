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
        <span class="text-gray-500 dark:text-gray-400">Edit</span>
    </div>

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">Edit Pelaksanaan SPMB</h1>
        <p class="text-gray-600 dark:text-gray-400 mt-1">Tahap 2: tambahkan detail rekap dinamis.</p>
    </div>

    @if (session('status'))
        <div class="mb-4 rounded-md bg-green-100 dark:bg-green-900 text-green-700 dark:text-green-200 px-4 py-3">
            {{ session('status') }}
        </div>
    @endif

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
            <form action="{{ route('pelaksanaan-spmb.update', $pelaksanaanSpmb) }}" method="POST">
                @csrf
                @method('PUT')
                @php($submitLabel = 'Update')
                @include('pelaksanaan-spmb._form')
            </form>
        </div>
    </div>
</x-layouts.app>
