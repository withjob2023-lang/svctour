/**
 * 더미 데이터
 * 향후 PHP API로 교체 가능하도록 모듈화
 */

import { Tour, Review, TourCategory } from '@/types';

export const dummyTours: Tour[] = [
  {
    id: 1,
    title: '서울 한옥마을 K-컬처 체험',
    description: '전통 한옥에서의 숙박과 한복 체험, 한국 전통 문화를 깊이 경험할 수 있는 투어입니다.',
    category: 'k-culture',
    price: 150000,
    duration: '2일 1박',
    location: '서울 종로구',
    imageUrl: 'https://images.unsplash.com/photo-1571896349842-33c89424de2d?w=800',
    maxParticipants: 10,
    availableDates: ['2024-06-15', '2024-06-22', '2024-06-29'],
    createdAt: '2024-01-01T00:00:00Z',
  },
  {
    id: 2,
    title: '부산 해운대 프리미엄 투어',
    description: '해운대 스카이워크, 태종대, 자갈치시장을 방문하는 프리미엄 투어입니다.',
    category: 'vip',
    price: 250000,
    duration: '3일 2박',
    location: '부산 해운대구',
    imageUrl: 'https://images.unsplash.com/photo-1539650116574-75c0c6d73b6e?w=800',
    maxParticipants: 6,
    availableDates: ['2024-06-20', '2024-06-27'],
    createdAt: '2024-01-02T00:00:00Z',
  },
  {
    id: 3,
    title: '제주도 자연 힐링 투어',
    description: '제주도의 아름다운 자연과 맛집을 즐기는 힐링 투어입니다.',
    category: 'general',
    price: 350000,
    duration: '4일 3박',
    location: '제주도',
    imageUrl: 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=800',
    maxParticipants: 15,
    availableDates: ['2024-06-18', '2024-06-25'],
    createdAt: '2024-01-03T00:00:00Z',
  },
  {
    id: 4,
    title: '전주 한옥마을 K-컬처 투어',
    description: '전주 한옥마을에서 한국 전통 문화를 체험하는 투어입니다.',
    category: 'k-culture',
    price: 180000,
    duration: '2일 1박',
    location: '전주',
    imageUrl: 'https://images.unsplash.com/photo-1564501049412-61c2a3083791?w=800',
    maxParticipants: 12,
    availableDates: ['2024-06-16', '2024-06-23'],
    createdAt: '2024-01-04T00:00:00Z',
  },
  {
    id: 5,
    title: 'VIP 서울 시티 투어',
    description: '프라이빗 가이드와 함께하는 서울 명소 투어입니다.',
    category: 'vip',
    price: 500000,
    duration: '1일',
    location: '서울',
    imageUrl: 'https://images.unsplash.com/photo-1517154421773-0529f29ea451?w=800',
    maxParticipants: 4,
    availableDates: ['2024-06-19', '2024-06-26'],
    createdAt: '2024-01-05T00:00:00Z',
  },
  {
    id: 6,
    title: '경주 역사 문화 투어',
    description: '신라의 천년 고도를 탐방하는 역사 문화 투어입니다.',
    category: 'k-culture',
    price: 200000,
    duration: '3일 2박',
    location: '경주',
    imageUrl: 'https://images.unsplash.com/photo-1578662996442-48f60103fc96?w=800',
    maxParticipants: 20,
    availableDates: ['2024-06-17', '2024-06-24'],
    createdAt: '2024-01-06T00:00:00Z',
  },
];

export const dummyReviews: Review[] = [
  {
    id: 1,
    tourId: 1,
    userId: 1,
    userName: '김철수',
    rating: 5,
    comment: '정말 좋은 경험이었습니다! 한옥 숙박이 특히 인상적이었어요.',
    createdAt: '2024-05-15T10:00:00Z',
  },
  {
    id: 2,
    tourId: 1,
    userId: 2,
    userName: '이영희',
    rating: 4,
    comment: '가이드분이 친절하시고 설명이 자세했습니다.',
    createdAt: '2024-05-20T14:30:00Z',
  },
  {
    id: 3,
    tourId: 2,
    userId: 3,
    userName: '박민수',
    rating: 5,
    comment: '부산의 맛집을 모두 경험할 수 있어서 만족스러웠습니다!',
    createdAt: '2024-05-18T09:15:00Z',
  },
  {
    id: 4,
    tourId: 3,
    userId: 4,
    userName: '최지은',
    rating: 5,
    comment: '제주도의 자연이 정말 아름다웠어요. 힐링에 최고입니다!',
    createdAt: '2024-05-22T16:45:00Z',
  },
];

// 카테고리별 투어 가져오기
export function getToursByCategory(category: TourCategory): Tour[] {
  return dummyTours.filter(tour => tour.category === category);
}

// ID로 투어 가져오기
export function getTourById(id: number): Tour | undefined {
  return dummyTours.find(tour => tour.id === id);
}

// 투어 ID로 후기 가져오기
export function getReviewsByTourId(tourId: number): Review[] {
  return dummyReviews.filter(review => review.tourId === tourId);
}
