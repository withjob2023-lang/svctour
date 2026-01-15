import { getToursByCategory } from '@/data/dummy';
import TourCard from '@/components/tour/TourCard';

export default function VIPPage() {
  const tours = getToursByCategory('vip');

  return (
    <div className="py-12">
      <div className="container mx-auto px-4">
        <div className="mb-12">
          <h1 className="text-4xl font-bold mb-4">VIP투어</h1>
          <p className="text-gray-600 text-lg">
            프라이빗 가이드와 함께하는 최고급 투어입니다. 소수 정예 그룹으로 구성되어
            개인 맞춤형 서비스를 제공하며, 프리미엄 숙소와 특별한 경험을 선사합니다.
          </p>
        </div>

        {tours.length === 0 ? (
          <div className="text-center py-12">
            <p className="text-gray-500">등록된 VIP투어가 없습니다.</p>
          </div>
        ) : (
          <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            {tours.map((tour) => (
              <TourCard key={tour.id} tour={tour} />
            ))}
          </div>
        )}
      </div>
    </div>
  );
}
