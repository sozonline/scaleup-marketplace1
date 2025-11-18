@extends('layouts.app')

@section('title', 'Контакты - ScaleUp Marketplace')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <h1 class="text-4xl font-bold text-gray-900 mb-12 text-center">Контакты</h1>
    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Свяжитесь с нами</h2>
            
            <div class="space-y-4">
                <div class="flex items-center space-x-4">
                    <span class="text-2xl">📞</span>
                    <div>
                        <p class="font-semibold text-gray-900">Телефон</p>
                        <a href="tel:+77001234567" class="text-purple-600 hover:text-purple-700">+7 (700) 123-45-67</a>
                    </div>
                </div>
                
                <div class="flex items-center space-x-4">
                    <span class="text-2xl">✉️</span>
                    <div>
                        <p class="font-semibold text-gray-900">Email</p>
                        <a href="mailto:info@scaleup.kz" class="text-purple-600 hover:text-purple-700">info@scaleup.kz</a>
                    </div>
                </div>
                
                <div class="flex items-center space-x-4">
                    <span class="text-2xl">💬</span>
                    <div>
                        <p class="font-semibold text-gray-900">WhatsApp</p>
                        <a href="https://wa.me/77001234567" target="_blank" class="text-purple-600 hover:text-purple-700">Написать в WhatsApp</a>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Оставить заявку</h2>
            
            <form action="#" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Имя</label>
                    <input type="text" id="name" name="name" required class="w-full border-gray-300 rounded-md shadow-sm">
                </div>
                
                <div>
                    <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">Телефон</label>
                    <input type="tel" id="phone" name="phone" required class="w-full border-gray-300 rounded-md shadow-sm">
                </div>
                
                <div>
                    <label for="message" class="block text-sm font-medium text-gray-700 mb-1">Сообщение</label>
                    <textarea id="message" name="message" rows="4" class="w-full border-gray-300 rounded-md shadow-sm"></textarea>
                </div>
                
                <button type="submit" class="w-full bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700">
                    Отправить заявку
                </button>
            </form>
        </div>
    </div>
    
    <div class="mt-8 bg-white rounded-lg shadow-md p-6">
        <h2 class="text-2xl font-bold text-gray-900 mb-4">Социальные сети</h2>
        <div class="flex space-x-4">
            <a href="#" class="text-2xl hover:text-purple-600">📘 Facebook</a>
            <a href="#" class="text-2xl hover:text-purple-600">📷 Instagram</a>
            <a href="#" class="text-2xl hover:text-purple-600">💼 LinkedIn</a>
            <a href="#" class="text-2xl hover:text-purple-600">🐦 Twitter</a>
        </div>
    </div>
</div>
@endsection

