@extends('layouts.app')

@section('title', 'Услуги - ScaleUp Marketplace')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <h1 class="text-4xl font-bold text-gray-900 mb-12 text-center">Наши услуги</h1>
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="text-4xl mb-4">👥</div>
            <h3 class="text-xl font-bold text-gray-900 mb-3">Клуб франчайзеров</h3>
            <p class="text-gray-600">Присоединяйтесь к нашему клубу и получайте эксклюзивные возможности для развития бизнеса.</p>
        </div>
        
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="text-4xl mb-4">📦</div>
            <h3 class="text-xl font-bold text-gray-900 mb-3">Упаковка франшизы</h3>
            <p class="text-gray-600">Профессиональная упаковка вашей франшизы для успешной продажи.</p>
        </div>
        
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="text-4xl mb-4">💰</div>
            <h3 class="text-xl font-bold text-gray-900 mb-3">Продажа франшизы</h3>
            <p class="text-gray-600">Помощь в поиске и привлечении инвесторов для вашей франшизы.</p>
        </div>
        
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="text-4xl mb-4">📱</div>
            <h3 class="text-xl font-bold text-gray-900 mb-3">SMM продвижение</h3>
            <p class="text-gray-600">Комплексное продвижение франшизы в социальных сетях.</p>
        </div>
        
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="text-4xl mb-4">✅</div>
            <h3 class="text-xl font-bold text-gray-900 mb-3">Аудит франшизы</h3>
            <p class="text-gray-600">Проверка и аудит документов франшизы для получения статуса "Проверенный ScaleUp".</p>
        </div>
        
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="text-4xl mb-4">🚀</div>
            <h3 class="text-xl font-bold text-gray-900 mb-3">Разработка франшизы</h3>
            <p class="text-gray-600">Создание франшизы под ключ с получением статуса "Разработанный ScaleUp".</p>
        </div>
    </div>
</div>
@endsection

