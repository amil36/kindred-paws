@extends('layouts.app')

@section('title', 'Login Admin - Kindred Paws')

@section('content')
<div class="max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop py-stack-lg min-h-screen flex items-center justify-center">
    <div class="max-w-md w-full bg-surface-container-lowest rounded-[32px] shadow-[0_30px_60px_rgba(244,162,97,0.08)] overflow-hidden">
        <div class="bg-primary-container/20 px-6 py-8 text-center">
            <div class="w-16 h-16 bg-primary rounded-full flex items-center justify-center mx-auto mb-4 shadow-lg">
                <span class="material-symbols-outlined text-white text-3xl">admin_panel_settings</span>
            </div>
            <h1 class="font-headline-lg text-headline-lg text-primary">Admin Login</h1>
            <p class="text-body-md text-on-surface-variant mt-2">Masuk ke panel administrator</p>
        </div>

        <div class="p-6 md:p-8">
            <form method="POST" action="{{ route('login') }}" class="space-y-6">
                @csrf

                <div class="space-y-2">
                    <label for="email" class="text-label-md text-on-surface-variant">Email</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus
                           class="w-full px-4 py-3 rounded-xl border-2 @error('email') border-error @else border-outline-variant @enderror focus:border-primary focus:ring-0 outline-none">
                    @error('email')
                        <p class="text-error text-label-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-2">
                    <label for="password" class="text-label-md text-on-surface-variant">Password</label>
                    <input type="password" name="password" id="password" required
                           class="w-full px-4 py-3 rounded-xl border-2 border-outline-variant focus:border-primary focus:ring-0 outline-none">
                </div>

                <div class="flex items-center justify-between">
                    <label class="flex items-center gap-2">
                        <input type="checkbox" name="remember" class="rounded border-outline-variant text-primary focus:ring-primary w-4 h-4">
                        <span class="text-label-md text-on-surface-variant">Ingat saya</span>
                    </label>
                </div>

                <button type="submit" class="w-full bg-primary text-on-primary py-3 rounded-full font-headline-md font-bold shadow-md hover:shadow-lg hover:scale-[1.02] active:scale-[0.98] transition-all flex items-center justify-center gap-2">
                    <span class="material-symbols-outlined">login</span>
                    Masuk
                </button>
            </form>
        </div>
    </div>
</div>
@endsection