<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Detail User: ') . $user->name }}
            </h2>
            <div class="space-x-2">
                <a href="{{ route('admin.users.edit', $user) }}"
                    class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    <i class="fas fa-edit mr-2"></i>Edit
                </a>
                <a href="{{ route('admin.users.index') }}"
                    class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                    <i class="fas fa-arrow-left mr-2"></i>Kembali
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- User Info Card -->
                <div class="lg:col-span-1">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 text-gray-900">
                            <div class="text-center mb-6">
                                <div
                                    class="h-24 w-24 rounded-full bg-gray-300 flex items-center justify-center mx-auto mb-4">
                                    <span class="text-2xl font-medium text-gray-700">
                                        {{ strtoupper(substr($user->name, 0, 2)) }}
                                    </span>
                                </div>
                                <h3 class="text-xl font-semibold">{{ $user->name }}</h3>
                                <p class="text-gray-600">{{ $user->email }}</p>
                                <div class="mt-3">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                                        @if($user->role === 'admin') bg-red-100 text-red-800
                                        @elseif($user->role === 'editor') bg-yellow-100 text-yellow-800
                                        @else bg-green-100 text-green-800 @endif">
                                        {{ ucfirst($user->role) }}
                                    </span>
                                </div>
                            </div>

                            <div class="border-t pt-6">
                                <dl class="space-y-3">
                                    <div>
                                        <dt class="text-sm font-medium text-gray-500">Bergabung</dt>
                                        <dd class="text-sm text-gray-900">{{ $user->created_at->format('d M Y H:i') }}
                                        </dd>
                                    </div>
                                    <div>
                                        <dt class="text-sm font-medium text-gray-500">Terakhir Update</dt>
                                        <dd class="text-sm text-gray-900">{{ $user->updated_at->format('d M Y H:i') }}
                                        </dd>
                                    </div>
                                    <div>
                                        <dt class="text-sm font-medium text-gray-500">Status</dt>
                                        <dd class="text-sm text-gray-900">
                                            @if($user->id_user === auth()->id())
                                                <span class="text-blue-600">Anda</span>
                                            @else
                                                <span class="text-green-600">Aktif</span>
                                            @endif
                                        </dd>
                                    </div>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- User Activity & Statistics -->
                <div class="lg:col-span-2">
                    <div class="space-y-6">
                        <!-- Statistics Cards -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                                <div class="p-4">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0">
                                            <i class="fas fa-newspaper text-blue-600 text-2xl"></i>
                                        </div>
                                        <div class="ml-3">
                                            <p class="text-sm font-medium text-gray-500">Total Berita</p>
                                            <p class="text-2xl font-semibold text-gray-900">{{ $user->news()->count() }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                                <div class="p-4">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0">
                                            <i class="fas fa-eye text-green-600 text-2xl"></i>
                                        </div>
                                        <div class="ml-3">
                                            <p class="text-sm font-medium text-gray-500">Berita Published</p>
                                            <p class="text-2xl font-semibold text-gray-900">
                                                {{ $user->news()->where('status', 'published')->count() }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                                <div class="p-4">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0">
                                            <i class="fas fa-edit text-yellow-600 text-2xl"></i>
                                        </div>
                                        <div class="ml-3">
                                            <p class="text-sm font-medium text-gray-500">Draft</p>
                                            <p class="text-2xl font-semibold text-gray-900">
                                                {{ $user->news()->where('status', 'draft')->count() }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Recent News -->
                        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                            <div class="p-6">
                                <h3 class="text-lg font-medium text-gray-900 mb-4">Berita Terbaru</h3>
                                @if($user->news()->exists())
                                    <div class="space-y-3">
                                        @foreach($user->news()->latest()->take(5)->get() as $news)
                                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                                <div class="flex-1">
                                                    <h4 class="text-sm font-medium text-gray-900">{{ $news->title }}</h4>
                                                    <p class="text-xs text-gray-500">
                                                        {{ $news->created_at->format('d M Y H:i') }}</p>
                                                </div>
                                                <div class="flex items-center space-x-2">
                                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium
                                                                @if($news->status === 'published') bg-green-100 text-green-800
                                                                @else bg-yellow-100 text-yellow-800 @endif">
                                                        {{ ucfirst($news->status) }}
                                                    </span>
                                                    <a href="{{ route('news.show', $news) }}"
                                                        class="text-blue-600 hover:text-blue-900">
                                                        <i class="fas fa-external-link-alt text-xs"></i>
                                                    </a>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                    @if($user->news()->count() > 5)
                                        <div class="mt-4 text-center">
                                            <a href="{{ route('news.manage') }}?author={{ $user->id_user }}"
                                                class="text-blue-600 hover:text-blue-900 text-sm">
                                                Lihat semua berita ({{ $user->news()->count() }})
                                            </a>
                                        </div>
                                    @endif
                                @else
                                    <p class="text-gray-500 text-center py-4">Belum ada berita yang dibuat</p>
                                @endif
                            </div>
                        </div>

                        <!-- Role Permissions -->
                        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                            <div class="p-6">
                                <h3 class="text-lg font-medium text-gray-900 mb-4">Hak Akses Role:
                                    {{ ucfirst($user->role) }}</h3>
                                <div class="space-y-2">
                                    @if($user->role === 'admin')
                                        <div class="flex items-center text-green-600">
                                            <i class="fas fa-check-circle mr-2"></i>
                                            <span class="text-sm">Mengelola semua user</span>
                                        </div>
                                        <div class="flex items-center text-green-600">
                                            <i class="fas fa-check-circle mr-2"></i>
                                            <span class="text-sm">Mengelola semua berita</span>
                                        </div>
                                        <div class="flex items-center text-green-600">
                                            <i class="fas fa-check-circle mr-2"></i>
                                            <span class="text-sm">Akses admin dashboard</span>
                                        </div>
                                    @elseif($user->role === 'editor')
                                        <div class="flex items-center text-green-600">
                                            <i class="fas fa-check-circle mr-2"></i>
                                            <span class="text-sm">Membuat berita baru</span>
                                        </div>
                                        <div class="flex items-center text-green-600">
                                            <i class="fas fa-check-circle mr-2"></i>
                                            <span class="text-sm">Mengedit berita sendiri</span>
                                        </div>
                                        <div class="flex items-center text-red-600">
                                            <i class="fas fa-times-circle mr-2"></i>
                                            <span class="text-sm">Tidak bisa mengelola user</span>
                                        </div>
                                    @else
                                        <div class="flex items-center text-green-600">
                                            <i class="fas fa-check-circle mr-2"></i>
                                            <span class="text-sm">Melihat berita yang dipublikasi</span>
                                        </div>
                                        <div class="flex items-center text-red-600">
                                            <i class="fas fa-times-circle mr-2"></i>
                                            <span class="text-sm">Tidak bisa membuat berita</span>
                                        </div>
                                        <div class="flex items-center text-red-600">
                                            <i class="fas fa-times-circle mr-2"></i>
                                            <span class="text-sm">Tidak bisa mengelola user</span>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>