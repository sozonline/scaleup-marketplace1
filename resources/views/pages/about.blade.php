@extends('layouts.app')

@section('title', 'О компании - ScaleUp Marketplace')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <h1 class="text-4xl font-bold text-gray-900 mb-8">О компании</h1>
    
    <div class="prose max-w-none">
        <p class="text-lg text-gray-700 mb-6">
            ScaleUp Marketplace - это ведущая платформа для размещения и поиска франшиз в Казахстане.
        </p>
        
        <h2 class="text-2xl font-bold text-gray-900 mt-8 mb-4">Наша миссия</h2>
        <p class="text-gray-700 mb-6">
            Мы помогаем предпринимателям найти идеальную франшизу для инвестирования, а франчайзерам - найти надежных партнеров для развития своего бизнеса.
        </p>
        
        <h2 class="text-2xl font-bold text-gray-900 mt-8 mb-4">Наши услуги</h2>
        <ul class="list-disc list-inside text-gray-700 space-y-2">
            <li>Размещение франшиз на маркетплейсе</li>
            <li>Проверка и аудит франшиз</li>
            <li>Разработка франшиз под ключ</li>
            <li>Консультации и поддержка</li>
            <li>Маркетинговые услуги</li>
        </ul>
    </div>
</div>
@endsection

