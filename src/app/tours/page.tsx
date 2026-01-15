import { dummyTours } from '@/data/dummy';
import TourCard from '@/components/tour/TourCard';

export default function ToursPage() {
  return (
    <div className="py-12">
      <div className="container mx-auto px-4">
        <h1 className="text-4xl font-bold mb-4">전체 투어</h1>
        <p className="text-gray-600 mb-12">
          다양한 여행 상품을 확인하고 나에게 맞는 투어를 선택하세요.
        </p>

        {dummyTours.length === 0 ? (
          <div className="text-center py-12">
            <p className="text-gray-500">등록된 투어가 없습니다.</p>
          </div>
        ) : (
          <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            {dummyTours.map((tour) => (
              <TourCard key={tour.id} tour={tour} />
            ))}
          </div>
        )}
      </div>
    </div>
  );
}
