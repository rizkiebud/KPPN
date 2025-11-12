@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="grid grid-cols-1 gap-4 mb-4 md:grid-cols-2 lg:grid-cols-4">
    <!-- Services Card -->
    <div class="p-6 bg-white rounded-lg shadow dark:bg-gray-800">
        <div class="flex items-center">
            <div class="flex-shrink-0">
                <svg class="w-12 h-12 text-blue-600 dark:text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M7 3a1 1 0 000 2h6a1 1 0 100-2H7zM4 7a1 1 0 011-1h10a1 1 0 110 2H5a1 1 0 01-1-1zM2 11a2 2 0 012-2h12a2 2 0 012 2v4a2 2 0 01-2 2H4a2 2 0 01-2-2v-4z"></path>
                </svg>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Services</p>
                <p class="text-2xl font-semibold text-gray-900 dark:text-white">{{ $stats['services'] }}</p>
            </div>
        </div>
        <div class="mt-4">
            <a href="{{ route('admin.services.index') }}" class="text-sm text-blue-600 hover:text-blue-700 dark:text-blue-400">View all →</a>
        </div>
    </div>

    <!-- Projects Card -->
    <div class="p-6 bg-white rounded-lg shadow dark:bg-gray-800">
        <div class="flex items-center">
            <div class="flex-shrink-0">
                <svg class="w-12 h-12 text-green-600 dark:text-green-400" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"></path>
                    <path fill-rule="evenodd" d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v11a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm3 4a1 1 0 000 2h.01a1 1 0 100-2H7zm3 0a1 1 0 000 2h3a1 1 0 100-2h-3zm-3 4a1 1 0 100 2h.01a1 1 0 100-2H7zm3 0a1 1 0 100 2h3a1 1 0 100-2h-3z" clip-rule="evenodd"></path>
                </svg>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Projects</p>
                <p class="text-2xl font-semibold text-gray-900 dark:text-white">{{ $stats['projects'] }}</p>
            </div>
        </div>
        <div class="mt-4">
            <a href="{{ route('admin.projects.index') }}" class="text-sm text-green-600 hover:text-green-700 dark:text-green-400">View all →</a>
        </div>
    </div>

    <!-- Team Members Card -->
    <div class="p-6 bg-white rounded-lg shadow dark:bg-gray-800">
        <div class="flex items-center">
            <div class="flex-shrink-0">
                <svg class="w-12 h-12 text-purple-600 dark:text-purple-400" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"></path>
                </svg>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Team Members</p>
                <p class="text-2xl font-semibold text-gray-900 dark:text-white">{{ $stats['team_members'] }}</p>
            </div>
        </div>
        <div class="mt-4">
            <a href="{{ route('admin.team.index') }}" class="text-sm text-purple-600 hover:text-purple-700 dark:text-purple-400">View all →</a>
        </div>
    </div>

    <!-- Blog Posts Card -->
    <div class="p-6 bg-white rounded-lg shadow dark:bg-gray-800">
        <div class="flex items-center">
            <div class="flex-shrink-0">
                <svg class="w-12 h-12 text-yellow-600 dark:text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M2 5a2 2 0 012-2h8a2 2 0 012 2v10a2 2 0 002 2H4a2 2 0 01-2-2V5zm3 1h6v4H5V6zm6 6H5v2h6v-2z" clip-rule="evenodd"></path>
                    <path d="M15 7h1a2 2 0 012 2v5.5a1.5 1.5 0 01-3 0V7z"></path>
                </svg>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Blog Posts</p>
                <p class="text-2xl font-semibold text-gray-900 dark:text-white">{{ $stats['posts'] }}</p>
            </div>
        </div>
        <div class="mt-4">
            <a href="{{ route('admin.posts.index') }}" class="text-sm text-yellow-600 hover:text-yellow-700 dark:text-yellow-400">View all →</a>
        </div>
    </div>
</div>

<!-- Additional Stats -->
<div class="grid grid-cols-1 gap-4 mb-4 md:grid-cols-3">
    <div class="p-6 bg-white rounded-lg shadow dark:bg-gray-800">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">Testimonials</h3>
        <p class="text-3xl font-bold text-indigo-600 dark:text-indigo-400">{{ $stats['testimonials'] }}</p>
    </div>
    <div class="p-6 bg-white rounded-lg shadow dark:bg-gray-800">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">Clients</h3>
        <p class="text-3xl font-bold text-pink-600 dark:text-pink-400">{{ $stats['clients'] }}</p>
    </div>
    <div class="p-6 bg-white rounded-lg shadow dark:bg-gray-800">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">Certificates</h3>
        <p class="text-3xl font-bold text-teal-600 dark:text-teal-400">{{ $stats['certificates'] }}</p>
    </div>
