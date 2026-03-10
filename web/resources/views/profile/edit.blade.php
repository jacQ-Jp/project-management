@extends('layouts.app')

@section('title', 'Edit Profile')
@section('subtitle', 'Update your profile information')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Edit Profile Form -->
    <div class="bg-gray-800 border border-gray-700 rounded-xl p-6">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-bold text-white">
                <i class="fas fa-user-edit mr-2"></i>
                Edit Profile
            </h2>
            <a href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : (auth()->user()->role === 'lead' ? route('team.dashboard') : route('dashboards.member')) }}" class="text-gray-400 hover:text-white transition-colors">
                <i class="fas fa-times text-xl"></i>
            </a>
        </div>

        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="space-y-4">
                <!-- Full Name -->
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">
                        Full Name <span class="text-red-400">*</span>
                    </label>
                    <input type="text" 
                           name="full_name" 
                           value="{{ old('full_name', $user->full_name) }}"
                           class="w-full px-4 py-3 bg-gray-900 border border-gray-700 rounded-lg text-white focus:border-blue-500 focus:ring focus:ring-blue-500/20"
                           required>
                    @error('full_name')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Username -->
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">
                        Username <span class="text-red-400">*</span>
                    </label>
                    <input type="text" 
                           name="username" 
                           value="{{ old('username', $user->username) }}"
                           class="w-full px-4 py-3 bg-gray-900 border border-gray-700 rounded-lg text-white focus:border-blue-500 focus:ring focus:ring-blue-500/20"
                           required>
                    @error('username')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Email -->
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">
                        Email <span class="text-red-400">*</span>
                    </label>
                    <input type="email" 
                           name="email" 
                           value="{{ old('email', $user->email) }}"
                           class="w-full px-4 py-3 bg-gray-900 border border-gray-700 rounded-lg text-white focus:border-blue-500 focus:ring focus:ring-blue-500/20"
                           required>
                    @error('email')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Role (Read Only) -->
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">
                        Role
                    </label>
                    <input type="text" 
                           value="{{ ucfirst($user->role) }}"
                           class="w-full px-4 py-3 bg-gray-900 border border-gray-700 rounded-lg text-gray-400"
                           readonly>
                    <p class="text-gray-500 text-sm mt-1">Your role cannot be changed</p>
                </div>
            </div>

            <div class="flex items-center gap-3 mt-6 pt-6 border-t border-gray-700">
                <button type="submit"
                        class="px-6 py-3 bg-blue-600 text-white rounded-lg flex items-center gap-2">
                    <i class="fas fa-save"></i>
                    <span>Save Changes</span>
                </button>
                <a href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : (auth()->user()->role === 'lead' ? route('team.dashboard') : route('dashboards.member')) }}"
                   class="px-6 py-3 bg-gray-700 text-white rounded-lg">
                    Cancel
                </a>
            </div>
        </form>
    </div>

    <!-- Change Password Form -->
    <div class="bg-gray-800 border border-gray-700 rounded-xl p-6">
        <h2 class="text-2xl font-bold text-white mb-6">
            <i class="fas fa-lock mr-2"></i>
            Change Password
        </h2>

        <form action="{{ route('profile.updatePassword') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="space-y-4">
                <!-- Current Password -->
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">
                        Current Password <span class="text-red-400">*</span>
                    </label>
                    <input type="password" 
                           name="current_password"
                           class="w-full px-4 py-3 bg-gray-900 border border-gray-700 rounded-lg text-white focus:border-blue-500 focus:ring focus:ring-blue-500/20"
                           required>
                    @error('current_password')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- New Password -->
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">
                        New Password <span class="text-red-400">*</span>
                    </label>
                    <input type="password" 
                           name="password"
                           class="w-full px-4 py-3 bg-gray-900 border border-gray-700 rounded-lg text-white focus:border-blue-500 focus:ring focus:ring-blue-500/20"
                           required>
                    <p class="text-gray-500 text-sm mt-1">Minimum 8 characters</p>
                    @error('password')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Confirm Password -->
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">
                        Confirm New Password <span class="text-red-400">*</span>
                    </label>
                    <input type="password" 
                           name="password_confirmation"
                           class="w-full px-4 py-3 bg-gray-900 border border-gray-700 rounded-lg text-white focus:border-blue-500 focus:ring focus:ring-blue-500/20"
                           required>
                </div>
            </div>

            <div class="mt-6 pt-6 border-t border-gray-700">
                <button type="submit"
                        class="px-6 py-3 bg-red-600 text-white rounded-lg flex items-center gap-2">
                    <i class="fas fa-key"></i>
                    <span>Update Password</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
