@extends('layouts.app')

@section('title', 'Edit Profile')

@section('content')
<div class="max-w-4xl mx-auto">
    <!-- Header -->
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-white mb-2">
            <i class="fas fa-user-edit mr-2 text-blue-400"></i> Edit Profile
        </h1>
        <p class="text-gray-400">Kelola informasi pribadi Anda</p>
    </div>

    <!-- Success/Error Messages -->
    @if(session('success'))
    <div class="bg-green-600/20 border border-green-500/30 text-green-400 px-4 py-3 rounded-lg mb-6">
        <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
    </div>
    @endif

    @if($errors->any())
    <div class="bg-red-600/20 border border-red-500/30 text-red-400 px-4 py-3 rounded-lg mb-6">
        <i class="fas fa-exclamation-circle mr-2"></i>
        <ul class="list-disc list-inside">
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Left Sidebar - Avatar -->
        <div class="md:col-span-1">
            <div class="bg-gray-800/50 backdrop-blur-lg rounded-xl border border-gray-700/50 p-6 text-center">
                <div class="mb-4">
                    @if($user->avatar)
                    <img src="{{ Storage::url($user->avatar) }}" alt="Avatar" 
                         class="w-32 h-32 rounded-full mx-auto object-cover border-4 border-gray-700">
                    @else
                    <div class="w-32 h-32 rounded-full mx-auto bg-gradient-to-br from-blue-600 to-purple-600 flex items-center justify-center text-4xl font-bold text-white border-4 border-gray-700">
                        {{ strtoupper(substr($user->full_name, 0, 1)) }}
                    </div>
                    @endif
                </div>

                <h2 class="text-xl font-bold text-white">{{ $user->full_name }}</h2>
                <p class="text-gray-400 text-sm mb-1">@{{ $user->username }}</p>
                <p class="text-gray-500 text-xs mb-4">{{ $user->email }}</p>

                <div class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium
                    @if($user->role === 'admin') bg-red-600/20 text-red-400 border border-red-500/30
                    @else bg-blue-600/20 text-blue-400 border border-blue-500/30
                    @endif">
                    <i class="fas fa-user-shield mr-1"></i> {{ ucfirst($user->role) }}
                </div>
            </div>
        </div>

        <!-- Right Content - Forms -->
        <div class="md:col-span-2 space-y-6">
            <!-- Update Profile Information -->
            <div class="bg-gray-800/50 backdrop-blur-lg rounded-xl border border-gray-700/50 p-6">
                <h2 class="text-xl font-semibold text-white mb-4">
                    <i class="fas fa-id-card text-blue-400 mr-2"></i> Informasi Pribadi
                </h2>

                <form action="{{ route('profile.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="space-y-4">
                        <!-- Full Name -->
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">
                                Nama Lengkap <span class="text-red-400">*</span>
                            </label>
                            <input type="text" name="full_name" value="{{ old('full_name', $user->full_name) }}" required
                                   class="w-full bg-gray-700 border border-gray-600 text-white rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            @error('full_name')
                            <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Username -->
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">
                                Username <span class="text-red-400">*</span>
                            </label>
                            <input type="text" name="username" value="{{ old('username', $user->username) }}" required
                                   class="w-full bg-gray-700 border border-gray-600 text-white rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            @error('username')
                            <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Email -->
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">
                                Email <span class="text-red-400">*</span>
                            </label>
                            <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                                   class="w-full bg-gray-700 border border-gray-600 text-white rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            @error('email')
                            <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="submit" class="w-full px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors font-medium">
                            <i class="fas fa-save mr-2"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>

            <!-- Update Password -->
            <div class="bg-gray-800/50 backdrop-blur-lg rounded-xl border border-gray-700/50 p-6">
                <h2 class="text-xl font-semibold text-white mb-4">
                    <i class="fas fa-lock text-yellow-400 mr-2"></i> Ubah Password
                </h2>

                <form action="{{ route('profile.updatePassword') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="space-y-4">
                        <!-- Current Password -->
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">
                                Password Lama <span class="text-red-400">*</span>
                            </label>
                            <input type="password" name="current_password" required
                                   class="w-full bg-gray-700 border border-gray-600 text-white rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            @error('current_password')
                            <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- New Password -->
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">
                                Password Baru <span class="text-red-400">*</span>
                            </label>
                            <input type="password" name="password" required
                                   class="w-full bg-gray-700 border border-gray-600 text-white rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <p class="text-xs text-gray-500 mt-1">Minimal 8 karakter</p>
                            @error('password')
                            <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Confirm Password -->
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">
                                Konfirmasi Password Baru <span class="text-red-400">*</span>
                            </label>
                            <input type="password" name="password_confirmation" required
                                   class="w-full bg-gray-700 border border-gray-600 text-white rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        </div>

                        <button type="submit" class="w-full px-4 py-2.5 bg-yellow-600 hover:bg-yellow-700 text-white rounded-lg transition-colors font-medium">
                            <i class="fas fa-key mr-2"></i> Update Password
                        </button>
                    </div>
                </form>
            </div>

            <!-- Account Info -->
            <div class="bg-gray-800/50 backdrop-blur-lg rounded-xl border border-gray-700/50 p-6">
                <h2 class="text-xl font-semibold text-white mb-4">
                    <i class="fas fa-info-circle text-gray-400 mr-2"></i> Informasi Akun
                </h2>
                <div class="space-y-3 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-400">User ID:</span>
                        <span class="text-white font-mono">#{{ $user->user_id }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-400">Role:</span>
                        <span class="text-white font-medium">{{ ucfirst($user->role) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-400">Member Since:</span>
                        <span class="text-white">{{ $user->created_at->format('M d, Y') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
