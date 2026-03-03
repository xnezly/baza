@extends('theme')
@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="room-show-card bg-white rounded-4 shadow-sm border-0 overflow-hidden">
                    <div class="text-center pt-4 pb-3 px-4">
                        <h1 class="fw-bold mb-0">{{ $room->name ?? 'Стандартный номер' }}</h1>
                    </div>

                    <div class="px-4 pb-3">
                        <div id="roomCarousel" class="carousel slide rounded-3 overflow-hidden" data-bs-ride="carousel">
                            <div class="carousel-indicators">
                                <button type="button" data-bs-target="#roomCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                                <button type="button" data-bs-target="#roomCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
                                <button type="button" data-bs-target="#roomCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
                            </div>
                            <div class="carousel-inner">
                                <div class="carousel-item active">
                                    <img src="{{ $room->image ?? '/img/room-placeholder.jpg' }}"
                                         class="d-block w-100"
                                         style="height: 400px; object-fit: cover;"
                                         alt="{{ $room->name ?? 'Номер' }}">
                                </div>
                                @if($room->images && count($room->images) > 0)
                                    @foreach($room->images as $index => $image)
                                        <div class="carousel-item">
                                            <img src="{{ $image }}"
                                                 class="d-block w-100"
                                                 style="height: 400px; object-fit: cover;"
                                                 alt="{{ $room->name }} {{ $index + 1 }}">
                                        </div>
                                    @endforeach
                                @endif
                            </div>
                            <button class="carousel-control-prev" type="button" data-bs-target="#roomCarousel" data-bs-slide="prev">
                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Previous</span>
                            </button>
                            <button class="carousel-control-next" type="button" data-bs-target="#roomCarousel" data-bs-slide="next">
                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Next</span>
                            </button>
                        </div>
                    </div>

                    <div class="px-4 pb-5">
                        <div class="text-center mb-4">
                            <h5 class="fw-semibold mb-3">Описание</h5>
                            <p class="text-muted mb-0">{{ $room->description ?? 'Уютный и комфортабельный номер со всеми удобствами. Идеально подходит для отдыха.' }}</p>
                        </div>

                        <div class="text-center mb-4">
                            <p class="mb-0 fs-5">
                                Цена: <span class="text-success fw-bold">{{ number_format($room->price ?? 2000, 0, '.', ' ') }} руб/ночь</span>
                            </p>
                        </div>

                        <div class="mb-4">
                            <h5 class="fw-semibold mb-3">Удобства:</h5>
                            <ul class="list-unstyled">
                                @php
                                    $amenities = $room->amenities_array ?: ['Wi-Fi', 'Телевизор', 'Кондиционер', 'Собственная ванная комната'];
                                    if (!is_array($amenities)) {
                                        $amenities = ['Wi-Fi', 'Телевизор', 'Кондиционер', 'Собственная ванная комната'];
                                    }
                                @endphp
                                @foreach($amenities as $amenity)
                                    <li class="mb-2 d-flex align-items-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#28a745" class="me-2" viewBox="0 0 16 16">
                                            <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/>
                                        </svg>
                                        <span>{{ $amenity }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                        <div class="text-center">
                            @auth
                                <a href="{{ route('booking.create', $room) }}"
                                   class="btn btn-success btn-lg px-5 py-3 rounded-pill fw-semibold">
                                    Забронировать
                                </a>
                            @else
                                <a href="{{ route('login') }}"
                                   class="btn btn-success btn-lg px-5 py-3 rounded-pill fw-semibold">
                                    Войти для бронирования
                                </a>
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
