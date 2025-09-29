@php
    use Illuminate\Support\Facades\Storage;
@endphp

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ $news->title }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <article class="p-6 text-gray-900 dark:text-gray-100">
                    <!-- Article Header -->
                    <header class="mb-8">
                        <div class="flex items-center justify-between mb-4">
                            <span
                                class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                                {{ $news->category }}
                            </span>

                            @php
                                $statusColors = [
                                    'draft' => 'bg-gray-100 text-gray-800',
                                    'published' => 'bg-green-100 text-green-800',
                                    'archived' => 'bg-red-100 text-red-800'
                                ];
                            @endphp

                            @if($news->status !== 'published')
                                <span
                                    class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ $statusColors[$news->status] }}">
                                    {{ ucfirst($news->status) }}
                                </span>
                            @endif
                        </div>

                        <h1 class="text-3xl font-bold text-gray-900 dark:text-gray-100 mb-4">
                            {{ $news->title }}
                        </h1>

                        @if($news->excerpt)
                            <p class="text-xl text-gray-600 dark:text-gray-300 mb-6 leading-relaxed">
                                {{ $news->excerpt }}
                            </p>
                        @endif

                        <div
                            class="flex items-center justify-between border-b border-gray-200 dark:border-gray-700 pb-6">
                            <div class="flex items-center">
                                <div class="flex-shrink-0">
                                    <div
                                        class="w-10 h-10 bg-gray-300 dark:bg-gray-600 rounded-full flex items-center justify-center">
                                        <span class="text-sm font-medium text-gray-700 dark:text-gray-300">
                                            {{ substr($news->author->name, 0, 1) }}
                                        </span>
                                    </div>
                                </div>
                                <div class="ml-4">
                                    <p class="text-sm font-medium text-gray-900 dark:text-gray-100">
                                        {{ $news->author->name }}
                                    </p>
                                    <div class="flex items-center text-sm text-gray-500 dark:text-gray-400">
                                        @if($news->published_at)
                                            <span>Published on {{ $news->published_at->format('F d, Y') }}</span>
                                        @else
                                            <span>Created on {{ $news->created_at->format('F d, Y') }}</span>
                                        @endif

                                        @if($news->updated_at > $news->created_at)
                                            <span class="mx-2">•</span>
                                            <span>Updated {{ $news->updated_at->diffForHumans() }}</span>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <!-- Action Buttons for Author/Admin -->
                            @auth
                                @if($news->canEdit(auth()->user()) || $news->canDelete(auth()->user()))
                                    <div class="flex space-x-2">
                                        @if($news->canEdit(auth()->user()))
                                            <a href="{{ route('news.edit', $news) }}"
                                                class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded text-sm">
                                                Edit Article
                                            </a>
                                        @endif

                                        @if($news->canDelete(auth()->user()))
                                            <form method="post" action="{{ route('news.destroy', $news) }}" class="inline"
                                                onsubmit="return confirm('Are you sure you want to delete this article?')">
                                                @csrf
                                                @method('delete')
                                                <button type="submit"
                                                    class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded text-sm">
                                                    Delete
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                @endif
                            @endauth
                        </div>
                    </header>

                    <!-- Featured Image -->
                    @if($news->featured_image)
                        <div class="mb-8">
                            <img src="{{ Storage::url($news->featured_image) }}" alt="{{ $news->title }}"
                                class="w-full h-auto rounded-lg shadow-lg">
                        </div>
                    @endif

                    <!-- Article Content -->
                    <div class="prose prose-lg max-w-none dark:prose-invert">
                        {!! nl2br(e($news->content)) !!}
                    </div>

                    <!-- Article Footer -->
            </div>

            <!-- Like Section -->
            <div class="mt-8 pt-6 border-t border-gray-200 dark:border-gray-700">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-4">
                        <!-- Like/Unlike Button -->
                        @auth
                            @if($news->isLikedByUser(auth()->user()))
                                <form method="POST" action="{{ route('news.unlike', $news) }}" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="flex items-center space-x-2 px-4 py-2 bg-red-500 hover:bg-red-700 text-white rounded-lg transition-colors duration-200">
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z"
                                                clip-rule="evenodd" />
                                        </svg>
                                        <span>Unlike</span>
                                    </button>
                                </form>
                            @else
                                <form method="POST" action="{{ route('news.like', $news) }}" class="inline">
                                    @csrf
                                    <button type="submit"
                                        class="flex items-center space-x-2 px-4 py-2 bg-gray-200 hover:bg-red-500 hover:text-white text-gray-700 rounded-lg transition-colors duration-200">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                        </svg>
                                        <span>Like</span>
                                    </button>
                                </form>
                            @endif
                        @else
                            <div class="flex items-center space-x-2 text-gray-500">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                </svg>
                                <span>
                                    <a href="{{ route('login') }}" class="text-blue-500 hover:text-blue-700">Login</a>
                                    to like this article
                                </span>
                            </div>
                        @endauth

                        <!-- Likes Count -->
                        <span class="text-gray-600 dark:text-gray-400">
                            {{ $news->likes_count ?? 0 }} {{ ($news->likes_count ?? 0) === 1 ? 'like' : 'likes' }}
                        </span>
                    </div>
                </div>
            </div>

            <footer class="mt-8 pt-6 border-t border-gray-200 dark:border-gray-700">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600 dark:text-gray-400">
                            Article ID: {{ $news->id }} | Slug: {{ $news->slug }}
                        </p>
                    </div>

                    <a href="{{ route('news.index') }}" class="text-blue-600 hover:text-blue-500 text-sm font-medium">
                        ← Back to News
                    </a>
                </div>
            </footer>
            </article>
        </div>
    </div>
    </div>
</x-app-layout>