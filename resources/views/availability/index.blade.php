@extends('theme')
@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">

                {{-- Заголовок --}}
                <div class="text-center mb-5">
                    <h1 class="fw-bold mb-2">Бронирование номера</h1>
                    <p class="text-muted">Выберите даты заезда и выезда, чтобы увидеть доступные номера</p>
                </div>

                {{-- Форма выбора дат --}}
                <div class="card border-0 shadow-sm rounded-4 p-4 mb-5">
                    <form id="availabilityForm">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Дата заезда</label>
                                <input type="date"
                                       class="form-control form-control-lg"
                                       id="check_in"
                                       name="check_in"
                                       min="{{ date('Y-m-d') }}"
                                       required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Дата выезда</label>
                                <input type="date"
                                       class="form-control form-control-lg"
                                       id="check_out"
                                       name="check_out"
                                       min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                                       required>
                            </div>
                            <div class="col-md-4 d-flex align-items-end">
                                <button type="submit" class="btn btn-success btn-lg w-100 rounded-pill">
                                    <i class="bi bi-calendar-check me-2"></i>Проверить доступность
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                {{-- Результаты --}}
                <div id="results" style="display: none;">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h3 class="h5 fw-bold mb-0">
                            Доступные номера с <span id="resultCheckIn"></span> по <span id="resultCheckOut"></span>
                        </h3>
                        <span class="badge bg-success fs-6">
                        <span id="resultNights">0</span> ночей
                    </span>
                    </div>

                    <div class="row g-4" id="roomsContainer">
                        {{-- Сюда будут добавляться карточки номеров --}}
                    </div>
                </div>

                {{-- Сообщение если нет доступных номеров --}}
                <div id="noRooms" class="text-center py-5" style="display: none;">
                    <div class="text-muted mb-3">
                        <i class="bi bi-calendar-x" style="font-size: 4rem;"></i>
                    </div>
                    <h3 class="fw-bold mb-2">К сожалению, на выбранные даты нет свободных номеров</h3>
                    <p class="text-muted mb-4">Попробуйте выбрать другие даты или свяжитесь с нами</p>
                    <a href="/contacts" class="btn btn-outline-success rounded-pill px-4">
                        Контакты
                    </a>
                </div>

            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('availabilityForm');
            const resultsDiv = document.getElementById('results');
            const noRoomsDiv = document.getElementById('noRooms');
            const roomsContainer = document.getElementById('roomsContainer');
            const checkInInput = document.getElementById('check_in');
            const checkOutInput = document.getElementById('check_out');

            // Обновление минимальной даты выезда при изменении заезда
            checkInInput.addEventListener('change', function() {
                const checkIn = new Date(this.value);
                checkIn.setDate(checkIn.getDate() + 1);
                checkOutInput.min = checkIn.toISOString().split('T')[0];

                if (checkOutInput.value && checkOutInput.value <= this.value) {
                    checkOutInput.value = checkIn.toISOString().split('T')[0];
                }
            });

            // Отправка формы
            form.addEventListener('submit', async function(e) {
                e.preventDefault();

                const formData = new FormData(this);
                const checkIn = formData.get('check_in');
                const checkOut = formData.get('check_out');

                // Показываем загрузку
                roomsContainer.innerHTML = `
            <div class="col-12 text-center py-5">
                <div class="spinner-border text-success" role="status">
                    <span class="visually-hidden">Загрузка...</span>
                </div>
                <p class="text-muted mt-3">Проверяем доступность номеров...</p>
            </div>
        `;
                resultsDiv.style.display = 'block';
                noRoomsDiv.style.display = 'none';

                try {
                    const response = await fetch('{{ route("booking.check") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            check_in: checkIn,
                            check_out: checkOut
                        })
                    });

                    const data = await response.json();

                    // Обновляем заголовок
                    document.getElementById('resultCheckIn').textContent = data.check_in;
                    document.getElementById('resultCheckOut').textContent = data.check_out;
                    document.getElementById('resultNights').textContent = data.nights;

                    // Показываем номера
                    if (data.available_rooms.length > 0) {
                        roomsContainer.innerHTML = '';
                        data.available_rooms.forEach(item => {
                            roomsContainer.innerHTML += createRoomCard(item, checkIn, checkOut);
                        });
                        resultsDiv.style.display = 'block';
                        noRoomsDiv.style.display = 'none';
                    } else {
                        resultsDiv.style.display = 'none';
                        noRoomsDiv.style.display = 'block';
                    }

                } catch (error) {
                    console.error('Error:', error);
                    roomsContainer.innerHTML = `
                <div class="col-12">
                    <div class="alert alert-danger rounded-4">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        Произошла ошибка при проверке доступности. Попробуйте позже.
                    </div>
                </div>
            `;
                }
            });

            // Создание карточки номера
            function createRoomCard(item, checkIn, checkOut) {
                const room = item.room;
                const amenities = room.amenities_array || [];

                return `
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
                    ${room.photo ? `
                        <img src="/storage/${room.photo}"
                             class="card-img-top"
                             alt="${room.name}"
                             style="height: 200px; object-fit: cover;">
                    ` : `
                        <div class="bg-light d-flex align-items-center justify-content-center"
                             style="height: 200px;">
                            <i class="bi bi-image text-muted" style="font-size: 3rem;"></i>
                        </div>
                    `}

                    <div class="card-body p-3">
                        <h5 class="card-title fw-bold mb-2">${room.name}</h5>

                        ${room.description ? `
                            <p class="text-muted small mb-3">${room.description.substring(0, 80)}...</p>
                        ` : ''}

                        ${amenities.length > 0 ? `
                            <div class="mb-3">
                                ${amenities.slice(0, 3).map(amenity => `
                                    <span class="badge bg-light text-dark me-1 mb-1 small">
                                        <i class="bi bi-check-circle me-1"></i>${amenity}
                                    </span>
                                `).join('')}
                                ${amenities.length > 3 ? `
                                    <span class="badge bg-light text-dark mb-1 small">
                                        +${amenities.length - 3}
                                    </span>
                                ` : ''}
                            </div>
                        ` : ''}

                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <div class="text-success fw-bold fs-4">${item.total.toLocaleString('ru-RU')} ₽</div>
                                <small class="text-muted">${item.price.toLocaleString('ru-RU')} ₽/ночь</small>
                            </div>
                            <div class="text-end">
                                <div class="text-muted small">${item.nights} ночей</div>
                            </div>
                        </div>

                        <a href="/room/${room.id}/book?check_in=${checkIn}&check_out=${checkOut}"
                           class="btn btn-success w-100 rounded-pill">
                            <i class="bi bi-calendar-plus me-2"></i>Забронировать
                        </a>
                    </div>
                </div>
            </div>
        `;
            }
        });
    </script>

    <style>
        .card-img-top {
            transition: transform 0.3s ease;
        }

        .card:hover .card-img-top {
            transform: scale(1.05);
        }
    </style>
@endsection
