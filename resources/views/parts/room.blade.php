<div class="card room-card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="position-relative">
        <img src="{{ $room->photo_url ?? '/img/room-placeholder.jpg' }}"
             class="card-img-top"
             alt="{{ $room->name ?? 'Номер' }}"
             style="height: 200px; object-fit: cover;">

        {{-- Бейдж (опционально) --}}
        @if($room->amenities_array && count($room->amenities_array) > 0)
            <span class="position-absolute top-0 end-0 bg-success text-white px-2 py-1 m-2 rounded-pill small">
                {{ count($room->amenities_array) }} удобств
            </span>
        @endif
    </div>

    <div class="card-body d-flex flex-column p-3">
        <h5 class="card-title fw-bold mb-2">{{ $room->name ?? 'Название номера' }}</h5>

        <p class="room-caption text-muted small flex-grow-1 mb-3">
            {{ Str::limit($room->description ?? 'Уютный номер со всеми удобствами', 80) }}
        </p>

        {{-- Удобства (иконки) --}}
        @if($room->amenities_array && count($room->amenities_array) > 0)
            <div class="mb-3">
                @foreach(array_slice($room->amenities_array, 0, 3) as $amenity)
                    <span class="badge bg-light text-dark me-1 mb-1 small">
                        @php
                            $icons = [
                                'Wi-Fi' => 'bi-wifi',
                                'Телевизор' => 'bi-tv',
                                'Кондиционер' => 'bi-snow',
                                'Собственная ванная комната' => 'bi-droplet',
                                'Фен' => 'bi-wind',
                                'Холодильник' => 'bi-snow2',
                                'Чайник' => 'bi-cup-hot',
                                'Парковка' => 'bi-car-front',
                            ];
                        @endphp
                        <i class="bi {{ $icons[$amenity] ?? 'bi-check' }} me-1"></i>
                        {{ $amenity }}
                    </span>
                @endforeach
                @if(count($room->amenities_array) > 3)
                    <span class="badge bg-light text-dark me-1 mb-1 small">
                        +{{ count($room->amenities_array) - 3 }} ещё
                    </span>
                @endif
            </div>
        @endif

        <p class="room-price text-success fw-bold fs-5 mb-3">
            {{ $room->formatted_price ?? number_format($room->price ?? 0, 0, '.', ' ') }} ₽
            <span class="text-muted small fw-normal">/ночь</span>
        </p>

        <a href="{{ route('room.show', $room) }}"
           class="btn btn-outline-success w-100 fw-semibold rounded-pill">
            Подробнее
            <i class="bi bi-arrow-right ms-2"></i>
        </a>
    </div>
</div>

<style>
    .room-card {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .room-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 0.5rem 1rem rgba(0,0,0,0.15) !important;
    }

    .room-card .card-img-top {
        transition: transform 0.3s ease;
    }

    .room-card:hover .card-img-top {
        transform: scale(1.05);
    }
</style>
