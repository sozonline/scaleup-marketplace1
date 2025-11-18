@extends('layouts.app')

@section('title', 'Добавить франшизу - ScaleUp Marketplace')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-3xl font-bold text-gray-900 mb-8">Добавить франшизу</h1>
    
    <form action="{{ route('franchisor.franchises.store') }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-lg shadow-md p-6">
        @csrf
        
        <div class="space-y-6">
            <div>
                <label for="title" class="block text-sm font-medium text-gray-700 mb-2">Название франшизы *</label>
                <input type="text" id="title" name="title" value="{{ old('title') }}" required class="w-full border-gray-300 rounded-md shadow-sm">
                @error('title')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
            
            <div>
                <label for="short_description" class="block text-sm font-medium text-gray-700 mb-2">Краткое описание</label>
                <textarea id="short_description" name="short_description" rows="3" class="w-full border-gray-300 rounded-md shadow-sm">{{ old('short_description') }}</textarea>
            </div>
            
            <div>
                <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Полное описание *</label>
                <textarea id="description" name="description" rows="6" required class="w-full border-gray-300 rounded-md shadow-sm">{{ old('description') }}</textarea>
                @error('description')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
            
            <div>
                <label for="logo" class="block text-sm font-medium text-gray-700 mb-2">Логотип</label>
                <input type="file" id="logo" name="logo" accept="image/*" class="w-full border-gray-300 rounded-md shadow-sm">
            </div>
            
            <div>
                <label for="images" class="block text-sm font-medium text-gray-700 mb-2">Изображения (до 10 шт)</label>
                <input type="file" id="images" name="images[]" accept="image/*" multiple class="w-full border-gray-300 rounded-md shadow-sm">
            </div>
            
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="investment_min" class="block text-sm font-medium text-gray-700 mb-2">Инвестиции от (₸) *</label>
                    <input type="number" id="investment_min" name="investment_min" value="{{ old('investment_min') }}" required step="0.01" class="w-full border-gray-300 rounded-md shadow-sm">
                </div>
                
                <div>
                    <label for="investment_max" class="block text-sm font-medium text-gray-700 mb-2">Инвестиции до (₸) *</label>
                    <input type="number" id="investment_max" name="investment_max" value="{{ old('investment_max') }}" required step="0.01" class="w-full border-gray-300 rounded-md shadow-sm">
                </div>
            </div>
            
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="payback_period" class="block text-sm font-medium text-gray-700 mb-2">Окупаемость (месяцев)</label>
                    <input type="number" id="payback_period" name="payback_period" value="{{ old('payback_period') }}" class="w-full border-gray-300 rounded-md shadow-sm">
                </div>
                
                <div>
                    <label for="profit_percentage" class="block text-sm font-medium text-gray-700 mb-2">Прибыль (%)</label>
                    <input type="number" id="profit_percentage" name="profit_percentage" value="{{ old('profit_percentage') }}" step="0.01" class="w-full border-gray-300 rounded-md shadow-sm">
                </div>
            </div>
            
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="category_id" class="block text-sm font-medium text-gray-700 mb-2">Категория</label>
                    <select id="category_id" name="category_id" class="w-full border-gray-300 rounded-md shadow-sm">
                        <option value="">Выберите категорию</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <div>
                    <label for="niche_id" class="block text-sm font-medium text-gray-700 mb-2">Ниша</label>
                    <select id="niche_id" name="niche_id" class="w-full border-gray-300 rounded-md shadow-sm">
                        <option value="">Выберите нишу</option>
                        @foreach($niches as $niche)
                            <option value="{{ $niche->id }}" {{ old('niche_id') == $niche->id ? 'selected' : '' }}>
                                {{ $niche->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
            
            <div>
                <label for="level" class="block text-sm font-medium text-gray-700 mb-2">Уровень *</label>
                <select id="level" name="level" required class="w-full border-gray-300 rounded-md shadow-sm">
                    <option value="econom" {{ old('level') == 'econom' ? 'selected' : '' }}>ECONOM</option>
                    <option value="silver" {{ old('level') == 'silver' ? 'selected' : '' }}>SILVER</option>
                    <option value="gold" {{ old('level') == 'gold' ? 'selected' : '' }}>GOLD</option>
                    <option value="catalog" {{ old('level') == 'catalog' ? 'selected' : '' }}>Каталог</option>
                </select>
            </div>
            
            <div>
                <label for="price" class="block text-sm font-medium text-gray-700 mb-2">Цена размещения (₸)</label>
                <input type="number" id="price" name="price" value="{{ old('price') }}" step="0.01" class="w-full border-gray-300 rounded-md shadow-sm">
            </div>
        </div>
        
        <div class="mt-6 flex items-center justify-end space-x-4">
            <a href="{{ route('franchisor.franchises.index') }}" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-300">Отмена</a>
            <button type="submit" class="bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700">Создать франшизу</button>
        </div>
    </form>
</div>
@endsection

