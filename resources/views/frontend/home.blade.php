@extends('frontend.layouts.app')

@section('title', 'Home')

@section('content')
<!-- Hero Slider -->
@if($sliders->count() > 0)
<section class="relative h-[600px] overflow-hidden">
    @foreach($sliders as $slider)
    <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('{{ Storage::url($slider->image) }}')">
        <div class="absolute inset-0 bg-black bg-opacity-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-full flex items-center">
                <div class="text-white max-w-2xl">
                    <h1 class="text-5xl font-bold mb-4">{{ $slider->title }}</h1>
                    @if($slider->subtitle)
                    <p class="text-xl mb-8">{{ $slider->subtitle }}</p>
                    @endif
                    @if($slider->button_text && $slider->button_link)
                    <a href="{{ $slider->button_link }}" class="inline-block px-8 py-3 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition">
                        {{ $slider->button_text }}
                    </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @break
    @endforeach
</section>
@else
<section class="relative h-[600px] bg-gradient-to-r from-blue-600 to-blue-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-full flex items-center">
        <div class="text-white max-w-2xl">
            <h1 class="text-5xl font-bold mb-4">Welcome to KPPN Freeport Indonesia</h1>
            <p class="text-xl mb-8">Your Trusted Contractor Partner for Mining and Construction Excellence</p>
            <a href="{{ route('contact') }}" class="inline-block px-8 py-3 bg-white text-blue-600 font-semibold rounded-lg hover:bg-gray-100 transition">
                Get In Touch
            </a>
        </div>
    </div>
</section>
@endif

<!-- Services Section -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-4xl font-bold text-gray-900 mb-4">Our Services</h2>
            <p class="text-xl text-gray-600">Comprehensive solutions for all your contracting needs</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($services as $service)
            <div class="bg-white border border-gray-200 rounded-lg p-6 hover:shadow-xl transition">
                @if($service->image)
                <img src="{{ Storage::url($service->image) }}" alt="{{ $service->title }}" class="w-full h-48 object-cover rounded-lg mb-4">
                @elseif($service->icon)
                <div class="text-blue-600 mb-4">
                    <i class="{{ $service->icon }} text-5xl"></i>
                </div>
                @endif
                <h3 class="text-xl font-semibold text-gray-900 mb-3">{{ $service->title }}</h3>
                <p class="text-gray-600 mb-4">{{ $service->short_description }}</p>
                <a href="{{ route('services.show', $service->slug) }}" class="text-blue-600 hover:text-blue-700 font-medium">
                    Learn More →
                </a>
            </div>
            @empty
            <div class="col-span-3 text-center text-gray-500">
                <p>No services available at the moment.</p>
            </div>
            @endforelse
        </div>

        @if($services->count() > 0)
        <div class="text-center mt-12">
            <a href="{{ route('services.index') }}" class="inline-block px-8 py-3 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition">
                View All Services
            </a>
        </div>
        @endif
    </div>
</section>

<!-- Projects Section -->
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-4xl font-bold text-gray-900 mb-4">Featured Projects</h2>
            <p class="text-xl text-gray-600">Showcasing our excellence in execution</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($projects as $project)
            <div class="bg-white rounded-lg overflow-hidden shadow-lg hover:shadow-2xl transition">
                @if($project->featured_image)
                <img src="{{ Storage::url($project->featured_image) }}" alt="{{ $project->title }}" class="w-full h-64 object-cover">
                @else
                <div class="w-full h-64 bg-gray-300 flex items-center justify-center">
                    <span class="text-gray-500">No Image</span>
                </div>
                @endif
                <div class="p-6">
                    <div class="flex items-center justify-between mb-2">
                        <span class="px-3 py-1 text-xs font-semibold text-white rounded
                            @if($project->status == 'completed') bg-green-500
                            @elseif($project->status == 'ongoing') bg-blue-500
                            @else bg-gray-500
                            @endif">
                            {{ ucfirst($project->status) }}
                        </span>
                        @if($project->category)
                        <span class="text-sm text-gray-500">{{ $project->category }}</span>
                        @endif
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">{{ $project->title }}</h3>
                    @if($project->client)
                    <p class="text-sm text-gray-600 mb-3">Client: {{ $project->client }}</p>
                    @endif
                    <p class="text-gray-600 mb-4">{{ Str::limit($project->short_description, 100) }}</p>
                    <a href="{{ route('projects.show', $project->slug) }}" class="text-blue-600 hover:text-blue-700 font-medium">
                        View Details →
                    </a>
                </div>
            </div>
            @empty
            <div class="col-span-3 text-center text-gray-500">
                <p>No featured projects available.</p>
            </div>
            @endforelse
        </div>

        @if($projects->count() > 0)
        <div class="text-center mt-12">
            <a href="{{ route('projects.index') }}" class="inline-block px-8 py-3 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition">
                View All Projects
            </a>
        </div>
        @endif
    </div>
