@extends('frontend.layouts.app')

@section('title', 'Blog')

@section('content')
<!-- Breadcrumb -->
<div class="bg-gray-100 py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="flex" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-3">
                <li class="inline-flex items-center">
                    <a href="{{ route('home') }}" class="text-gray-700 hover:text-blue-600">
                        <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"></path>
                        </svg>
                        Home
                    </a>
                </li>
                <li>
                    <div class="flex items-center">
                        <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        <span class="ml-1 text-gray-500 md:ml-2">Blog</span>
                    </div>
                </li>
            </ol>
        </nav>
    </div>
</div>

<!-- Hero Section -->
<section class="relative bg-gradient-to-r from-blue-600 to-blue-800 text-white py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <h1 class="text-5xl font-bold mb-4">Our Blog</h1>
            <p class="text-xl text-blue-100 max-w-3xl mx-auto">Insights, updates, and news from KPPN Freeport Indonesia</p>
        </div>
    </div>
</section>

<!-- Filter Section -->
<section class="bg-white py-6 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <form method="GET" action="{{ route('blog.index') }}" class="flex flex-col sm:flex-row gap-4">
            <div class="flex-1">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search articles..." class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
            <div>
                <select name="category" class="w-full sm:w-auto px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">All Categories</option>
                    @if(isset($categories))
                        @foreach($categories as $cat)
                        <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                        @endforeach
                    @endif
                </select>
            </div>
            <button type="submit" class="px-6 py-2 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition">
                Search
            </button>
            @if(request()->hasAny(['search', 'category']))
            <a href="{{ route('blog.index') }}" class="px-6 py-2 bg-gray-200 text-gray-700 font-semibold rounded-lg hover:bg-gray-300 transition">
                Clear
            </a>
            @endif
        </form>
    </div>
</section>

<!-- Blog Grid -->
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @if($posts->count() > 0)
        <div class="grid grid-cols-1 gap-8 mb-12">
            @foreach($posts as $index => $post)
            @if($index === 0 && !request()->has('search') && !request()->has('category'))
            <!-- Featured Post -->
            <article class="bg-white rounded-lg overflow-hidden shadow-xl hover:shadow-2xl transition duration-300">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-0">
                    @if($post->featured_image)
                    <div class="relative h-96 lg:h-auto overflow-hidden">
                        <img src="{{ Storage::url($post->featured_image) }}" alt="{{ $post->title }}" class="w-full h-full object-cover transform hover:scale-110 transition duration-300">
                        <div class="absolute top-4 left-4">
                            <span class="px-3 py-1 bg-blue-600 text-white text-sm font-semibold rounded-full">Featured</span>
                        </div>
                    </div>
                    @endif
                    <div class="p-8 flex flex-col justify-center">
                        <div class="flex items-center text-sm text-gray-600 mb-4">
                            <span>{{ $post->published_at->format('M d, Y') }}</span>
                            @if($post->category)
                            <span class="mx-2">•</span>
                            <span class="text-blue-600">{{ $post->category }}</span>
                            @endif
                            @if($post->author)
                            <span class="mx-2">•</span>
                            <span>{{ $post->author }}</span>
                            @endif
                        </div>
                        <h2 class="text-3xl font-bold text-gray-900 mb-4 hover:text-blue-600 transition">
                            <a href="{{ route('blog.show', $post->slug) }}">{{ $post->title }}</a>
                        </h2>
                        @if($post->excerpt)
                        <p class="text-gray-600 mb-6 text-lg">{{ $post->excerpt }}</p>
                        @endif
                        <div class="flex items-center justify-between">
                            <a href="{{ route('blog.show', $post->slug) }}" class="inline-flex items-center text-blue-600 hover:text-blue-700 font-semibold">
                                Read More
                                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </a>
                            @if($post->reading_time)
                            <span class="text-sm text-gray-500">{{ $post->reading_time }} min read</span>
                            @endif
                        </div>
                    </div>
                </div>
            </article>
            @else
            <!-- Regular Post -->
            <article class="bg-white rounded-lg overflow-hidden shadow-lg hover:shadow-2xl transition duration-300">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-0">
                    @if($post->featured_image)
                    <div class="relative h-64 md:h-auto overflow-hidden">
                        <img src="{{ Storage::url($post->featured_image) }}" alt="{{ $post->title }}" class="w-full h-full object-cover transform hover:scale-110 transition duration-300">
                    </div>
                    @endif
                    <div class="p-6 md:col-span-2 flex flex-col justify-center">
                        <div class="flex items-center text-sm text-gray-600 mb-3">
                            <span>{{ $post->published_at->format('M d, Y') }}</span>
                            @if($post->category)
                            <span class="mx-2">•</span>
                            <span class="px-2 py-1 bg-blue-100 text-blue-700 rounded text-xs">{{ $post->category }}</span>
                            @endif
                            @if($post->author)
                            <span class="mx-2">•</span>
                            <span>{{ $post->author }}</span>
                            @endif
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-3 hover:text-blue-600 transition">
                            <a href="{{ route('blog.show', $post->slug) }}">{{ $post->title }}</a>
                        </h3>
                        @if($post->excerpt)
                        <p class="text-gray-600 mb-4">{{ Str::limit($post->excerpt, 150) }}</p>
                        @endif
                        <div class="flex items-center justify-between">
                            <a href="{{ route('blog.show', $post->slug) }}" class="inline-flex items-center text-blue-600 hover:text-blue-700 font-semibold">
                                Read More
                                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </a>
                            @if($post->reading_time)
                            <span class="text-sm text-gray-500">{{ $post->reading_time }} min read</span>
                            @endif
                        </div>
                    </div>
                </div>
            </article>
            @endif
            @endforeach
        </div>

        <!-- Pagination -->
        @if($posts->hasPages())
        <div class="mt-8">
            {{ $posts->links() }}
        </div>
        @endif

        @else
        <!-- Empty State -->
        <div class="text-center py-16">
            <svg class="mx-auto h-24 w-24 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path>
            </svg>
            <h3 class="mt-4 text-2xl font-semibold text-gray-900">No posts found</h3>
            <p class="mt-2 text-gray-600">
                @if(request()->hasAny(['search', 'category']))
                Try adjusting your search or filters.
                @else
                Check back later for our latest insights and updates.
                @endif
            </p>
            @if(request()->hasAny(['search', 'category']))
            <a href="{{ route('blog.index') }}" class="mt-4 inline-block px-6 py-3 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition">
                View All Posts
            </a>
            @endif
        </div>
        @endif
    </div>
