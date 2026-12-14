@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <!-- Page Header -->
    <div class="flex items-center space-x-4">
        <a href="{{ route('management.roles.index') }}" class="text-secondary-600 hover:text-secondary-900">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-secondary-900">Edit Role: {{ ucfirst($role->name) }}</h1>
            <p class="mt-1 text-sm text-secondary-600">Kelola permissions untuk role ini</p>
        </div>
    </div>

    <!-- Form -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <form action="{{ route('management.roles.update', $role) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Role Info -->
            <div class="bg-secondary-50 border border-secondary-200 rounded-md p-4">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-secondary-900">Role Name</p>
                        <p class="text-lg font-semibold text-secondary-900">{{ ucfirst($role->name) }}</p>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-secondary-900">Total Users</p>
                        <p class="text-lg font-semibold text-secondary-900">{{ $role->users->count() }}</p>
                    </div>
                </div>
            </div>

            <!-- Permissions -->
            <div>
                <label class="block text-sm font-medium text-secondary-700 mb-3">Permissions</label>
                <div class="space-y-3">
                    @foreach($permissions as $permission)
                    <div class="flex items-start">
                        <div class="flex items-center h-5">
                            <input 
                                type="checkbox" 
                                name="permissions[]" 
                                value="{{ $permission->name }}" 
                                id="permission-{{ $permission->id }}"
                                {{ in_array($permission->name, $rolePermissions) ? 'checked' : '' }}
                                class="h-4 w-4 text-primary-600 focus:ring-primary-500 border-secondary-300 rounded"
                            >
                        </div>
                        <div class="ml-3">
                            <label for="permission-{{ $permission->id }}" class="text-sm font-medium text-secondary-900">
                                {{ $permission->name }}
                            </label>
                            <p class="text-xs text-secondary-500">
                                @if($permission->name === 'view dashboard')
                                    Dapat melihat dashboard sensor
                                @elseif($permission->name === 'manage users')
                                    Dapat mengelola user (create, edit, delete)
                                @elseif($permission->name === 'manage roles')
                                    Dapat mengelola role dan permissions
                                @endif
                            </p>
                        </div>
                    </div>
                    @endforeach
                </div>
                @error('permissions')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Warning for Admin Role -->
            @if($role->name === 'admin')
            <div class="bg-yellow-50 border border-yellow-200 rounded-md p-4">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm text-yellow-700">
                            <strong>Perhatian:</strong> Ini adalah role Administrator. Pastikan role ini memiliki semua permissions yang diperlukan.
                        </p>
                    </div>
                </div>
            </div>
            @endif

            <!-- Buttons -->
            <div class="flex justify-end space-x-3 pt-4 border-t border-secondary-200">
                <a href="{{ route('management.roles.index') }}" class="px-4 py-2 border border-secondary-300 rounded-md text-sm font-medium text-secondary-700 hover:bg-secondary-50 transition">
                    Batal
                </a>
                <button type="submit" class="px-4 py-2 bg-primary-600 hover:bg-primary-700 text-white rounded-md text-sm font-medium transition">
                    Update Permissions
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
