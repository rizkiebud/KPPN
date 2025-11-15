@extends('frontend.layouts.app')

@section('title', $post->title)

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
                        <a href="{{ route('blog.index') }}" class="ml-1 text-gray-700 hover:text-blue-600 md:ml-2">Blog</a>
                    </div>
                </li>
                <li>
                    <div class="flex items-center">
                        <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        <span class="ml-1 text-gray-500 md:ml-2">{{ Str::limit($post->title, 50) }}</span>
                    </div>
                </li>
            </ol>
        </nav>
    </div>
</div>

<!-- Article Header -->
<article class="bg-white">
    <!-- Featured Image -->
    @if($post->featured_image)
    <div class="relative h-96 md:h-[500px] overflow-hidden">
        <img src="{{ Storage::url($post->featured_image) }}" alt="{{ $post->title }}" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
    </div>
    @endif

    <!-- Article Content -->
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 -mt-32 relative z-10">
        <div class="bg-white rounded-lg shadow-2xl p-8 md:p-12">
            <!-- Article Meta -->
            <div class="flex flex-wrap items-center gap-4 mb-6">
                @if($post->category)
                <span class="px-4 py-2 bg-blue-600 text-white text-sm font-semibold rounded-full">{{ $post->category }}</span>
                @endif
                <div class="flex items-center text-gray-600">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"></path>
                    </svg>
                    {{ $post->published_at->format('F d, Y') }}
                </div>
                @if($post->author)
                <div class="flex items-center text-gray-600">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                    </svg>
                    {{ $post->author }}
                </div>
                @endif
                @if($post->reading_time)
                <div class="flex items-center text-gray-600">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
                    </svg>
                    {{ $post->reading_time }} min read
                </div>
                @endif
            </div>

            <!-- Article Title -->
            <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6">{{ $post->title }}</h1>

            <!-- Article Excerpt -->
            @if($post->excerpt)
            <p class="text-xl text-gray-600 mb-8 leading-relaxed">{{ $post->excerpt }}</p>
            @endif

            <!-- Social Share -->
            <div class="flex items-center gap-4 pb-8 mb-8 border-b border-gray-200">
                <span class="text-gray-600 font-medium">Share:</span>
                <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->url()) }}" target="_blank" class="text-gray-600 hover:text-blue-600 transition">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                    </svg>
                </a>
                <a href="https://twitter.com/intent/tweet?url={{ urlencode(request()->url()) }}&text={{ urlencode($post->title) }}" target="_blank" class="text-gray-600 hover:text-sky-500 transition">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/>
                    </svg>
                </a>
                <a href="https://www.linkedin.com/shareArticle?mini=true&url={{ urlencode(request()->url()) }}&title={{ urlencode($post->title) }}" target="_blank" class="text-gray-600 hover:text-blue-700 transition">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                    </svg>
                </a>
                <button onclick="navigator.clipboard.writeText(window.location.href)" class="text-gray-600 hover:text-gray-900 transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                    </svg>
                </button>
            </div>

            <!-- Article Body -->
            <div class="prose prose-lg max-w-none">
                {!! nl2br(e($post->content)) !!}
            </div>

            <!-- Tags -->
            @if($post->tags && is_array($post->tags) && count($post->tags) > 0)
            <div class="mt-12 pt-8 border-t border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Tags</h3>
                <div class="flex flex-wrap gap-2">
                    @foreach($post->tags as $tag)
                    <a href="{{ route('blog.index', ['search' => $tag]) }}" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-full text-sm hover:bg-blue-100 hover:text-blue-700 transition">
                        #{{ $tag }}
                    </a>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>

    <!-- Author Bio -->
    @if($post->author || $post->author_bio)
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 mt-8">
        <div class="bg-gray-50 rounded-lg p-8">
            <div class="flex items-start gap-6">
                @if($post->author_photo)
                <img src="{{ Storage::url($post->author_photo) }}" alt="{{ $post->author }}" class="w-24 h-24 rounded-full object-cover">
                @else
                <div class="w-24 h-24 rounded-full bg-blue-600 flex items-center justify-center text-white text-3xl font-bold">
                    {{ substr($post->author ?? 'A', 0, 1) }}
                </div>
                @endif
                <div class="flex-1">
                    <h3 class="text-xl font-bold text-gray-900 mb-2">{{ $post->author ?? 'Author' }}</h3>
                    @if($post->author_bio)
                    <p class="text-gray-600">{{ $post->author_bio }}</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Related Posts -->
    @if(isset($relatedPosts) && $relatedPosts->count() > 0)
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <h2 class="text-3xl font-bold text-gray-900 mb-8">Related Articles</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach($relatedPosts as $relatedPost)
            <article class="bg-white rounded-lg overflow-hidden shadow-lg hover:shadow-2xl transition">
                @if($relatedPost->featured_image)
                <img src="{{ Storage::url($relatedPost->featured_image) }}" alt="{{ $relatedPost->title }}" class="w-full h-48 object-cover">
                @endif
                <div class="p-6">
                    <div class="text-sm text-gray-600 mb-2">
                        {{ $relatedPost->published_at->format('M d, Y') }}
                        @if($relatedPost->category)
                        <span class="mx-2">•</span>
                        <span class="text-blue-600">{{ $relatedPost->category }}</span>
                        @endif
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-3 hover:text-blue-600">
                        <a href="{{ route('blog.show', $relatedPost->slug) }}">{{ $relatedPost->title }}</a>
                    </h3>
                    @if($relatedPost->excerpt)
                    <p class="text-gray-600 mb-4">{{ Str::limit($relatedPost->excerpt, 100) }}</p>
                    @endif
                    <a href="{{ route('blog.show', $relatedPost->slug) }}" class="inline-flex items-center text-blue-600 hover:text-blue-700 font-semibold">
                        Read More
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </a>
                </div>
            </article>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Newsletter CTA -->
    <div class="bg-blue-600 py-16">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl font-bold text-white mb-4">Stay Updated</h2>
            <p class="text-blue-100 mb-8">Subscribe to our newsletter for more insights and updates</p>
            <form method="POST" action="{{ route('contact') }}" class="flex flex-col sm:flex-row gap-4 max-w-md mx-auto">
                @csrf
                <input type="email" name="email" placeholder="Enter your email" required class="flex-1 px-4 py-3 rounded-lg focus:ring-2 focus:ring-white focus:outline-none">
                <button type="submit" class="px-6 py-3 bg-white text-blue-600 font-semibold rounded-lg hover:bg-gray-100 transition">
                    Subscribe
                </button>
            </form>
        </div>
    </div>

    <!-- Navigation to Previous/Next Posts -->
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex justify-between items-center border-t border-gray-200 pt-8">
            @if(isset($previousPost))
            <a href="{{ route('blog.show', $previousPost->slug) }}" class="flex items-center text-blue-600 hover:text-blue-700 group">
                <svg class="w-5 h-5 mr-2 transform group-hover:-translate-x-1 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
                <div class="text-left">
                    <div class="text-sm text-gray-500">Previous</div>
                    <div class="font-semibold">{{ Str::limit($previousPost->title, 40) }}</div>
                </div>
            </a>
            @else
            <div></div>
            @endif

            @if(isset($nextPost))
            <a href="{{ route('blog.show', $nextPost->slug) }}" class="flex items-center text-blue-600 hover:text-blue-700 group">
                <div class="text-right">
                    <div class="text-sm text-gray-500">Next</div>
                    <div class="font-semibold">{{ Str::limit($nextPost->title, 40) }}</div>
                </div>
                <svg class="w-5 h-5 ml-2 transform group-hover:translate-x-1 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
            </a>
            @else
            <div></div>
            @endif
        </div>
    </div>
</article>
@endsection
