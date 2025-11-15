@extends('frontend.layouts.app')

@section('title', 'Our Projects')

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
                        <span class="ml-1 text-gray-500 md:ml-2">Projects</span>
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
            <h1 class="text-5xl font-bold mb-4">Our Projects</h1>
            <p class="text-xl text-blue-100 max-w-3xl mx-auto">Showcasing our excellence in execution and commitment to quality</p>
        </div>
    </div>
</section>

<!-- Filter Section -->
<section class="bg-white py-6 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <form method="GET" action="{{ route('projects.index') }}" class="flex flex-col sm:flex-row gap-4">
            <div class="flex-1">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search projects..." class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
            <div>
                <select name="status" class="w-full sm:w-auto px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">All Status</option>
                    <option value="planning" {{ request('status') == 'planning' ? 'selected' : '' }}>Planning</option>
                    <option value="ongoing" {{ request('status') == 'ongoing' ? 'selected' : '' }}>Ongoing</option>
                    <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                </select>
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
                Filter
            </button>
            @if(request()->hasAny(['search', 'status', 'category']))
            <a href="{{ route('projects.index') }}" class="px-6 py-2 bg-gray-200 text-gray-700 font-semibold rounded-lg hover:bg-gray-300 transition">
                Clear
            </a>
            @endif
        </form>
    </div>
</section>

<!-- Projects Grid -->
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @if($projects->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-12">
            @foreach($projects as $project)
            <div class="bg-white rounded-lg overflow-hidden shadow-lg hover:shadow-2xl transition duration-300">
                @if($project->featured_image)
                <div class="relative h-64 overflow-hidden">
                    <img src="{{ Storage::url($project->featured_image) }}" alt="{{ $project->title }}" class="w-full h-full object-cover transform hover:scale-110 transition duration-300">
                    <div class="absolute top-4 right-4">
                        <span class="px-3 py-1 text-sm font-semibold text-white rounded-full shadow-lg
                            @if($project->status == 'completed') bg-green-500
                            @elseif($project->status == 'ongoing') bg-blue-500
                            @else bg-gray-500
                            @endif">
                            {{ ucfirst($project->status) }}
                        </span>
                    </div>
                </div>
                @else
                <div class="h-64 bg-gradient-to-br from-gray-400 to-gray-600 flex items-center justify-center">
                    <svg class="w-24 h-24 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                    </svg>
                </div>
                @endif

                <div class="p-6">
                    <div class="flex items-center justify-between mb-3">
                        @if($project->category)
                        <span class="text-sm font-medium text-blue-600 bg-blue-50 px-3 py-1 rounded-full">{{ $project->category }}</span>
                        @endif
                        @if($project->start_date)
                        <span class="text-sm text-gray-500">{{ \Carbon\Carbon::parse($project->start_date)->format('Y') }}</span>
                        @endif
                    </div>

                    <h3 class="text-xl font-bold text-gray-900 mb-2 line-clamp-2">{{ $project->title }}</h3>

                    @if($project->client)
                    <p class="text-sm text-gray-600 mb-3">
                        <span class="font-semibold">Client:</span> {{ $project->client }}
                    </p>
                    @endif

                    @if($project->location)
                    <p class="text-sm text-gray-600 mb-3 flex items-center">
                        <svg class="w-4 h-4 mr-1 text-gray-500" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"></path>
                        </svg>
                        {{ $project->location }}
                    </p>
                    @endif

                    <p class="text-gray-600 mb-4 line-clamp-3">{{ $project->short_description }}</p>

                    @if($project->start_date || $project->end_date)
                    <div class="flex items-center text-sm text-gray-500 mb-4">
                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"></path>
                        </svg>
                        @if($project->start_date)
                        {{ \Carbon\Carbon::parse($project->start_date)->format('M Y') }}
                        @endif
                        @if($project->end_date)
                        - {{ \Carbon\Carbon::parse($project->end_date)->format('M Y') }}
                        @elseif($project->status == 'ongoing')
                        - Present
                        @endif
                    </div>
                    @endif

                    <a href="{{ route('projects.show', $project->slug) }}" class="inline-flex items-center text-blue-600 hover:text-blue-700 font-semibold">
                        View Details
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </a>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Pagination -->
        @if($projects->hasPages())
        <div class="mt-8">
            {{ $projects->links() }}
        </div>
        @endif

        @else
        <!-- Empty State -->
        <div class="text-center py-16">
            <svg class="mx-auto h-24 w-24 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
            </svg>
            <h3 class="mt-4 text-2xl font-semibold text-gray-900">No projects found</h3>
            <p class="mt-2 text-gray-600">
                @if(request()->hasAny(['search', 'status', 'category']))
                Try adjusting your filters or search criteria.
                @else
                Check back later for our portfolio of completed and ongoing projects.
                @endif
            </p>
            @if(request()->hasAny(['search', 'status', 'category']))
            <a href="{{ route('projects.index') }}" class="mt-4 inline-block px-6 py-3 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition">
                Clear Filters
            </a>
            @endif
        </div>
        @endif
    </div>
</section>

<!-- Stats Section -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8 text-center">
            <div>
                <div class="text-5xl font-bold text-blue-600 mb-2">{{ $totalProjects ?? '0' }}</div>
                <p class="text-gray-600">Total Projects</p>
            </div>
            <div>
                <div class="text-5xl font-bold text-green-600 mb-2">{{ $completedProjects ?? '0' }}</div>
                <p class="text-gray-600">Completed</p>
            </div>
            <div>
                <div class="text-5xl font-bold text-blue-600 mb-2">{{ $ongoingProjects ?? '0' }}</div>
                <p class="text-gray-600">Ongoing</p>
            </div>
            <div>
                <div class="text-5xl font-bold text-gray-600 mb-2">{{ $planningProjects ?? '0' }}</div>
                <p class="text-gray-600">In Planning</p>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-16 bg-blue-600">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-4xl font-bold text-white mb-4">Have a Project in Mind?</h2>
        <p class="text-xl text-blue-100 mb-8">Let's discuss how we can bring your vision to life</p>
        <a href="{{ route('contact') }}" class="inline-block px-8 py-3 bg-white text-blue-600 font-semibold rounded-lg hover:bg-gray-100 transition">
            Start Your Project
        </a>
    </div>
</section>
@endsection