</section>

<!-- Testimonials Section -->
@if($testimonials->count() > 0)
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-4xl font-bold text-gray-900 mb-4">Client Testimonials</h2>
            <p class="text-xl text-gray-600">What our clients say about us</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($testimonials as $testimonial)
            <div class="bg-gray-50 rounded-lg p-6">
                <div class="flex items-center mb-4">
                    @for($i = 0; $i < $testimonial->rating; $i++)
                    <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                    </svg>
                    @endfor
                </div>
                <p class="text-gray-700 mb-4">"{{ $testimonial->testimonial }}"</p>
                <div class="flex items-center">
                    @if($testimonial->client_photo)
                    <img src="{{ Storage::url($testimonial->client_photo) }}" alt="{{ $testimonial->client_name }}" class="w-12 h-12 rounded-full mr-4">
                    @else
                    <div class="w-12 h-12 rounded-full bg-blue-600 flex items-center justify-center text-white font-bold mr-4">
                        {{ substr($testimonial->client_name, 0, 1) }}
                    </div>
                    @endif
                    <div>
                        <p class="font-semibold text-gray-900">{{ $testimonial->client_name }}</p>
                        @if($testimonial->client_position || $testimonial->client_company)
                        <p class="text-sm text-gray-600">{{ $testimonial->client_position }} {{ $testimonial->client_company ? '@ ' . $testimonial->client_company : '' }}</p>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Blog Section -->
@if($posts->count() > 0)
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-4xl font-bold text-gray-900 mb-4">Latest News</h2>
            <p class="text-xl text-gray-600">Stay updated with our latest insights and updates</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach($posts as $post)
            <article class="bg-white rounded-lg overflow-hidden shadow-lg hover:shadow-2xl transition">
                @if($post->featured_image)
                <img src="{{ Storage::url($post->featured_image) }}" alt="{{ $post->title }}" class="w-full h-48 object-cover">
                @endif
                <div class="p-6">
                    <div class="flex items-center text-sm text-gray-600 mb-2">
                        <span>{{ $post->published_at->format('M d, Y') }}</span>
                        @if($post->category)
                        <span class="mx-2">•</span>
                        <span>{{ $post->category }}</span>
                        @endif
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-3">{{ $post->title }}</h3>
                    <p class="text-gray-600 mb-4">{{ Str::limit($post->excerpt, 100) }}</p>
                    <a href="{{ route('blog.show', $post->slug) }}" class="text-blue-600 hover:text-blue-700 font-medium">
                        Read More →
                    </a>
                </div>
            </article>
            @endforeach
        </div>

        <div class="text-center mt-12">
            <a href="{{ route('blog.index') }}" class="inline-block px-8 py-3 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition">
                View All Posts
            </a>
        </div>
    </div>
</section>
@endif

<!-- Clients Section -->
@if($clients->count() > 0)
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-4xl font-bold text-gray-900 mb-4">Our Clients</h2>
            <p class="text-xl text-gray-600">Trusted by leading companies</p>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-8">
            @foreach($clients as $client)
            <div class="flex items-center justify-center p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition">
                @if($client->logo)
                <img src="{{ Storage::url($client->logo) }}" alt="{{ $client->name }}" class="max-h-16 w-auto grayscale hover:grayscale-0 transition">
                @else
                <span class="text-gray-600 font-medium">{{ $client->name }}</span>
                @endif
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- CTA Section -->
<section class="py-16 bg-blue-600">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-4xl font-bold text-white mb-4">Ready to Start Your Next Project?</h2>
        <p class="text-xl text-blue-100 mb-8">Let's work together to bring your vision to life</p>
        <a href="{{ route('contact') }}" class="inline-block px-8 py-3 bg-white text-blue-600 font-semibold rounded-lg hover:bg-gray-100 transition">
            Contact Us Today
        </a>
    </div>
</section>
@endsection
