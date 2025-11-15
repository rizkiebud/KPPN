@extends('frontend.layouts.app')

@section('title', $project->title)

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
                        <a href="{{ route('projects.index') }}" class="ml-1 text-gray-700 hover:text-blue-600 md:ml-2">Projects</a>
                    </div>
                </li>
                <li>
                    <div class="flex items-center">
                        <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        <span class="ml-1 text-gray-500 md:ml-2">{{ Str::limit($project->title, 50) }}</span>
                    </div>
                </li>
            </ol>
        </nav>
    </div>
</div>

<!-- Hero Section -->
<section class="relative bg-gradient-to-r from-blue-600 to-blue-800 text-white py-16">
    @if($project->featured_image)
    <div class="absolute inset-0">
        <img src="{{ Storage::url($project->featured_image) }}" alt="{{ $project->title }}" class="w-full h-full object-cover opacity-20">
    </div>
    @endif
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl">
            <div class="flex items-center gap-3 mb-4">
                <span class="px-4 py-1.5 text-sm font-semibold text-white rounded-full
                    @if($project->status == 'completed') bg-green-500
                    @elseif($project->status == 'ongoing') bg-blue-500
                    @else bg-gray-500
                    @endif">
                    {{ ucfirst($project->status) }}
                </span>
                @if($project->category)
                <span class="px-4 py-1.5 text-sm font-semibold bg-white/20 text-white rounded-full">{{ $project->category }}</span>
                @endif
            </div>
            <h1 class="text-5xl font-bold mb-4">{{ $project->title }}</h1>
            @if($project->short_description)
            <p class="text-xl text-blue-100">{{ $project->short_description }}</p>
            @endif
        </div>
    </div>
</section>

<!-- Project Info Bar -->
<section class="bg-white shadow-md">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            @if($project->client)
            <div class="flex items-center">
                <div class="bg-blue-100 rounded-lg p-3 mr-3">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Client</p>
                    <p class="font-semibold text-gray-900">{{ $project->client }}</p>
                </div>
            </div>
            @endif

            @if($project->location)
            <div class="flex items-center">
                <div class="bg-blue-100 rounded-lg p-3 mr-3">
                    <svg class="w-6 h-6 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Location</p>
                    <p class="font-semibold text-gray-900">{{ $project->location }}</p>
                </div>
            </div>
            @endif

            @if($project->start_date)
            <div class="flex items-center">
                <div class="bg-blue-100 rounded-lg p-3 mr-3">
                    <svg class="w-6 h-6 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Start Date</p>
                    <p class="font-semibold text-gray-900">{{ \Carbon\Carbon::parse($project->start_date)->format('M d, Y') }}</p>
                </div>
            </div>
            @endif

            @if($project->end_date)
            <div class="flex items-center">
                <div class="bg-blue-100 rounded-lg p-3 mr-3">
                    <svg class="w-6 h-6 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <div>
                    <p class="text-sm text-gray-600">
                        @if($project->status == 'completed') Completed @else Expected Completion @endif
                    </p>
                    <p class="font-semibold text-gray-900">{{ \Carbon\Carbon::parse($project->end_date)->format('M d, Y') }}</p>
                </div>
            </div>
            @elseif($project->status == 'ongoing')
            <div class="flex items-center">
                <div class="bg-blue-100 rounded-lg p-3 mr-3">
                    <svg class="w-6 h-6 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Status</p>
                    <p class="font-semibold text-green-600">In Progress</p>
                </div>
            </div>
            @endif
        </div>
    </div>
</section>

