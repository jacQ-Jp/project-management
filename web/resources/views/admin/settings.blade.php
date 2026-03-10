@extends('layouts.app')

@section('title', 'Settings')
@section('subtitle', 'Kelola profil dan pengaturan akun Anda')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Profile Settings -->
    <div class="bg-gray-800/50 backdrop-blur-lg rounded-xl border border-gray-700/50 overflow-hidden">
        <div class="p-6 border-b border-gray-700/50">
            <h2 class="text-xl font-bold text-white flex items-center gap-2">
                <i class="fas fa-user-circle text-blue-400"></i>
                Profil Saya
            </h2>
            <p class="text-sm text-gray-400 mt-1">Update informasi profil Anda</p>
        </div>
        
        <form action="{{ route('admin.settings.update.profile') }}" method="POST" class="p-6">
            @csrf
            @method('PUT')
            
            <div class="space-y-6">
                <!-- Name -->
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-300 mb-2">
                        Nama Lengkap <span class="text-red-400">*</span>
                    </label>
                    <div class="relative">
                        <i class="fas fa-user absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                        <input 
                            type="text" 
                            id="name" 
                            name="name" 
                            value="{{ old('name', Auth::user()->name) }}"
                            class="w-full pl-12 pr-4 py-3 bg-gray-700/50 border @error('name') border-red-500 @else border-gray-600 @enderror rounded-lg text-white placeholder-gray-400 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition-all"
                            placeholder="Nama lengkap"
                            required
                        >
                    </div>
                    @error('name')
                        <p class="mt-2 text-sm text-red-400">
                            <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Email -->
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-300 mb-2">
                        Email <span class="text-red-400">*</span>
                    </label>
                    <div class="relative">
                        <i class="fas fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                        <input 
                            type="email" 
                            id="email" 
                            name="email" 
                            value="{{ old('email', Auth::user()->email) }}"
                            class="w-full pl-12 pr-4 py-3 bg-gray-700/50 border @error('email') border-red-500 @else border-gray-600 @enderror rounded-lg text-white placeholder-gray-400 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition-all"
                            placeholder="Email"
                            required
                        >
                    </div>
                    @error('email')
                        <p class="mt-2 text-sm text-red-400">
                            <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Role (read-only) -->
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">
                        Role
                    </label>
                    <div class="relative">
                        <i class="fas fa-shield-alt absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                        <input 
                            type="text" 
                            value="{{ ucfirst(Auth::user()->role) }}"
                            class="w-full pl-12 pr-4 py-3 bg-gray-700/30 border border-gray-600 rounded-lg text-gray-400 cursor-not-allowed"
                            readonly
                        >
                    </div>
                    <p class="mt-2 text-xs text-gray-500">Role tidak dapat diubah sendiri</p>
                </div>
            </div>

            <div class="mt-8 flex gap-3">
                <button 
                    type="submit" 
                    class="px-6 py-3 bg-gradient-to-r from-blue-600 to-blue-700 text-white rounded-lg hover:from-blue-700 hover:to-blue-800 transition-all shadow-lg hover:shadow-blue-500/50 flex items-center gap-2"
                >
                    <i class="fas fa-save"></i>
                    <span>Simpan Perubahan</span>
                </button>
            </div>
        </form>
    </div>

    <!-- Password Settings -->
    <div class="bg-gray-800/50 backdrop-blur-lg rounded-xl border border-gray-700/50 overflow-hidden">
        <div class="p-6 border-b border-gray-700/50">
            <h2 class="text-xl font-bold text-white flex items-center gap-2">
                <i class="fas fa-lock text-purple-400"></i>
                Ganti Password
            </h2>
            <p class="text-sm text-gray-400 mt-1">Update password untuk keamanan akun Anda</p>
        </div>
        
        <form action="{{ route('admin.settings.update.password') }}" method="POST" class="p-6">
            @csrf
            @method('PUT')
            
            <div class="space-y-6">
                <!-- Current Password -->
                <div>
                    <label for="current_password" class="block text-sm font-medium text-gray-300 mb-2">
                        Password Lama <span class="text-red-400">*</span>
                    </label>
                    <div class="relative" x-data="{ show: false }">
                        <i class="fas fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                        <input 
                            :type="show ? 'text' : 'password'"
                            id="current_password" 
                            name="current_password" 
                            class="w-full pl-12 pr-12 py-3 bg-gray-700/50 border @error('current_password') border-red-500 @else border-gray-600 @enderror rounded-lg text-white placeholder-gray-400 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition-all"
                            placeholder="Masukkan password lama"
                        >
                        <button 
                            type="button"
                            @click="show = !show"
                            class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-white transition-colors"
                        >
                            <i :class="show ? 'fas fa-eye-slash' : 'fas fa-eye'"></i>
                        </button>
                    </div>
                    @error('current_password')
                        <p class="mt-2 text-sm text-red-400">
                            <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- New Password -->
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-300 mb-2">
                        Password Baru <span class="text-red-400">*</span>
                    </label>
                    <div class="relative" x-data="{ show: false }">
                        <i class="fas fa-key absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                        <input 
                            :type="show ? 'text' : 'password'"
                            id="password" 
                            name="password" 
                            class="w-full pl-12 pr-12 py-3 bg-gray-700/50 border @error('password') border-red-500 @else border-gray-600 @enderror rounded-lg text-white placeholder-gray-400 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition-all"
                            placeholder="Masukkan password baru (min. 8 karakter)"
                        >
                        <button 
                            type="button"
                            @click="show = !show"
                            class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-white transition-colors"
                        >
                            <i :class="show ? 'fas fa-eye-slash' : 'fas fa-eye'"></i>
                        </button>
                    </div>
                    @error('password')
                        <p class="mt-2 text-sm text-red-400">
                            <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Confirm Password -->
                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-300 mb-2">
                        Konfirmasi Password Baru <span class="text-red-400">*</span>
                    </label>
                    <div class="relative" x-data="{ show: false }">
                        <i class="fas fa-check-circle absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                        <input 
                            :type="show ? 'text' : 'password'"
                            id="password_confirmation" 
                            name="password_confirmation" 
                            class="w-full pl-12 pr-12 py-3 bg-gray-700/50 border border-gray-600 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition-all"
                            placeholder="Konfirmasi password baru"
                        >
                        <button 
                            type="button"
                            @click="show = !show"
                            class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-white transition-colors"
                        >
                            <i :class="show ? 'fas fa-eye-slash' : 'fas fa-eye'"></i>
                        </button>
                    </div>
                </div>
            </div>

            <div class="mt-8 flex gap-3">
                <button 
                    type="submit" 
                    class="px-6 py-3 bg-gradient-to-r from-purple-600 to-purple-700 text-white rounded-lg hover:from-purple-700 hover:to-purple-800 transition-all shadow-lg hover:shadow-purple-500/50 flex items-center gap-2"
                >
                    <i class="fas fa-save"></i>
                    <span>Update Password</span>
                </button>
            </div>
        </form>
    </div>

    <!-- Account Info -->
    <div class="bg-gray-800/50 backdrop-blur-lg rounded-xl border border-gray-700/50 overflow-hidden">
        <div class="p-6 border-b border-gray-700/50">
            <h2 class="text-xl font-bold text-white flex items-center gap-2">
                <i class="fas fa-info-circle text-green-400"></i>
                Informasi Akun
            </h2>
        </div>
        
        <div class="p-6 space-y-4">
            <div class="flex justify-between items-center py-3 border-b border-gray-700/30">
                <span class="text-gray-400">User ID</span>
                <span class="text-white font-mono">{{ Auth::user()->id }}</span>
            </div>
            <div class="flex justify-between items-center py-3 border-b border-gray-700/30">
                <span class="text-gray-400">Terdaftar Sejak</span>
                <span class="text-white">{{ Auth::user()->created_at->format('d M Y, H:i') }}</span>
            </div>
            <div class="flex justify-between items-center py-3">
                <span class="text-gray-400">Terakhir Update</span>
                <span class="text-white">{{ Auth::user()->updated_at->format('d M Y, H:i') }}</span>
            </div>
        </div>
    </div>
</div>
@endsection
