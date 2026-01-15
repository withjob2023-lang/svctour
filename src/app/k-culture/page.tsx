import { getToursByCategory } from '@/data/dummy';
import TourCard from '@/components/tour/TourCard';

export default function KCulturePage() {
  const tours = getToursByCategory('k-culture');

  return (
    <div className="py-12">
      <div className="container mx-auto px-4">
        <div className="mb-12">
          <h1 className="text-4xl font-bold mb-4">K컬처투어</h1>
          <p className="text-gray-600 text-lg">
            한국의 전통 문화와 현대적인 요소가 조화를 이루는 특별한 경험을 제공합니다.
            한옥 체험, 전통 음식, K-POP, K-뷰티 등 다양한 한국 문화를 만나보세요.
          </p>
        </div>

        {tours.length === 0 ? (
          <div className="text-center py-12">
            <p className="text-gray-500">등록된 K컬처투어가 없습니다.</p>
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
