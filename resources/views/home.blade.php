@extends('layouts.app')

@section('title', 'Главная - ScaleUp Marketplace')

@section('content')
<!-- Верхний баннер -->
@if(isset($topBanners) && $topBanners->count() > 0)
    <div class="bg-gray-100 py-4">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                @foreach($topBanners as $banner)
                    <a href="{{ $banner->link ?? '#' }}" class="block">
                        <img src="{{ Storage::url($banner->image) }}" alt="{{ $banner->title }}" class="w-full h-32 object-cover rounded-lg">
                    </a>
                @endforeach
            </div>
        </div>
    </div>
@endif

<!-- GOLD франшизы -->
@if(isset($goldFranchises) && $goldFranchises->count() > 0)
    <section class="py-12 bg-gradient-to-br from-purple-50 to-pink-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-bold text-gray-900 mb-8">GOLD франшизы</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                @foreach($goldFranchises as $franchise)
                    <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow">
                        <div class="relative">
                            @if($franchise->logo)
                                <img src="{{ Storage::url($franchise->logo) }}" alt="{{ $franchise->title }}" class="w-full h-64 object-cover">
                            @endif
                            <div class="absolute top-4 right-4 flex space-x-2">
                                @if($franchise->is_verified_scaleup)
                                    <span class="bg-purple-600 text-white px-3 py-1 rounded-full text-sm flex items-center">
                                        ⭐ Проверенный ScaleUp
                                    </span>
                                @endif
                                @if($franchise->is_developed_scaleup)
                                    <span class="bg-red-600 text-white px-3 py-1 rounded-full text-sm flex items-center">
                                        🔴 Разработанный ScaleUp
                                    </span>
                                @endif
                            </div>
                        </div>
                        <div class="p-6">
                            <h3 class="text-2xl font-bold text-gray-900 mb-2">{{ $franchise->title }}</h3>
                            <p class="text-gray-600 mb-4">{{ Str::limit($franchise->short_description ?? $franchise->description, 150) }}</p>
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm text-gray-500">Инвестиции</p>
                                    <p class="text-lg font-semibold text-gray-900">{{ number_format($franchise->investment_min, 0, ',', ' ') }} - {{ number_format($franchise->investment_max, 0, ',', ' ') }} ₸</p>
                                </div>
                                <a href="{{ route('franchises.show', $franchise->slug) }}" class="bg-purple-600 text-white px-6 py-2 rounded-lg hover:bg-purple-700">Подробнее</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endif

<!-- Центральные баннеры -->
@if(isset($centerBanners) && $centerBanners->count() > 0)
    <div class="py-8 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                @foreach($centerBanners as $banner)
                    <a href="{{ $banner->link ?? '#' }}" class="block">
                        <img src="{{ Storage::url($banner->image) }}" alt="{{ $banner->title }}" class="w-full h-40 object-cover rounded-lg">
                    </a>
                @endforeach
            </div>
        </div>
    </div>
@endif

<!-- SILVER франшизы -->
@if(isset($silverFranchises) && $silverFranchises->count() > 0)
    <section class="py-12 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-bold text-gray-900 mb-8">SILVER франшизы</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($silverFranchises as $franchise)
                    <div class="bg-white border border-gray-200 rounded-lg overflow-hidden hover:shadow-lg transition-shadow">
                        @if($franchise->logo)
                            <img src="{{ Storage::url($franchise->logo) }}" alt="{{ $franchise->title }}" class="w-full h-48 object-cover">
                        @endif
                        <div class="p-4">
                            <div class="flex items-center justify-between mb-2">
                                <h3 class="text-lg font-bold text-gray-900">{{ $franchise->title }}</h3>
                                @if($franchise->is_verified_scaleup)
                                    <span class="text-purple-600">⭐</span>
                                @endif
                                @if($franchise->is_developed_scaleup)
                                    <span class="text-red-600">🔴</span>
                                @endif
                            </div>
                            <p class="text-gray-600 text-sm mb-3">{{ Str::limit($franchise->short_description ?? $franchise->description, 100) }}</p>
                            <div class="flex items-center justify-between">
                                <p class="text-sm font-semibold text-gray-900">{{ number_format($franchise->investment_min, 0, ',', ' ') }} ₸</p>
                                <a href="{{ route('franchises.show', $franchise->slug) }}" class="text-purple-600 hover:text-purple-700 text-sm font-medium">Подробнее →</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endif

<!-- ECONOM франшизы -->
@if(isset($economFranchises) && $economFranchises->count() > 0)
    <section class="py-12 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-bold text-gray-900 mb-8">ECONOM франшизы</h2>
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
                @foreach($economFranchises as $franchise)
                    <div class="bg-white rounded-lg overflow-hidden hover:shadow-md transition-shadow">
                        @if($franchise->logo)
                            <img src="{{ Storage::url($franchise->logo) }}" alt="{{ $franchise->title }}" class="w-full h-32 object-cover">
                        @endif
                        <div class="p-3">
                            <h3 class="text-sm font-bold text-gray-900 mb-1">{{ Str::limit($franchise->title, 30) }}</h3>
                            <p class="text-xs text-gray-600 mb-2">{{ number_format($franchise->investment_min, 0, ',', ' ') }} ₸</p>
                            <a href="{{ route('franchises.show', $franchise->slug) }}" class="text-xs text-purple-600 hover:text-purple-700">Подробнее</a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endif

<!-- Каталог (только логотипы) -->
@if(isset($catalogFranchises) && $catalogFranchises->count() > 0)
    <section class="py-12 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-bold text-gray-900 mb-8">Каталог франшиз</h2>
            <div class="grid grid-cols-4 md:grid-cols-6 lg:grid-cols-8 gap-4">
                @foreach($catalogFranchises as $franchise)
                    <a href="{{ route('franchises.show', $franchise->slug) }}" class="block bg-white p-4 rounded-lg hover:shadow-md transition-shadow">
                        @if($franchise->logo)
                            <img src="{{ Storage::url($franchise->logo) }}" alt="{{ $franchise->title }}" class="w-full h-20 object-contain">
                        @endif
                    </a>
                @endforeach
            </div>
        </div>
    </section>
@endif

<!-- Баннеры в подвале -->
@if(isset($footerBanners) && $footerBanners->count() > 0)
    <div class="py-8 bg-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                @foreach($footerBanners as $banner)
                    <a href="{{ $banner->link ?? '#' }}" class="block">
                        <img src="{{ Storage::url($banner->image) }}" alt="{{ $banner->title }}" class="w-full h-24 object-cover rounded-lg">
                    </a>
                @endforeach
            </div>
        </div>
    </div>
@endif
@endsection

