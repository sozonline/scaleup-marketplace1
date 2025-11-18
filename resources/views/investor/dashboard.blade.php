@extends('layouts.app')

@section('title', 'Мой кабинет - ScaleUp Marketplace')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-3xl font-bold text-gray-900 mb-8">Мой кабинет</h1>
    
    <!-- Избранные франшизы -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-8">
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Избранные франшизы</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @forelse($likedFranchises as $like)
                <div class="border border-gray-200 rounded-lg overflow-hidden">
                    @if($like->franchise->logo)
                        <img src="{{ Storage::url($like->franchise->logo) }}" alt="{{ $like->franchise->title }}" class="w-full h-32 object-cover">
                    @endif
                    <div class="p-4">
                        <h3 class="font-bold text-gray-900 mb-2">{{ $like->franchise->title }}</h3>
                        <p class="text-sm text-gray-600 mb-3">{{ number_format($like->franchise->investment_min, 0, ',', ' ') }} ₸</p>
                        <a href="{{ route('franchises.show', $like->franchise->slug) }}" class="text-purple-600 hover:text-purple-700 text-sm">Подробнее →</a>
                    </div>
                </div>
            @empty
                <p class="col-span-full text-gray-500">У вас пока нет избранных франшиз</p>
            @endforelse
        </div>
        {{ $likedFranchises->links() }}
    </div>
    
    <!-- Мои заявки -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-8">
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Мои заявки</h2>
        <div class="space-y-4">
            @forelse($applications as $application)
                <div class="border border-gray-200 rounded-lg p-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="font-bold text-gray-900">{{ $application->franchise->title }}</h3>
                            <p class="text-sm text-gray-600">{{ $application->created_at->format('d.m.Y H:i') }}</p>
                        </div>
                        <span class="px-3 py-1 rounded-full text-sm 
                            {{ $application->status == 'approved' ? 'bg-green-100 text-green-800' : 
                               ($application->status == 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                            {{ ucfirst($application->status) }}
                        </span>
                    </div>
                </div>
            @empty
                <p class="text-gray-500">У вас пока нет заявок</p>
            @endforelse
        </div>
        {{ $applications->links() }}
    </div>
    
    <!-- Мои вопросы -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Мои вопросы</h2>
        <div class="space-y-4">
            @forelse($questions as $question)
                <div class="border border-gray-200 rounded-lg p-4">
                    <div class="mb-2">
                        <h3 class="font-bold text-gray-900">{{ $question->franchise->title }}</h3>
                        <p class="text-sm text-gray-600">{{ $question->created_at->format('d.m.Y H:i') }}</p>
                    </div>
                    <p class="text-gray-700 mb-2"><strong>Вопрос:</strong> {{ $question->question }}</p>
                    @if($question->answer)
                        <p class="text-gray-600"><strong>Ответ:</strong> {{ $question->answer }}</p>
                    @else
                        <p class="text-gray-400 italic">Ожидает ответа</p>
                    @endif
                </div>
            @empty
                <p class="text-gray-500">У вас пока нет вопросов</p>
            @endforelse
        </div>
        {{ $questions->links() }}
    </div>
</div>
@endsection