</section>

<!-- Newsletter Section -->
<section class="py-16 bg-white">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div class="bg-gradient-to-r from-blue-600 to-blue-800 rounded-2xl p-12">
            <h2 class="text-3xl font-bold text-white mb-4">Subscribe to Our Newsletter</h2>
            <p class="text-blue-100 mb-8">Get the latest updates and insights delivered to your inbox</p>
            <form method="POST" action="{{ route('contact') }}" class="flex flex-col sm:flex-row gap-4 max-w-md mx-auto">
                @csrf
                <input type="email" name="email" placeholder="Enter your email" required class="flex-1 px-4 py-3 rounded-lg focus:ring-2 focus:ring-white focus:outline-none">
                <button type="submit" class="px-6 py-3 bg-white text-blue-600 font-semibold rounded-lg hover:bg-gray-100 transition">
                    Subscribe
                </button>
            </form>
        </div>
    </div>
</section>

<!-- Categories Sidebar (Optional - can be added to sidebar) -->
@if(isset($popularPosts) && $popularPosts->count() > 0)
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-3xl font-bold text-gray-900 mb-8">Popular Posts</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($popularPosts as $popularPost)
            <article class="bg-white rounded-lg overflow-hidden shadow-md hover:shadow-xl transition">
                @if($popularPost->featured_image)
                <img src="{{ Storage::url($popularPost->featured_image) }}" alt="{{ $popularPost->title }}" class="w-full h-48 object-cover">
                @endif
                <div class="p-4">
                    <div class="text-sm text-gray-600 mb-2">
                        {{ $popularPost->published_at->format('M d, Y') }}
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2 hover:text-blue-600">
                        <a href="{{ route('blog.show', $popularPost->slug) }}">{{ $popularPost->title }}</a>
                    </h3>
                    <p class="text-gray-600 text-sm">{{ Str::limit($popularPost->excerpt, 100) }}</p>
                </div>
            </article>
            @endforeach
        </div>
    </div>
</section>
@endif
@endsection
