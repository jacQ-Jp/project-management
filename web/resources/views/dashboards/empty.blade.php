@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-gray-900 via-gray-800 to-gray-900 py-12 px-4">
    <div class="max-w-4xl mx-auto">
        <!-- Welcome Card -->
        <div class="bg-gray-800/50 backdrop-blur-lg border border-gray-700/50 rounded-2xl p-12 shadow-xl text-center">
            <div class="w-32 h-32 mx-auto mb-6 rounded-full bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center shadow-2xl">
                <i class="fas fa-user-circle text-6xl text-white"></i>
            </div>
            
            <h1 class="text-4xl font-bold text-white mb-4">
                Selamat Datang, {{ $user->name }}! 👋
            </h1>
            
            <p class="text-xl text-gray-400 mb-8">
                Akun Anda telah berhasil dibuat.
            </p>
            
            <!-- Info Box -->
            <div class="bg-blue-500/10 border border-blue-500/30 rounded-xl p-6 mb-8 max-w-2xl mx-auto">
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 rounded-lg bg-blue-500/20 flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-info-circle text-blue-400 text-2xl"></i>
                    </div>
                    <div class="text-left">
                        <h3 class="text-lg font-semibold text-blue-400 mb-2">Menunggu Penugasan Project</h3>
                        <p class="text-gray-300 text-sm leading-relaxed">
                            Saat ini Anda belum ditugaskan ke project manapun. Silakan hubungi Admin atau Team Lead untuk mendapatkan akses ke project.
                        </p>
                    </div>
                </div>
            </div>
            
            <!-- User Info -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 max-w-xl mx-auto mb-8">
                <div class="bg-gray-900/50 border border-gray-700/50 rounded-xl p-4">
                    <p class="text-gray-500 text-xs mb-1">Email</p>
                    <p class="text-white font-medium">{{ $user->email }}</p>
                </div>
                <div class="bg-gray-900/50 border border-gray-700/50 rounded-xl p-4">
                    <p class="text-gray-500 text-xs mb-1">Role</p>
                    <p class="text-white font-medium capitalize">{{ $user->role }}</p>
                </div>
            </div>
            
            <!-- Actions -->
            <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                <a href="{{ route('logout') }}" 
                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                   class="px-6 py-3 bg-gray-700 hover:bg-gray-600 text-white rounded-lg font-medium transition-all flex items-center gap-2">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </a>
            </div>
            
            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                @csrf
            </form>
        </div>
        
        <!-- Additional Info -->
        <div class="mt-8 text-center">
            <p class="text-gray-500 text-sm">
                <i class="fas fa-question-circle mr-1"></i>
                Ada pertanyaan? Hubungi administrator sistem Anda.
            </p>
        </div>
    </div>
</div>
@endsection
