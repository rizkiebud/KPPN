@extends('frontend.layouts.app')

@section('title', $service->title)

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
                        <a href="{{ route('services.index') }}" class="ml-1 text-gray-700 hover:text-blue-600 md:ml-2">Services</a>
                    </div>
                </li>
                <li>
                    <div class="flex items-center">
                        <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        <span class="ml-1 text-gray-500 md:ml-2">{{ $service->title }}</span>
                    </div>
                </li>
            </ol>
        </nav>
    </div>
</div>

<!-- Hero Section -->
<section class="relative bg-gradient-to-r from-blue-600 to-blue-800 text-white py-20">
    @if($service->image)
    <div class="absolute inset-0">
        <img src="{{ Storage::url($service->image) }}" alt="{{ $service->title }}" class="w-full h-full object-cover opacity-20">
    </div>
    @endif
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl">
            @if($service->icon)
            <div class="mb-6">
                <i class="{{ $service->icon }} text-6xl"></i>
            </div>
            @endif
            <h1 class="text-5xl font-bold mb-4">{{ $service->title }}</h1>
            @if($service->short_description)
            <p class="text-xl text-blue-100">{{ $service->short_description }}</p>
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
                @if($service->image)
                <img src="{{ Storage::url($service->image) }}" alt="{{ $service->title }}" class="w-full h-96 object-cover rounded-lg mb-8 shadow-lg">
                @endif

                <div class="prose prose-lg max-w-none">
                    <h2 class="text-3xl font-bold text-gray-900 mb-4">About This Service</h2>
                    <div class="text-gray-700 leading-relaxed">
                        {!! nl2br(e($service->description)) !!}
                    </div>
                </div>

                @if($service->features)
                <div class="mt-12">
                    <h3 class="text-2xl font-bold text-gray-900 mb-6">Key Features</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach(explode("\n", $service->features) as $feature)
                        @if(trim($feature))
                        <div class="flex items-start bg-blue-50 p-4 rounded-lg">
                            <svg class="w-6 h-6 text-blue-600 mr-3 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                            <span class="text-gray-700">{{ trim($feature) }}</span>
                        </div>
                        @endif
                        @endforeach
                    </div>
                </div>
                @endif

                @if($service->process)
                <div class="mt-12">
                    <h3 class="text-2xl font-bold text-gray-900 mb-6">Our Process</h3>
                    <div class="prose prose-lg max-w-none text-gray-700">
                        {!! nl2br(e($service->process)) !!}
                    </div>
                </div>
                @endif

                @if($service->benefits)
                <div class="mt-12">
                    <h3 class="text-2xl font-bold text-gray-900 mb-6">Benefits</h3>
                    <div class="prose prose-lg max-w-none text-gray-700">
                        {!! nl2br(e($service->benefits)) !!}
                    </div>
                </div>
                @endif

                <!-- Related Projects -->
                @if(isset($relatedProjects) && $relatedProjects->count() > 0)
                <div class="mt-12">
                    <h3 class="text-2xl font-bold text-gray-900 mb-6">Related Projects</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @foreach($relatedProjects as $project)
                        <a href="{{ route('projects.show', $project->slug) }}" class="block bg-white border border-gray-200 rounded-lg overflow-hidden hover:shadow-xl transition">
                            @if($project->featured_image)
                            <img src="{{ Storage::url($project->featured_image) }}" alt="{{ $project->title }}" class="w-full h-48 object-cover">
                            @endif
                            <div class="p-4">
                                <h4 class="text-lg font-semibold text-gray-900 mb-2">{{ $project->title }}</h4>
                                <p class="text-gray-600 text-sm">{{ Str::limit($project->short_description, 100) }}</p>
                            </div>
                        </a>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>

            <!-- Sidebar -->
            <div class="lg:col-span-1">
                <!-- CTA Card -->
                <div class="bg-blue-600 text-white rounded-lg p-6 mb-8 sticky top-24">
                    <h3 class="text-2xl font-bold mb-4">Interested in This Service?</h3>
                    <p class="mb-6">Get in touch with us to discuss how we can help with your project.</p>
                    <a href="{{ route('contact') }}" class="block w-full text-center px-6 py-3 bg-white text-blue-600 font-semibold rounded-lg hover:bg-gray-100 transition">
                        Request a Quote
                    </a>
                    <div class="mt-6 pt-6 border-t border-blue-500">
                        <p class="text-sm text-blue-100 mb-2">Need immediate assistance?</p>
                        @if(isset($companyInfo) && $companyInfo->phone)
                        <a href="tel:{{ $companyInfo->phone }}" class="flex items-center text-white hover:text-blue-100">
                            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"></path>
                            </svg>
                            {{ $companyInfo->phone }}
                        </a>
                        @endif
                        @if(isset($companyInfo) && $companyInfo->email)
                        <a href="mailto:{{ $companyInfo->email }}" class="flex items-center text-white hover:text-blue-100 mt-2">
                            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"></path>
                                <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"></path>
                            </svg>
                            {{ $companyInfo->email }}
                        </a>
                        @endif
                    </div>
                </div>

                <!-- Other Services -->
                @if(isset($otherServices) && $otherServices->count() > 0)
                <div class="bg-gray-50 rounded-lg p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Other Services</h3>
                    <ul class="space-y-3">
                        @foreach($otherServices as $otherService)
                        <li>
                            <a href="{{ route('services.show', $otherService->slug) }}" class="flex items-center text-gray-700 hover:text-blue-600 transition">
                                @if($otherService->icon)
                                <i class="{{ $otherService->icon }} text-blue-600 mr-3"></i>
                                @else
                                <svg class="w-5 h-5 text-blue-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                                @endif
                                <span>{{ $otherService->title }}</span>
                            </a>
                        </li>
                        @endforeach
                    </ul>
                    <a href="{{ route('services.index') }}" class="block mt-4 text-blue-600 hover:text-blue-700 font-semibold">
                        View All Services →
                    </a>
                </div>
                @endif
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-4xl font-bold text-gray-900 mb-4">Ready to Get Started?</h2>
        <p class="text-xl text-gray-600 mb-8">Contact us today to learn more about how we can help with your project</p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('contact') }}" class="inline-block px-8 py-3 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition">
                Contact Us
            </a>
            <a href="{{ route('projects.index') }}" class="inline-block px-8 py-3 bg-gray-200 text-gray-900 font-semibold rounded-lg hover:bg-gray-300 transition">
                View Our Projects
            </a>
        </div>
    </div>
</section>
@endsection
