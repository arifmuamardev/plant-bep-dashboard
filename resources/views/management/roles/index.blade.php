@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <!-- Page Header -->
    <div>
        <h1 class="text-2xl font-bold text-secondary-900">Manajemen Role & Permission</h1>
        <p class="mt-1 text-sm text-secondary-600">
            Kelola role dan permission dalam sistem
        </p>
    </div>

    <!-- Success Message -->
    @if(session('success'))
    <div class="bg-primary-50 border border-primary-200 text-primary-800 px-4 py-3 rounded-md">
        {{ session('success') }}
    </div>
    @endif

    <!-- Roles Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($roles as $role)
        <div class="bg-white rounded-lg shadow-md p-6">
            <!-- Role Header -->
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-lg font-semibold text-secondary-900">{{ ucfirst($role->name) }}</h3>
                    <p class="text-sm text-secondary-600">{{ $role->users->count() }} user</p>
                </div>
                <div class="flex-shrink-0">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium {{ $role->name === 'admin' ? 'bg-primary-100 text-primary-800' : 'bg-secondary-100 text-secondary-800' }}">
                        {{ $role->name === 'admin' ? 'Administrator' : 'User Biasa' }}
                    </span>
                </div>
            </div>

            <!-- Permissions List -->
            <div class="mb-4">
                <p class="text-sm font-medium text-secondary-700 mb-2">Permissions:</p>
                <div class="space-y-1">
                    @forelse($role->permissions as $permission)
                    <div class="flex items-center text-sm text-secondary-600">
                        <svg class="h-4 w-4 text-primary-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        {{ $permission->name }}
                    </div>
                    @empty
                    <p class="text-sm text-secondary-500 italic">Tidak ada permission</p>
                    @endforelse
                </div>
            </div>

            <!-- Edit Button -->
            <div class="pt-4 border-t border-secondary-200">
                <a href="{{ route('management.roles.edit', $role) }}" class="block w-full text-center px-4 py-2 bg-primary-600 hover:bg-primary-700 text-white rounded-md text-sm font-medium transition">
                    Edit Permissions
                </a>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Info Box -->
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
        <div class="flex">
            <div class="flex-shrink-0">
                <svg class="h-5 w-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <div class="ml-3">
                <p class="text-sm text-blue-700">
                    <strong>Admin</strong> memiliki akses penuh ke semua fitur termasuk manajemen user dan role.
                    <strong>User</strong> hanya dapat melihat dashboard sensor.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
