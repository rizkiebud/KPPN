@extends('frontend.layouts.app')

@section('title', 'About Us')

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
                        <span class="ml-1 text-gray-500 md:ml-2">About Us</span>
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
            <h1 class="text-5xl font-bold mb-4">About KPPN Freeport Indonesia</h1>
            <p class="text-xl text-blue-100 max-w-3xl mx-auto">Your trusted partner in mining and construction excellence</p>
        </div>
    </div>
</section>

<!-- Company Info Section -->
@if($companyInfo)
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div>
                @if($companyInfo->logo)
                <img src="{{ Storage::url($companyInfo->logo) }}" alt="Company Logo" class="w-64 h-auto mb-8">
                @endif
                <h2 class="text-4xl font-bold text-gray-900 mb-6">{{ $companyInfo->company_name ?? 'KPPN Freeport Indonesia' }}</h2>
                <div class="prose prose-lg text-gray-600">
                    {!! nl2br(e($companyInfo->about)) !!}
                </div>
            </div>
            <div class="grid grid-cols-2 gap-6">
                <div class="bg-blue-50 p-6 rounded-lg">
                    <div class="text-blue-600 mb-2">
                        <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-2">{{ $companyInfo->years_experience ?? '10+' }}</h3>
                    <p class="text-gray-600">Years of Experience</p>
                </div>
                <div class="bg-blue-50 p-6 rounded-lg">
                    <div class="text-blue-600 mb-2">
                        <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-2">{{ $companyInfo->employees ?? '100+' }}</h3>
                    <p class="text-gray-600">Skilled Employees</p>
                </div>
                <div class="bg-blue-50 p-6 rounded-lg">
                    <div class="text-blue-600 mb-2">
                        <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-2">{{ $companyInfo->projects_completed ?? '200+' }}</h3>
                    <p class="text-gray-600">Projects Completed</p>
                </div>
                <div class="bg-blue-50 p-6 rounded-lg">
                    <div class="text-blue-600 mb-2">
                        <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 10h4.764a2 2 0 011.789 2.894l-3.5 7A2 2 0 0115.263 21h-4.017c-.163 0-.326-.02-.485-.06L7 20m7-10V5a2 2 0 00-2-2h-.095c-.5 0-.905.405-.905.905 0 .714-.211 1.412-.608 2.006L7 11v9m7-10h-2M7 20H5a2 2 0 01-2-2v-6a2 2 0 012-2h2.5"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-2">100%</h3>
                    <p class="text-gray-600">Client Satisfaction</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Mission & Vision -->
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            @if($companyInfo->mission)
            <div class="bg-white rounded-lg shadow-lg p-8">
                <div class="flex items-center mb-6">
                    <div class="bg-blue-600 text-white p-3 rounded-lg mr-4">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                    </div>
                    <h2 class="text-3xl font-bold text-gray-900">Our Mission</h2>
                </div>
                <p class="text-gray-600 text-lg leading-relaxed">{!! nl2br(e($companyInfo->mission)) !!}</p>
            </div>
            @endif

            @if($companyInfo->vision)
            <div class="bg-white rounded-lg shadow-lg p-8">
                <div class="flex items-center mb-6">
                    <div class="bg-blue-600 text-white p-3 rounded-lg mr-4">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                        </svg>
                    </div>
                    <h2 class="text-3xl font-bold text-gray-900">Our Vision</h2>
                </div>
                <p class="text-gray-600 text-lg leading-relaxed">{!! nl2br(e($companyInfo->vision)) !!}</p>
            </div>
            @endif
        </div>

        @if($companyInfo->values)
        <div class="mt-8 bg-white rounded-lg shadow-lg p-8">
            <div class="flex items-center mb-6">
                <div class="bg-blue-600 text-white p-3 rounded-lg mr-4">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
                    </svg>
                </div>
                <h2 class="text-3xl font-bold text-gray-900">Our Values</h2>
            </div>
            <p class="text-gray-600 text-lg leading-relaxed">{!! nl2br(e($companyInfo->values)) !!}</p>
        </div>
        @endif
    </div>
</section>
@endif

<!-- Certificates Section -->
@if($certificates && $certificates->count() > 0)
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-4xl font-bold text-gray-900 mb-4">Certifications & Licenses</h2>
            <p class="text-xl text-gray-600">Our commitment to quality and compliance</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($certificates as $certificate)
            <div class="bg-white border-2 border-gray-200 rounded-lg p-6 hover:border-blue-600 hover:shadow-xl transition">
                @if($certificate->image)
                <img src="{{ Storage::url($certificate->image) }}" alt="{{ $certificate->name }}" class="w-full h-48 object-contain mb-4">
                @endif
                <h3 class="text-xl font-semibold text-gray-900 mb-2">{{ $certificate->name }}</h3>
                @if($certificate->issuer)
                <p class="text-gray-600 mb-2">Issued by: {{ $certificate->issuer }}</p>
                @endif
                @if($certificate->issue_date)
                <p class="text-sm text-gray-500">Date: {{ \Carbon\Carbon::parse($certificate->issue_date)->format('M d, Y') }}</p>
                @endif
                @if($certificate->expiry_date)
                <p class="text-sm text-gray-500">Expires: {{ \Carbon\Carbon::parse($certificate->expiry_date)->format('M d, Y') }}</p>
                @endif
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Team Preview Section -->
@if($teamMembers && $teamMembers->count() > 0)
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-4xl font-bold text-gray-900 mb-4">Our Leadership Team</h2>
            <p class="text-xl text-gray-600">Meet the people behind our success</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach($teamMembers->take(3) as $member)
            <div class="bg-white rounded-lg overflow-hidden shadow-lg hover:shadow-2xl transition">
                @if($member->photo)
                <img src="{{ Storage::url($member->photo) }}" alt="{{ $member->name }}" class="w-full h-64 object-cover">
                @else
                <div class="w-full h-64 bg-gradient-to-br from-blue-500 to-blue-700 flex items-center justify-center">
                    <span class="text-white text-6xl font-bold">{{ substr($member->name, 0, 1) }}</span>
                </div>
                @endif
                <div class="p-6">
                    <h3 class="text-xl font-semibold text-gray-900 mb-1">{{ $member->name }}</h3>
                    <p class="text-blue-600 mb-3">{{ $member->position }}</p>
                    @if($member->bio)
                    <p class="text-gray-600">{{ Str::limit($member->bio, 100) }}</p>
                    @endif
                </div>
            </div>
            @endforeach
        </div>

        <div class="text-center mt-12">
            <a href="{{ route('team') }}" class="inline-block px-8 py-3 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition">
                Meet All Team Members
            </a>
        </div>
    </div>
</section>
@endif

<!-- CTA Section -->
<section class="py-16 bg-blue-600">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-4xl font-bold text-white mb-4">Ready to Work With Us?</h2>
        <p class="text-xl text-blue-100 mb-8">Let's discuss how we can help bring your project to life</p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('contact') }}" class="inline-block px-8 py-3 bg-white text-blue-600 font-semibold rounded-lg hover:bg-gray-100 transition">
                Contact Us
            </a>
            <a href="{{ route('services.index') }}" class="inline-block px-8 py-3 bg-blue-700 text-white font-semibold rounded-lg hover:bg-blue-800 transition">
                Our Services
            </a>
        </div>
    </div>
</section>
@endsection
