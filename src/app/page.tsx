import Link from 'next/link';
import { dummyTours, dummyReviews } from '@/data/dummy';
import TourCard from '@/components/tour/TourCard';
import ReviewCard from '@/components/tour/ReviewCard';

export default function HomePage() {
  // 추천 투어 (최신 3개)
  const featuredTours = dummyTours.slice(0, 3);
  // 최근 후기 (최신 3개)
  const recentReviews = dummyReviews.slice(0, 3);

  return (
    <div>
      {/* Hero Section */}
      <section className="relative bg-gradient-to-r from-primary-600 to-primary-800 text-white py-20 md:py-32">
        <div className="container mx-auto px-4">
          <div className="max-w-3xl mx-auto text-center">
            <h1 className="text-4xl md:text-6xl font-bold mb-6">
              당신의 특별한 여행을 찾아보세요
            </h1>
            <p className="text-xl md:text-2xl mb-8 text-gray-100">
              프리미엄 여행 상품과 K-컬처 투어로 잊지 못할 경험을 선사합니다
            </p>
            <div className="flex flex-col sm:flex-row gap-4 justify-center">
              <Link
                href="/tours"
                className="px-8 py-4 bg-white text-primary-600 font-semibold rounded-lg hover:bg-gray-100 transition-colors"
              >
                투어 둘러보기
              </Link>
              <Link
                href="/contact"
                className="px-8 py-4 bg-primary-500 text-white font-semibold rounded-lg hover:bg-primary-400 transition-colors border border-white"
              >
                상담 문의하기
              </Link>
            </div>
          </div>
        </div>
      </section>

      {/* Tour Categories */}
      <section className="py-16 bg-gray-50">
        <div className="container mx-auto px-4">
          <h2 className="text-3xl font-bold text-center mb-12">투어 카테고리</h2>
          <div className="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-5xl mx-auto">
            <Link
              href="/k-culture"
              className="group relative overflow-hidden rounded-lg shadow-lg hover:shadow-xl transition-shadow"
            >
              <div className="aspect-video bg-gradient-to-br from-orange-400 to-red-500 flex items-center justify-center">
                <div className="text-center text-white">
                  <h3 className="text-2xl font-bold mb-2">K컬처투어</h3>
                  <p className="text-sm opacity-90">한국 전통 문화 체험</p>
                </div>
              </div>
            </Link>
            <Link
              href="/vip"
              className="group relative overflow-hidden rounded-lg shadow-lg hover:shadow-xl transition-shadow"
            >
              <div className="aspect-video bg-gradient-to-br from-purple-400 to-pink-500 flex items-center justify-center">
                <div className="text-center text-white">
                  <h3 className="text-2xl font-bold mb-2">VIP투어</h3>
                  <p className="text-sm opacity-90">프리미엄 프라이빗 투어</p>
                </div>
              </div>
            </Link>
            <Link
              href="/tours"
              className="group relative overflow-hidden rounded-lg shadow-lg hover:shadow-xl transition-shadow"
            >
              <div className="aspect-video bg-gradient-to-br from-blue-400 to-cyan-500 flex items-center justify-center">
                <div className="text-center text-white">
                  <h3 className="text-2xl font-bold mb-2">전체 투어</h3>
                  <p className="text-sm opacity-90">다양한 여행 상품</p>
                </div>
              </div>
            </Link>
          </div>
        </div>
      </section>

      {/* Featured Tours */}
      <section className="py-16">
        <div className="container mx-auto px-4">
          <div className="flex justify-between items-center mb-12">
            <h2 className="text-3xl font-bold">추천 투어</h2>
            <Link
              href="/tours"
              className="text-primary-600 hover:text-primary-700 font-medium"
            >
              전체 보기 →
            </Link>
          </div>
          <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            {featuredTours.map((tour) => (
              <TourCard key={tour.id} tour={tour} />
            ))}
          </div>
        </div>
      </section>

      {/* Reviews Section */}
      <section className="py-16 bg-gray-50">
        <div className="container mx-auto px-4">
          <h2 className="text-3xl font-bold text-center mb-12">여행 후기</h2>
          <div className="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-5xl mx-auto">
            {recentReviews.map((review) => (
              <ReviewCard key={review.id} review={review} />
            ))}
          </div>
        </div>
      </section>

      {/* CTA Section */}
      <section className="py-16 bg-primary-600 text-white">
        <div className="container mx-auto px-4 text-center">
          <h2 className="text-3xl font-bold mb-4">여행 상담이 필요하신가요?</h2>
          <p className="text-xl mb-8 text-gray-100">
            전문 상담사가 최적의 여행 계획을 도와드립니다
          </p>
          <Link
            href="/contact"
            className="inline-block px-8 py-4 bg-white text-primary-600 font-semibold rounded-lg hover:bg-gray-100 transition-colors"
          >
            문의하기
          </Link>
        </div>
      </section>
    </div>
  );
}