</div>

<!-- Recent Projects -->
<div class="grid grid-cols-1 gap-4 mb-4 lg:grid-cols-2">
    <div class="p-6 bg-white rounded-lg shadow dark:bg-gray-800">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Recent Projects</h3>
        <div class="space-y-3">
            @forelse($stats['recent_projects'] as $project)
            <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-700 rounded">
                <div>
                    <p class="font-medium text-gray-900 dark:text-white">{{ $project->title }}</p>
                    <p class="text-sm text-gray-600 dark:text-gray-400">{{ $project->client }}</p>
                </div>
                <span class="px-2 py-1 text-xs font-semibold text-white rounded
                    @if($project->status == 'completed') bg-green-500
                    @elseif($project->status == 'ongoing') bg-blue-500
                    @else bg-gray-500
                    @endif">
                    {{ ucfirst($project->status) }}
                </span>
            </div>
            @empty
            <p class="text-gray-600 dark:text-gray-400">No recent projects</p>
            @endforelse
        </div>
    </div>

    <!-- Recent Posts -->
    <div class="p-6 bg-white rounded-lg shadow dark:bg-gray-800">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Recent Blog Posts</h3>
        <div class="space-y-3">
            @forelse($stats['recent_posts'] as $post)
            <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-700 rounded">
                <div>
                    <p class="font-medium text-gray-900 dark:text-white">{{ $post->title }}</p>
                    <p class="text-sm text-gray-600 dark:text-gray-400">{{ $post->created_at->format('M d, Y') }}</p>
                </div>
                @if($post->is_published)
                <span class="px-2 py-1 text-xs font-semibold text-white bg-green-500 rounded">Published</span>
                @else
                <span class="px-2 py-1 text-xs font-semibold text-white bg-gray-500 rounded">Draft</span>
                @endif
            </div>
            @empty
            <p class="text-gray-600 dark:text-gray-400">No recent posts</p>
            @endforelse
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="p-6 bg-white rounded-lg shadow dark:bg-gray-800">
    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Quick Actions</h3>
    <div class="grid grid-cols-2 gap-4 md:grid-cols-4">
        <a href="{{ route('admin.projects.create') }}" class="flex flex-col items-center p-4 bg-blue-50 dark:bg-blue-900/20 rounded-lg hover:bg-blue-100 dark:hover:bg-blue-900/30">
            <svg class="w-8 h-8 text-blue-600 dark:text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd"></path>
            </svg>
            <span class="mt-2 text-sm font-medium text-blue-600 dark:text-blue-400">New Project</span>
        </a>
        <a href="{{ route('admin.posts.create') }}" class="flex flex-col items-center p-4 bg-green-50 dark:bg-green-900/20 rounded-lg hover:bg-green-100 dark:hover:bg-green-900/30">
            <svg class="w-8 h-8 text-green-600 dark:text-green-400" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd"></path>
            </svg>
            <span class="mt-2 text-sm font-medium text-green-600 dark:text-green-400">New Post</span>
        </a>
        <a href="{{ route('admin.services.create') }}" class="flex flex-col items-center p-4 bg-purple-50 dark:bg-purple-900/20 rounded-lg hover:bg-purple-100 dark:hover:bg-purple-900/30">
            <svg class="w-8 h-8 text-purple-600 dark:text-purple-400" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd"></path>
            </svg>
            <span class="mt-2 text-sm font-medium text-purple-600 dark:text-purple-400">New Service</span>
        </a>
        <a href="{{ route('admin.team.create') }}" class="flex flex-col items-center p-4 bg-yellow-50 dark:bg-yellow-900/20 rounded-lg hover:bg-yellow-100 dark:hover:bg-yellow-900/30">
            <svg class="w-8 h-8 text-yellow-600 dark:text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd"></path>
            </svg>
            <span class="mt-2 text-sm font-medium text-yellow-600 dark:text-yellow-400">Add Team Member</span>
        </a>
    </div>
</div>
@endsection
