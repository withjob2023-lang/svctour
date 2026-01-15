import { notFound } from 'next/navigation';
import { getTourById, getReviewsByTourId } from '@/data/dummy';
import Link from 'next/link';

interface TourDetailPageProps {
  params: {
    id: string;
  };
}

export default function TourDetailPage({ params }: TourDetailPageProps) {
  const tourId = parseInt(params.id);
  const tour = getTourById(tourId);
  const reviews = getReviewsByTourId(tourId);

  if (!tour) {
    notFound();
  }

  const categoryLabel =
    tour.category === 'k-culture' ? 'K-컬처투어' : tour.category === 'vip' ? 'VIP투어' : '일반투어';

  return (
    <div className="py-12">
      <div className="container mx-auto px-4 max-w-4xl">
        {/* Breadcrumb */}
        <nav className="text-sm text-gray-600 mb-6">
          <Link href="/" className="hover:text-primary-600">
            홈
          </Link>
          <span className="mx-2">/</span>
          <Link href="/tours" className="hover:text-primary-600">
            투어
          </Link>
          <span className="mx-2">/</span>
          <span className="text-gray-900">{tour.title}</span>
        </nav>

        <div className="bg-white rounded-lg shadow-lg overflow-hidden mb-8">
          {/* Image */}
          <div className="relative h-96 w-full bg-gradient-to-br from-primary-300 to-primary-500">
            <div className="absolute inset-0 flex items-center justify-center">
              <span className="text-white text-3xl font-bold">{tour.title}</span>
            </div>
          </div>

          {/* Content */}
          <div className="p-8">
            <div className="flex items-center justify-between mb-4">
              <span className="px-3 py-1 text-sm font-semibold rounded bg-primary-100 text-primary-700">
                {categoryLabel}
              </span>
              <span className="text-gray-500">{tour.location}</span>
            </div>

            <h1 className="text-4xl font-bold mb-4">{tour.title}</h1>
            <p className="text-gray-700 text-lg mb-6">{tour.description}</p>

            <div className="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8 p-6 bg-gray-50 rounded-lg">
              <div>
                <div className="text-sm text-gray-600 mb-1">기간</div>
                <div className="font-semibold">{tour.duration}</div>
              </div>
              <div>
                <div className="text-sm text-gray-600 mb-1">가격</div>
                <div className="font-semibold text-primary-600">
                  {tour.price.toLocaleString()}원
                </div>
              </div>
              {tour.maxParticipants && (
                <div>
                  <div className="text-sm text-gray-600 mb-1">인원</div>
                  <div className="font-semibold">최대 {tour.maxParticipants}명</div>
                </div>
              )}
              {tour.availableDates && tour.availableDates.length > 0 && (
                <div>
                  <div className="text-sm text-gray-600 mb-1">출발일</div>
                  <div className="font-semibold">{tour.availableDates.length}일정</div>
                </div>
              )}
            </div>

            {tour.availableDates && tour.availableDates.length > 0 && (
              <div className="mb-8">
                <h3 className="text-lg font-semibold mb-3">출발 가능 일정</h3>
                <div className="flex flex-wrap gap-2">
                  {tour.availableDates.map((date, index) => (
                    <span
                      key={index}
                      className="px-4 py-2 bg-white border border-gray-300 rounded-lg text-sm"
                    >
                      {new Date(date).toLocaleDateString('ko-KR')}
                    </span>
                  ))}
                </div>
              </div>
            )}

            {/* 예약 버튼 - 향후 PHP API 연동 */}
            <div className="flex gap-4">
              <button
                className="flex-1 px-6 py-4 bg-primary-600 text-white font-semibold rounded-lg hover:bg-primary-700 transition-colors"
                onClick={() => {
                  // TODO: 예약 페이지로 이동 또는 모달 열기
                  // 향후 PHP API: POST /api/orders
                  alert('예약 기능은 준비 중입니다.');
                }}
              >
                예약하기
              </button>
              <Link
                href="/contact"
                className="px-6 py-4 border border-primary-600 text-primary-600 font-semibold rounded-lg hover:bg-primary-50 transition-colors"
              >
                상담 문의
              </Link>
            </div>
          </div>
        </div>

        {/* Reviews */}
        {reviews.length > 0 && (
          <div className="bg-white rounded-lg shadow-lg p-8">
            <h2 className="text-2xl font-bold mb-6">후기 ({reviews.length})</h2>
            <div className="space-y-6">
              {reviews.map((review) => (
                <div key={review.id} className="border-b border-gray-200 pb-6 last:border-0">
                  <div className="flex items-center mb-3">
                    <div className="flex items-center mr-4">
                      {[...Array(5)].map((_, i) => (
                        <svg
                          key={i}
                          className={`w-5 h-5 ${
                            i < review.rating ? 'text-yellow-400' : 'text-gray-300'
                          }`}
                          fill="currentColor"
                          viewBox="0 0 20 20"
                        >
                          <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                        </svg>
                      ))}
                    </div>
                    <span className="font-medium text-gray-900">{review.userName}</span>
                    <span className="ml-auto text-sm text-gray-500">
                      {new Date(review.createdAt).toLocaleDateString('ko-KR')}
                    </span>
                  </div>
                  <p className="text-gray-700">{review.comment}</p>
                </div>
              ))}
            </div>
          </div>
        )}
      </div>
    </div>
  );
}
