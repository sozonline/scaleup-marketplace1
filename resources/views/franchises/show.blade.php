@extends('layouts.app')

@section('title', $franchise->title . ' - ScaleUp Marketplace')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Основная информация -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                @if($franchise->logo)
                    <img src="{{ Storage::url($franchise->logo) }}" alt="{{ $franchise->title }}" class="w-full h-64 object-cover">
                @endif
                
                <div class="p-6">
                    <div class="flex items-start justify-between mb-4">
                        <div>
                            <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $franchise->title }}</h1>
                            <div class="flex items-center space-x-4 text-sm text-gray-500">
                                @if($franchise->category)
                                    <span>{{ $franchise->category->name }}</span>
                                @endif
                                @if($franchise->niche)
                                    <span>• {{ $franchise->niche->name }}</span>
                                @endif
                            </div>
                        </div>
                        <div class="flex space-x-2">
                            @if($franchise->is_verified_scaleup)
                                <span class="bg-purple-600 text-white px-3 py-1 rounded-full text-sm">⭐ Проверенный ScaleUp</span>
                            @endif
                            @if($franchise->is_developed_scaleup)
                                <span class="bg-red-600 text-white px-3 py-1 rounded-full text-sm">🔴 Разработанный ScaleUp</span>
                            @endif
                        </div>
                    </div>
                    
                    <div class="prose max-w-none mb-6">
                        {!! nl2br(e($franchise->description)) !!}
                    </div>
                    
                    @if($franchise->images && count($franchise->images) > 0)
                        <div class="grid grid-cols-2 gap-4 mb-6">
                            @foreach($franchise->images as $image)
                                <img src="{{ Storage::url($image) }}" alt="{{ $franchise->title }}" class="w-full h-48 object-cover rounded-lg">
                            @endforeach
                        </div>
                    @endif
                    
                    <!-- Документы -->
                    @if($franchise->documents->count() > 0)
                        <div class="mb-6">
                            <h3 class="text-lg font-semibold mb-3">Документы</h3>
                            <div class="space-y-2">
                                @foreach($franchise->documents as $document)
                                    <a href="{{ Storage::url($document->file_path) }}" target="_blank" class="flex items-center space-x-2 text-purple-600 hover:text-purple-700">
                                        <span>📄</span>
                                        <span>{{ $document->name }}</span>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif
                    
                    <!-- Вопросы и ответы -->
                    @if($franchise->questions->count() > 0)
                        <div class="mb-6">
                            <h3 class="text-lg font-semibold mb-3">Вопросы и ответы</h3>
                            <div class="space-y-4">
                                @foreach($franchise->questions as $question)
                                    <div class="border-l-4 border-purple-600 pl-4">
                                        <p class="font-semibold mb-1">{{ $question->question }}</p>
                                        @if($question->answer)
                                            <p class="text-gray-600">{{ $question->answer }}</p>
                                        @else
                                            <p class="text-gray-400 italic">Ожидает ответа</p>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                    
                    <!-- Форма вопроса -->
                    @auth
                        <div class="mb-6">
                            <h3 class="text-lg font-semibold mb-3">Задать вопрос</h3>
                            <form action="{{ route('investor.questions.store', $franchise->id) }}" method="POST">
                                @csrf
                                <textarea name="question" rows="3" class="w-full border-gray-300 rounded-md shadow-sm mb-2" placeholder="Ваш вопрос" required></textarea>
                                <button type="submit" class="bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700">Отправить</button>
                            </form>
                        </div>
                    @endauth
                </div>
            </div>
        </div>
        
        <!-- Боковая панель -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow-md p-6 sticky top-4">
                <div class="mb-6">
                    <h3 class="text-lg font-semibold mb-4">Инвестиции</h3>
                    <p class="text-3xl font-bold text-gray-900 mb-2">
                        {{ number_format($franchise->investment_min, 0, ',', ' ') }} - {{ number_format($franchise->investment_max, 0, ',', ' ') }} ₸
                    </p>
                    @if($franchise->payback_period)
                        <p class="text-gray-600">Окупаемость: {{ $franchise->payback_period }} месяцев</p>
                    @endif
                    @if($franchise->profit_percentage)
                        <p class="text-gray-600">Прибыль: {{ $franchise->profit_percentage }}%</p>
                    @endif
                </div>
                
                <div class="mb-6">
                    <div class="flex items-center justify-between mb-4">
                        <span class="text-gray-600">Просмотры</span>
                        <span class="font-semibold">{{ $franchise->views_count }}</span>
                    </div>
                    <div class="flex items-center justify-between mb-4">
                        <span class="text-gray-600">Лайки</span>
                        <span class="font-semibold">{{ $franchise->likes_count }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-gray-600">Заявки</span>
                        <span class="font-semibold">{{ $franchise->applications_count }}</span>
                    </div>
                </div>
                
                <div class="space-y-3">
                    @auth
                        <button id="likeBtn" data-franchise-id="{{ $franchise->id }}" class="w-full bg-gray-100 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-200 flex items-center justify-center space-x-2">
                            <span id="likeIcon">{{ $isLiked ? '❤️' : '🤍' }}</span>
                            <span>Лайк</span>
                        </button>
                    @else
                        <a href="{{ route('login') }}" class="block w-full bg-gray-100 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-200 text-center">Войдите, чтобы лайкнуть</a>
                    @endauth
                    
                    <button onclick="window.open('tel:+77001234567')" class="w-full bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">
                        📞 Позвонить
                    </button>
                    
                    <form action="{{ route('investor.applications.store', $franchise->id) }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <input type="text" name="name" value="{{ auth()->user()->name ?? '' }}" placeholder="Ваше имя" class="w-full border-gray-300 rounded-md shadow-sm mb-2" required>
                            <input type="tel" name="phone" value="{{ auth()->user()->phone ?? '' }}" placeholder="Телефон" class="w-full border-gray-300 rounded-md shadow-sm mb-2" required>
                            <input type="email" name="email" value="{{ auth()->user()->email ?? '' }}" placeholder="Email" class="w-full border-gray-300 rounded-md shadow-sm mb-2" required>
                            <textarea name="message" rows="3" placeholder="Сообщение" class="w-full border-gray-300 rounded-md shadow-sm"></textarea>
                        </div>
                        <button type="submit" class="w-full bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700">
                            Оставить заявку
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.getElementById('likeBtn')?.addEventListener('click', function() {
    const franchiseId = this.dataset.franchiseId;
    fetch(`/franchises/${franchiseId}/like`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        }
    })
    .then(response => response.json())
    .then(data => {
        document.getElementById('likeIcon').textContent = data.liked ? '❤️' : '🤍';
    });
});
</script>
@endpush
@endsection

