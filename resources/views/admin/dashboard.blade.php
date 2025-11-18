@extends('layouts.app')

@section('title', 'Админ-панель - ScaleUp Marketplace')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-3xl font-bold text-gray-900 mb-8">Админ-панель</h1>
    
    <!-- Статистика -->
    <div class="grid grid-cols-1 md:grid-cols-5 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="text-3xl font-bold text-gray-900">{{ $stats['users'] }}</div>
            <div class="text-gray-600">Пользователей</div>
        </div>
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="text-3xl font-bold text-gray-900">{{ $stats['franchises'] }}</div>
            <div class="text-gray-600">Франшиз</div>
        </div>
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="text-3xl font-bold text-yellow-600">{{ $stats['pending_franchises'] }}</div>
            <div class="text-gray-600">На модерации</div>
        </div>
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="text-3xl font-bold text-blue-600">{{ $stats['applications'] }}</div>
            <div class="text-gray-600">Новых заявок</div>
        </div>
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="text-3xl font-bold text-gray-900">{{ $stats['banners'] }}</div>
            <div class="text-gray-600">Баннеров</div>
        </div>
    </div>
    
    <!-- Быстрые ссылки -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <a href="{{ route('admin.franchises.index') }}" class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow">
            <h3 class="text-xl font-bold text-gray-900 mb-2">Франшизы</h3>
            <p class="text-gray-600">Управление франшизами</p>
        </a>
        <a href="{{ route('admin.banners.index') }}" class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow">
            <h3 class="text-xl font-bold text-gray-900 mb-2">Баннеры</h3>
            <p class="text-gray-600">Управление баннерами</p>
        </a>
        <a href="{{ route('admin.users.index') }}" class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow">
            <h3 class="text-xl font-bold text-gray-900 mb-2">Пользователи</h3>
            <p class="text-gray-600">Управление пользователями</p>
        </a>
        <a href="{{ route('admin.service-packages.index') }}" class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow">
            <h3 class="text-xl font-bold text-gray-900 mb-2">Пакеты услуг</h3>
            <p class="text-gray-600">Управление пакетами</p>
        </a>
    </div>
    
    <!-- Последние франшизы -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-8">
        <h2 class="text-2xl font-bold text-gray-900 mb-4">Последние франшизы</h2>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Название</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Автор</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Статус</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Дата</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($recentFranchises as $franchise)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <a href="{{ route('admin.franchises.show', $franchise->id) }}" class="text-sm font-medium text-blue-600 hover:text-blue-900">
                                    {{ $franchise->title }}
                                </a>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $franchise->user->name }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                    {{ $franchise->status == 'approved' ? 'bg-green-100 text-green-800' : 
                                       ($franchise->status == 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                    {{ ucfirst($franchise->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $franchise->created_at->format('d.m.Y') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

