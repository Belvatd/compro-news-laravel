<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Admin Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-medium mb-6">Statistik Pengguna</h3>

                    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                        <div class="bg-blue-50 p-4 rounded-lg">
                            <h4 class="text-sm font-medium text-blue-800">Total Pengguna</h4>
                            <p class="text-2xl font-bold text-blue-900">{{ $totalUsers }}</p>
                        </div>

                        <div class="bg-green-50 p-4 rounded-lg">
                            <h4 class="text-sm font-medium text-green-800">Admin</h4>
                            <p class="text-2xl font-bold text-green-900">{{ $totalAdmins }}</p>
                        </div>

                        <div class="bg-yellow-50 p-4 rounded-lg">
                            <h4 class="text-sm font-medium text-yellow-800">Editor</h4>
                            <p class="text-2xl font-bold text-yellow-900">{{ $totalEditors }}</p>
                        </div>

                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="text-sm font-medium text-gray-800">Regular User</h4>
                            <p class="text-2xl font-bold text-gray-900">{{ $totalRegularUsers }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-8">
                <a href="{{ route('admin.users') }}"
                    class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    Kelola Pengguna
                </a>
            </div>
        </div>
    </div>
    </div>
    </div>
</x-app-layout>