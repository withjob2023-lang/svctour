import Link from 'next/link';
import { Tour } from '@/types';

interface TourCardProps {
  tour: Tour;
}

export default function TourCard({ tour }: TourCardProps) {
  return (
    <Link href={`/tours/${tour.id}`} className="block group">
      <div className="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition-shadow">
        <div className="relative h-48 w-full bg-gray-200">
          {/* 실제 이미지가 없을 경우를 대비한 placeholder */}
          <div className="absolute inset-0 bg-gradient-to-br from-primary-300 to-primary-500 flex items-center justify-center">
            <span className="text-white text-lg font-semibold">{tour.title}</span>
          </div>
        </div>
        <div className="p-6">
          <div className="flex items-center justify-between mb-2">
            <span className="px-2 py-1 text-xs font-semibold rounded bg-primary-100 text-primary-700">
              {tour.category === 'k-culture' ? 'K-컬처' : tour.category === 'vip' ? 'VIP' : '일반'}
            </span>
            <span className="text-sm text-gray-500">{tour.duration}</span>
          </div>
          <h3 className="text-xl font-bold mb-2 group-hover:text-primary-600 transition-colors">
            {tour.title}
          </h3>
          <p className="text-gray-600 text-sm mb-4 line-clamp-2">{tour.description}</p>
          <div className="flex items-center justify-between">
            <span className="text-2xl font-bold text-primary-600">
              {tour.price.toLocaleString()}원
            </span>
            <span className="text-sm text-gray-500">{tour.location}</span>
          </div>
        </div>
      </div>
    </Link>
  );
}
