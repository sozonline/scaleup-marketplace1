@extends('layouts.app')

@section('title', 'Каталог франшиз - ScaleUp Marketplace')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-3xl font-bold text-gray-900 mb-8">Каталог франшиз</h1>
    
    <!-- Фильтры -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-8">
        <form method="GET" action="{{ route('franchises.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Категория</label>
                <select name="category_id" class="w-full border-gray-300 rounded-md shadow-sm">
                    <option value="">Все категории</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Ниша</label>
                <select name="niche_id" class="w-full border-gray-300 rounded-md shadow-sm">
                    <option value="">Все ниши</option>
                    @foreach($niches as $niche)
                        <option value="{{ $niche->id }}" {{ request('niche_id') == $niche->id ? 'selected' : '' }}>
                            {{ $niche->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Инвестиции от</label>
                <input type="number" name="investment_min" value="{{ request('investment_min') }}" placeholder="0" class="w-full border-gray-300 rounded-md shadow-sm">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Инвестиции до</label>
                <input type="number" name="investment_max" value="{{ request('investment_max') }}" placeholder="10000000" class="w-full border-gray-300 rounded-md shadow-sm">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Уровень</label>
                <select name="level" class="w-full border-gray-300 rounded-md shadow-sm">
                    <option value="">Все уровни</option>
                    <option value="gold" {{ request('level') == 'gold' ? 'selected' : '' }}>GOLD</option>
                    <option value="silver" {{ request('level') == 'silver' ? 'selected' : '' }}>SILVER</option>
                    <option value="econom" {{ request('level') == 'econom' ? 'selected' : '' }}>ECONOM</option>
                    <option value="catalog" {{ request('level') == 'catalog' ? 'selected' : '' }}>Каталог</option>
                </select>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Поиск</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Название франшизы" class="w-full border-gray-300 rounded-md shadow-sm">
            </div>
            
            <div class="flex items-end">
                <button type="submit" class="bg-purple-600 text-white px-6 py-2 rounded-lg hover:bg-purple-700 w-full">Применить фильтры</button>
            </div>
        </form>
    </div>
    
    <!-- Список франшиз -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($franchises as $franchise)
            <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition-shadow">
                @if($franchise->logo)
                    <img src="{{ Storage::url($franchise->logo) }}" alt="{{ $franchise->title }}" class="w-full h-48 object-cover">
                @endif
                <div class="p-6">
                    <div class="flex items-start justify-between mb-2">
                        <h3 class="text-xl font-bold text-gray-900">{{ $franchise->title }}</h3>
                        <div class="flex space-x-1">
                            @if($franchise->is_verified_scaleup)
                                <span class="text-purple-600" title="Проверенный ScaleUp">⭐</span>
                            @endif
                            @if($franchise->is_developed_scaleup)
                                <span class="text-red-600" title="Разработанный ScaleUp">🔴</span>
                            @endif
                        </div>
                    </div>
                    
                    <p class="text-gray-600 text-sm mb-4">{{ Str::limit($franchise->short_description ?? $franchise->description, 120) }}</p>
                    
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <p class="text-sm text-gray-500">Инвестиции</p>
                            <p class="text-lg font-semibold text-gray-900">
                                {{ number_format($franchise->investment_min, 0, ',', ' ') }} - {{ number_format($franchise->investment_max, 0, ',', ' ') }} ₸
                            </p>
                        </div>
                    </div>
                    
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-4 text-sm text-gray-500">
                            <span>👁 {{ $franchise->views_count }}</span>
                            <span>❤️ {{ $franchise->likes_count }}</span>
                        </div>
                        <a href="{{ route('franchises.show', $franchise->slug) }}" class="bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700 text-sm">Подробнее</a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-12">
                <p class="text-gray-500 text-lg">Франшизы не найдены</p>
            </div>
        @endforelse
    </div>
    
    <!-- Пагинация -->
    <div class="mt-8">
        {{ $franchises->links() }}
    </div>
</div>
@endsection

