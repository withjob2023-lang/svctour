<footer class="bg-gray-800 text-gray-300 mt-20">
    <div class="container mx-auto px-4 py-12">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <!-- Company Info -->
            <div class="col-span-1 md:col-span-2">
                <h3 class="text-xl font-bold text-white mb-4">SVC Tour</h3>
                <p class="text-sm mb-4">
                    프리미엄 여행 상품 및 K-컬처 투어를 제공하는 전문 여행사입니다.
                </p>
                <p class="text-sm">
                    주소: 서울특별시 강남구 테헤란로 123<br>
                    전화: 02-1234-5678<br>
                    이메일: info@svctour.com
                </p>
            </div>

            <!-- Quick Links -->
            <div>
                <h4 class="text-white font-semibold mb-4">빠른 링크</h4>
                <ul class="space-y-2 text-sm">
                    <li>
                        <a href="{{ route('about') }}" class="hover:text-white transition-colors">
                            회사소개
                        </a>
                    </li>
                    <li>
                        <a href="/api/tours" class="hover:text-white transition-colors">
                            투어
                        </a>
                    </li>
                    <li>
                        <a href="/api/tours?category=k-culture" class="hover:text-white transition-colors">
                            K컬처투어
                        </a>
                    </li>
                    <li>
                        <a href="/api/tours?category=vip" class="hover:text-white transition-colors">
                            VIP투어
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Contact -->
            <div>
                <h4 class="text-white font-semibold mb-4">문의</h4>
                <ul class="space-y-2 text-sm">
                    <li>
                        <a href="{{ route('contact') }}" class="hover:text-white transition-colors">
                            문의하기
                        </a>
                    </li>
                    <li>
                        <a href="tel:02-1234-5678" class="hover:text-white transition-colors">
                            전화 상담
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <div class="border-t border-gray-700 mt-8 pt-8 text-center text-sm">
            <p>&copy; {{ date('Y') }} SVC Tour. All rights reserved.</p>
        </div>
    </div>
</footer>
