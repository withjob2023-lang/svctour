@extends('layouts.app')

@section('title', '문의하기 - SVC Tour')

@section('content')
<div class="py-12">
    <div class="container mx-auto px-4 max-w-3xl">
        <h1 class="text-4xl font-bold mb-4">문의하기</h1>
        <p class="text-gray-600 mb-12">
            여행 상담이나 문의사항이 있으시면 아래 폼을 작성해주세요. 빠른 시일 내에 답변드리겠습니다.
        </p>

        @if(session('success'))
            <div class="mb-6 p-4 bg-green-50 text-green-700 rounded-lg">
                {{ session('success') }}
            </div>
        @endif

        <div class="grid md:grid-cols-2 gap-12">
            <!-- Contact Info -->
            <div>
                <h2 class="text-2xl font-semibold mb-6">연락처 정보</h2>
                <div class="space-y-4">
                    <div>
                        <h3 class="font-semibold text-gray-700 mb-1">전화</h3>
                        <a href="tel:02-1234-5678" class="text-blue-600 hover:underline">
                            02-1234-5678
                        </a>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-700 mb-1">이메일</h3>
                        <a href="mailto:info@svctour.com" class="text-blue-600 hover:underline">
                            info@svctour.com
                        </a>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-700 mb-1">주소</h3>
                        <p class="text-gray-600">서울특별시 강남구 테헤란로 123</p>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-700 mb-1">운영시간</h3>
                        <p class="text-gray-600">평일 09:00 - 18:00</p>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div>
                <form method="POST" action="{{ route('contact.store') }}" class="space-y-6">
                    @csrf

                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-1">
                            이름 <span class="text-red-500">*</span>
                        </label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            required
                            value="{{ old('name') }}"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        >
                        @error('name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">
                            이메일 <span class="text-red-500">*</span>
                        </label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            required
                            value="{{ old('email') }}"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        >
                        @error('email')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">
                            전화번호
                        </label>
                        <input
                            type="tel"
                            id="phone"
                            name="phone"
                            value="{{ old('phone') }}"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        >
                    </div>

                    <div>
                        <label for="subject" class="block text-sm font-medium text-gray-700 mb-1">
                            제목 <span class="text-red-500">*</span>
                        </label>
                        <input
                            type="text"
                            id="subject"
                            name="subject"
                            required
                            value="{{ old('subject') }}"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        >
                        @error('subject')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="message" class="block text-sm font-medium text-gray-700 mb-1">
                            문의 내용 <span class="text-red-500">*</span>
                        </label>
                        <textarea
                            id="message"
                            name="message"
                            required
                            rows="6"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        >{{ old('message') }}</textarea>
                        @error('message')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <button
                        type="submit"
                        class="w-full px-6 py-3 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition-colors"
                    >
                        문의하기
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
