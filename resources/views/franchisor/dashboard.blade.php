@extends('layouts.app')

@section('title', 'Кабинет франчайзера - ScaleUp Marketplace')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-3xl font-bold text-gray-900 mb-8">Кабинет франчайзера</h1>
    
    <!-- Статистика -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="text-3xl font-bold text-gray-900">{{ $totalViews }}</div>
            <div class="text-gray-600">Просмотры</div>
        </div>
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="text-3xl font-bold text-gray-900">{{ $totalLikes }}</div>
            <div class="text-gray-600">Лайки</div>
        </div>
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="text-3xl font-bold text-gray-900">{{ $totalApplications }}</div>
            <div class="text-gray-600">Заявки</div>
        </div>
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="text-3xl font-bold text-gray-900">{{ $totalClicks }}</div>
            <div class="text-gray-600">Клики</div>
        </div>
    </div>
    
    <!-- Мои франшизы -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-8">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-bold text-gray-900">Мои франшизы</h2>
            <a href="{{ route('franchisor.franchises.create') }}" class="bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700">Добавить франшизу</a>
        </div>
        
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Название</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Статус</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Уровень</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Просмотры</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Действия</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($franchises as $franchise)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">{{ $franchise->title }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                    {{ $franchise->status == 'approved' ? 'bg-green-100 text-green-800' : 
                                       ($franchise->status == 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                    {{ ucfirst($franchise->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ strtoupper($franchise->level) }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $franchise->views_count }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <a href="{{ route('franchisor.analytics', $franchise->id) }}" class="text-purple-600 hover:text-purple-900 mr-3">Аналитика</a>
                                <a href="{{ route('franchisor.franchises.edit', $franchise->id) }}" class="text-blue-600 hover:text-blue-900">Редактировать</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-4 text-center text-gray-500">У вас пока нет франшиз</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- Быстрые действия -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <a href="{{ route('franchisor.support.create') }}" class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow">
            <h3 class="text-xl font-bold text-gray-900 mb-2">Запрос техподдержки</h3>
            <p class="text-gray-600">Создать запрос в службу поддержки</p>
        </a>
        <a href="{{ route('franchisor.franchises.create') }}" class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow">
            <h3 class="text-xl font-bold text-gray-900 mb-2">Добавить франшизу</h3>
            <p class="text-gray-600">Разместить новую франшизу на маркетплейсе</p>
        </a>
    </div>
</div>
@endsection

