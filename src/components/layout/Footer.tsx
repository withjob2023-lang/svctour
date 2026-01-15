import Link from 'next/link';

export default function Footer() {
  return (
    <footer className="bg-gray-800 text-gray-300 mt-20">
      <div className="container mx-auto px-4 py-12">
        <div className="grid grid-cols-1 md:grid-cols-4 gap-8">
          {/* Company Info */}
          <div className="col-span-1 md:col-span-2">
            <h3 className="text-xl font-bold text-white mb-4">SVC Tour</h3>
            <p className="text-sm mb-4">
              프리미엄 여행 상품 및 K-컬처 투어를 제공하는 전문 여행사입니다.
            </p>
            <p className="text-sm">
              주소: 서울특별시 강남구 테헤란로 123<br />
              전화: 02-1234-5678<br />
              이메일: info@svctour.com
            </p>
          </div>

          {/* Quick Links */}
          <div>
            <h4 className="text-white font-semibold mb-4">빠른 링크</h4>
            <ul className="space-y-2 text-sm">
              <li>
                <Link href="/about" className="hover:text-white transition-colors">
                  회사소개
                </Link>
              </li>
              <li>
                <Link href="/tours" className="hover:text-white transition-colors">
                  투어
                </Link>
              </li>
              <li>
                <Link href="/k-culture" className="hover:text-white transition-colors">
                  K컬처투어
                </Link>
              </li>
              <li>
                <Link href="/vip" className="hover:text-white transition-colors">
                  VIP투어
                </Link>
              </li>
            </ul>
          </div>

          {/* Contact */}
          <div>
            <h4 className="text-white font-semibold mb-4">문의</h4>
            <ul className="space-y-2 text-sm">
              <li>
                <Link href="/contact" className="hover:text-white transition-colors">
                  문의하기
                </Link>
              </li>
              <li>
                <a href="tel:02-1234-5678" className="hover:text-white transition-colors">
                  전화 상담
                </a>
              </li>
            </ul>
          </div>
        </div>

        <div className="border-t border-gray-700 mt-8 pt-8 text-center text-sm">
          <p>&copy; 2024 SVC Tour. All rights reserved.</p>
        </div>
      </div>
    </footer>
  );
}
