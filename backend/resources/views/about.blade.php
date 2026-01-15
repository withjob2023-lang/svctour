@extends('layouts.app')

@section('title', '회사소개 - SVC Tour')

@section('content')
<div class="py-12">
    <div class="container mx-auto px-4 max-w-4xl">
        <h1 class="text-4xl font-bold mb-8">회사소개</h1>

        <div class="prose max-w-none">
            <section class="mb-12">
                <h2 class="text-2xl font-semibold mb-4">회사 개요</h2>
                <p class="text-gray-700 leading-relaxed mb-4">
                    SVC Tour는 고객에게 최고의 여행 경험을 제공하기 위해 설립된 전문 여행사입니다.
                    우리는 단순한 여행 상품 판매가 아닌, 고객 한 분 한 분의 특별한 순간을 만들어가는 것에
                    의미를 둡니다.
                </p>
                <p class="text-gray-700 leading-relaxed">
                    특히 한국의 전통 문화와 현대적 요소를 결합한 K-컬처 투어와 프리미엄 VIP 투어를 통해
                    고급 맞춤형 서비스를 제공하고 있습니다.
                </p>
            </section>

            <section class="mb-12">
                <h2 class="text-2xl font-semibold mb-4">비전</h2>
                <p class="text-gray-700 leading-relaxed">
                    고객 만족을 최우선으로 하며, 지속 가능한 여행 문화를 만들어가는 글로벌 여행 기업이
                    되는 것입니다.
                </p>
            </section>

            <section class="mb-12">
                <h2 class="text-2xl font-semibold mb-4">주요 서비스</h2>
                <ul class="list-disc list-inside text-gray-700 space-y-2">
                    <li>K-컬처 투어: 한국 전통 문화 체험 프로그램</li>
                    <li>VIP 투어: 프라이빗 가이드와 함께하는 프리미엄 투어</li>
                    <li>맞춤형 여행 상품 설계 및 컨설팅</li>
                    <li>24시간 고객 지원 서비스</li>
                </ul>
            </section>

            <section>
                <h2 class="text-2xl font-semibold mb-4">연락처</h2>
                <div class="bg-gray-50 p-6 rounded-lg">
                    <p class="text-gray-700 mb-2">
                        <strong>주소:</strong> 서울특별시 강남구 테헤란로 123
                    </p>
                    <p class="text-gray-700 mb-2">
                        <strong>전화:</strong> 02-1234-5678
                    </p>
                    <p class="text-gray-700 mb-2">
                        <strong>이메일:</strong> info@svctour.com
                    </p>
                    <p class="text-gray-700">
                        <strong>운영시간:</strong> 평일 09:00 - 18:00
                    </p>
                </div>
            </section>
        </div>
    </div>
</div>
@endsection