<!-- Main Content -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
            <!-- Main Content -->
            <div class="lg:col-span-2">
                @if($project->featured_image)
                <img src="{{ Storage::url($project->featured_image) }}" alt="{{ $project->title }}" class="w-full h-auto rounded-lg mb-8 shadow-lg">
                @endif

                <div class="prose prose-lg max-w-none mb-12">
                    <h2 class="text-3xl font-bold text-gray-900 mb-4">Project Overview</h2>
                    <div class="text-gray-700 leading-relaxed">
                        {!! nl2br(e($project->description)) !!}
                    </div>
                </div>

                @if($project->scope)
                <div class="mb-12">
                    <h3 class="text-2xl font-bold text-gray-900 mb-6">Scope of Work</h3>
                    <div class="prose prose-lg max-w-none text-gray-700">
                        {!! nl2br(e($project->scope)) !!}
                    </div>
                </div>
                @endif

                @if($project->challenges)
                <div class="mb-12">
                    <h3 class="text-2xl font-bold text-gray-900 mb-6">Challenges & Solutions</h3>
                    <div class="prose prose-lg max-w-none text-gray-700">
                        {!! nl2br(e($project->challenges)) !!}
                    </div>
                </div>
                @endif

                @if($project->outcomes)
                <div class="mb-12">
                    <h3 class="text-2xl font-bold text-gray-900 mb-6">Outcomes & Results</h3>
                    <div class="prose prose-lg max-w-none text-gray-700">
                        {!! nl2br(e($project->outcomes)) !!}
                    </div>
                </div>
                @endif

                <!-- Project Gallery -->
                @if($project->gallery && is_array($project->gallery) && count($project->gallery) > 0)
                <div class="mb-12">
                    <h3 class="text-2xl font-bold text-gray-900 mb-6">Project Gallery</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach($project->gallery as $image)
                        <img src="{{ Storage::url($image) }}" alt="{{ $project->title }}" class="w-full h-64 object-cover rounded-lg shadow-md hover:shadow-xl transition cursor-pointer">
                        @endforeach
                    </div>
                </div>
                @endif

                @if($project->technologies)
                <div class="mb-12">
                    <h3 class="text-2xl font-bold text-gray-900 mb-6">Technologies & Methods Used</h3>
                    <div class="flex flex-wrap gap-2">
                        @foreach(explode(',', $project->technologies) as $tech)
                        <span class="px-4 py-2 bg-blue-100 text-blue-800 rounded-full text-sm font-medium">{{ trim($tech) }}</span>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>

            <!-- Sidebar -->
            <div class="lg:col-span-1">
                <!-- Project Details Card -->
                <div class="bg-gray-50 rounded-lg p-6 mb-8 sticky top-24">
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Project Details</h3>
                    <dl class="space-y-4">
                        @if($project->budget)
                        <div class="border-b border-gray-200 pb-4">
                            <dt class="text-sm font-medium text-gray-600 mb-1">Budget</dt>
                            <dd class="text-lg font-semibold text-gray-900">{{ $project->budget }}</dd>
                        </div>
                        @endif

                        @if($project->team_size)
                        <div class="border-b border-gray-200 pb-4">
                            <dt class="text-sm font-medium text-gray-600 mb-1">Team Size</dt>
                            <dd class="text-lg font-semibold text-gray-900">{{ $project->team_size }} members</dd>
                        </div>
                        @endif

                        @if($project->duration)
                        <div class="border-b border-gray-200 pb-4">
                            <dt class="text-sm font-medium text-gray-600 mb-1">Duration</dt>
                            <dd class="text-lg font-semibold text-gray-900">{{ $project->duration }}</dd>
                        </div>
                        @endif

                        @if($project->service)
                        <div class="border-b border-gray-200 pb-4">
                            <dt class="text-sm font-medium text-gray-600 mb-1">Service Category</dt>
                            <dd>
                                <a href="{{ route('services.show', $project->service->slug) }}" class="text-blue-600 hover:text-blue-700 font-semibold">
                                    {{ $project->service->title }}
                                </a>
                            </dd>
                        </div>
                        @endif
                    </dl>

                    <div class="mt-6 pt-6 border-t border-gray-200">
                        <a href="{{ route('contact') }}" class="block w-full text-center px-6 py-3 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition">
                            Start Similar Project
                        </a>
                    </div>
                </div>

                <!-- Share Section -->
                <div class="bg-white border border-gray-200 rounded-lg p-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Share This Project</h3>
                    <div class="flex gap-3">
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->url()) }}" target="_blank" class="flex-1 flex items-center justify-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                            </svg>
                        </a>
                        <a href="https://twitter.com/intent/tweet?url={{ urlencode(request()->url()) }}&text={{ urlencode($project->title) }}" target="_blank" class="flex-1 flex items-center justify-center px-4 py-2 bg-sky-500 text-white rounded-lg hover:bg-sky-600 transition">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/>
                            </svg>
                        </a>
                        <a href="https://www.linkedin.com/shareArticle?mini=true&url={{ urlencode(request()->url()) }}&title={{ urlencode($project->title) }}" target="_blank" class="flex-1 flex items-center justify-center px-4 py-2 bg-blue-700 text-white rounded-lg hover:bg-blue-800 transition">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Related Projects -->
@if(isset($relatedProjects) && $relatedProjects->count() > 0)
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-3xl font-bold text-gray-900 mb-8">Related Projects</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach($relatedProjects as $relatedProject)
            <a href="{{ route('projects.show', $relatedProject->slug) }}" class="block bg-white rounded-lg overflow-hidden shadow-lg hover:shadow-2xl transition">
                @if($relatedProject->featured_image)
                <img src="{{ Storage::url($relatedProject->featured_image) }}" alt="{{ $relatedProject->title }}" class="w-full h-48 object-cover">
                @endif
                <div class="p-6">
                    <span class="px-3 py-1 text-xs font-semibold text-white rounded-full
                        @if($relatedProject->status == 'completed') bg-green-500
                        @elseif($relatedProject->status == 'ongoing') bg-blue-500
                        @else bg-gray-500
                        @endif">
                        {{ ucfirst($relatedProject->status) }}
                    </span>
                    <h3 class="text-lg font-semibold text-gray-900 mt-3 mb-2">{{ $relatedProject->title }}</h3>
                    <p class="text-gray-600 text-sm">{{ Str::limit($relatedProject->short_description, 100) }}</p>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- CTA Section -->
<section class="py-16 bg-blue-600">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-4xl font-bold text-white mb-4">Interested in Working With Us?</h2>
        <p class="text-xl text-blue-100 mb-8">Let's discuss your next project</p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('contact') }}" class="inline-block px-8 py-3 bg-white text-blue-600 font-semibold rounded-lg hover:bg-gray-100 transition">
                Contact Us
            </a>
            <a href="{{ route('projects.index') }}" class="inline-block px-8 py-3 bg-blue-700 text-white font-semibold rounded-lg hover:bg-blue-800 transition">
                View More Projects
            </a>
        </div>
    </div>
</section>
@endsection
