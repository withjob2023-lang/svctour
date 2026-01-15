<header class="bg-white shadow-md sticky top-0 z-50">
    <div class="container mx-auto px-4">
        <div class="flex items-center justify-between h-16 md:h-20">
            <!-- Logo -->
            <a href="/" class="flex items-center">
                <span class="text-2xl font-bold text-blue-600">SVC Tour</span>
            </a>

            <!-- Desktop Menu -->
            <nav class="hidden md:flex items-center space-x-6">
                <a href="{{ route('about') }}" class="px-3 py-2 text-sm font-medium text-gray-700 hover:text-blue-600 {{ request()->routeIs('about') ? 'text-blue-600 border-b-2 border-blue-600' : '' }}">
                    회사소개
                </a>
                <a href="/api/tours" class="px-3 py-2 text-sm font-medium text-gray-700 hover:text-blue-600">
                    투어
                </a>
                <a href="/api/tours?category=k-culture" class="px-3 py-2 text-sm font-medium text-gray-700 hover:text-blue-600">
                    K컬처투어
                </a>
                <a href="/api/tours?category=vip" class="px-3 py-2 text-sm font-medium text-gray-700 hover:text-blue-600">
                    VIP투어
                </a>
                <a href="{{ route('contact') }}" class="px-3 py-2 text-sm font-medium text-gray-700 hover:text-blue-600 {{ request()->routeIs('contact') ? 'text-blue-600 border-b-2 border-blue-600' : '' }}">
                    문의하기
                </a>
            </nav>

            <!-- Desktop Auth -->
            <div class="hidden md:flex items-center space-x-4">
                @auth
                    <span class="text-sm text-gray-700">{{ auth()->user()->name }}님</span>
                    <a href="{{ route('mypage') }}" class="px-4 py-2 text-sm font-medium text-gray-700 hover:text-blue-600">
                        마이페이지
                    </a>
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.index') }}" class="px-4 py-2 text-sm font-medium text-blue-600 hover:text-blue-700">
                            관리자
                        </a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="px-4 py-2 text-sm font-medium text-gray-700 hover:text-blue-600">
                            로그아웃
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="px-4 py-2 text-sm font-medium text-gray-700 hover:text-blue-600">
                        로그인
                    </a>
                    <a href="{{ route('contact') }}" class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 transition-colors">
                        문의하기
                    </a>
                @endauth
            </div>

            <!-- Mobile Menu Button -->
            <button id="mobile-menu-btn" class="md:hidden p-2" aria-label="메뉴 열기">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </div>

        <!-- Mobile Menu -->
        <div id="mobile-menu" class="md:hidden hidden pb-4 border-t border-gray-200">
            <nav class="flex flex-col space-y-2 mt-4">
                <a href="{{ route('about') }}" class="px-4 py-2 text-base font-medium text-gray-700 hover:bg-gray-50">
                    회사소개
                </a>
                <a href="/api/tours" class="px-4 py-2 text-base font-medium text-gray-700 hover:bg-gray-50">
                    투어
                </a>
                <a href="/api/tours?category=k-culture" class="px-4 py-2 text-base font-medium text-gray-700 hover:bg-gray-50">
                    K컬처투어
                </a>
                <a href="/api/tours?category=vip" class="px-4 py-2 text-base font-medium text-gray-700 hover:bg-gray-50">
                    VIP투어
                </a>
                <a href="{{ route('contact') }}" class="px-4 py-2 text-base font-medium text-gray-700 hover:bg-gray-50">
                    문의하기
                </a>
                <div class="pt-4 border-t border-gray-200">
                    @auth
                        <div class="px-4 py-2 text-sm text-gray-600">{{ auth()->user()->name }}님</div>
                        <a href="{{ route('mypage') }}" class="block px-4 py-2 text-base font-medium text-gray-700 hover:bg-gray-50">
                            마이페이지
                        </a>
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.index') }}" class="block px-4 py-2 text-base font-medium text-blue-600 hover:bg-gray-50">
                                관리자
                            </a>
                        @endif
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="block w-full text-left px-4 py-2 text-base font-medium text-gray-700 hover:bg-gray-50">
                                로그아웃
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="block px-4 py-2 text-base font-medium text-blue-600 hover:bg-gray-50">
                            로그인
                        </a>
                    @endauth
                </div>
            </nav>
        </div>
    </div>
</header>

<script>
    // 모바일 메뉴 토글
    document.getElementById('mobile-menu-btn').addEventListener('click', function() {
        const menu = document.getElementById('mobile-menu');
        menu.classList.toggle('hidden');
    });
</script>
