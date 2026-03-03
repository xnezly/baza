@extends('theme')
@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="bg-white rounded-4 shadow-sm border p-4 p-md-5">

                    <div class="text-center mb-4">
                        <h1 class="fw-bold mb-2">Бронирование номера</h1>
                        <h3 class="text-success fw-semibold">{{ $room->name ?? 'Стандартный номер' }}</h3>
                        <p class="text-muted mb-0">
                            Цена: <span class="fw-bold">{{ number_format($room->price ?? 2000, 0, '.', ' ') }} руб/ночь</span>
                        </p>
                    </div>

                    @if($errors->any())
                        <div class="alert alert-danger border-0 shadow-sm mb-4 rounded-3">
                            <div class="d-flex">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-exclamation-triangle-fill flex-shrink-0 me-2" viewBox="0 0 16 16">
                                    <path d="M8.982 1.566a1.13 1.13 0 0 0-1.96 0L.165 13.233c-.457.778.091 1.767.98 1.767h13.713c.889 0 1.438-.99.98-1.767L8.982 1.566zM8 5c.535 0 .954.462.9.995l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 5.995A.905.905 0 0 1 8 5zm.002 6a1 1 0 1 1 0 2 1 1 0 0 1 0-2z"/>
                                </svg>
                                <div>
                                    <h6 class="alert-heading mb-1">Ошибка в форме:</h6>
                                    <ul class="mb-0 small ps-3">
                                        @foreach($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                    @endif
                    <form action="{{ route('booking.store', $room) }}" method="POST">
                        @csrf

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <div class="form-floating">
                                    <input type="text"
                                           class="form-control @error('name') is-invalid @enderror"
                                           id="name"
                                           name="name"
                                           placeholder="Ваше имя"
                                           value="{{ old('name', auth()->user()->name ?? '') }}">
                                    <label for="name">Ваше имя *</label>
                                    @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <div class="form-floating">
                                    <input type="number"
                                           class="form-control @error('age') is-invalid @enderror"
                                           id="age"
                                           name="age"
                                           placeholder="Возраст"
                                           value="{{ old('age') }}">
                                    <label for="age">Возраст *</label>
                                    @error('age')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="form-floating">
                                <input type="tel"
                                       class="form-control @error('number') is-invalid @enderror"
                                       id="phone"
                                       name="number"
                                       placeholder="+7 (___) ___-__-__"
                                       maxlength="18"
                                       value="{{ old('number') }}">
                                <label for="phone">Номер телефона *</label>
                                @error('number')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">Пример: +7 (999) 123-45-67</div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <div class="form-floating">
                                    <input type="number"
                                           class="form-control @error('count') is-invalid @enderror"
                                           id="count"
                                           name="count"
                                           placeholder="Количество гостей"
                                           min="1"
                                           max="20"
                                           value="{{ old('count', 1) }}">
                                    <label for="count">Количество гостей *</label>
                                    @error('count')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <div class="form-floating">
                                    <input type="number"
                                           class="form-control"
                                           id="nights"
                                           disabled
                                           value="0">
                                    <label for="nights">Ночей</label>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <div class="form-floating">
                                    <input type="date"
                                           class="form-control @error('check_in') is-invalid @enderror"
                                           id="check_in"
                                           name="check_in"
                                           value="{{ old('check_in') }}"
                                           min="{{ date('Y-m-d') }}">
                                    <label for="check_in">Дата заезда *</label>
                                    @error('check_in')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <div class="form-floating">
                                    <input type="date"
                                           class="form-control @error('check_out') is-invalid @enderror"
                                           id="check_out"
                                           name="check_out"
                                           value="{{ old('check_out') }}">
                                    <label for="check_out">Дата выезда *</label>
                                    @error('check_out')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <div class="form-floating">
                            <textarea class="form-control @error('comment') is-invalid @enderror"
                                      id="comment"
                                      name="comment"
                                      placeholder="Комментарий"
                                      style="height: 100px">{{ old('comment') }}</textarea>
                                <label for="comment">Комментарий к бронированию</label>
                                @error('comment')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-success btn-lg rounded-pill py-3 fw-semibold">
                                Отправить заявку на бронирование
                            </button>
                        </div>

                        <div class="text-center mt-3">
                            <a href="{{ route('room.show', $room) }}" class="text-muted">
                                ← Вернуться к описанию номера
                            </a>
                        </div>

                    </form>
                    <div class="mb-4">
                        <h5 class="fw-semibold mb-3">
                            <i class="bi bi-briefcase me-2"></i>Дополнительные услуги
                        </h5>

                        @if($services->count() > 0)
                            <div class="row g-3">
                                {{-- resources/views/booking/create.blade.php --}}
                                @foreach($services as $service)
                                    <div class="col-md-6">
                                        {{-- ✅ Убрали cursor: pointer и обработчик клика с карточки --}}
                                        <div class="card border h-100 service-select-card">
                                            <div class="card-body p-3">
                                                <div class="form-check">
                                                    {{-- ✅ name="services[]" и value="{{ $service->id }}" — ОБЯЗАТЕЛЬНО --}}
                                                    <input class="form-check-input service-checkbox"
                                                           type="checkbox"
                                                           name="services[]"
                                                           value="{{ $service->id }}"
                                                           id="service_{{ $service->id }}"
                                                           onchange="toggleServiceQuantity({{ $service->id }}); calculateServicesTotal()">

                                                    <label class="form-check-label w-100" for="service_{{ $service->id }}" style="cursor: pointer;">
                                                        <div class="d-flex justify-content-between align-items-start">
                                                            <div>
                                                                <strong>{{ $service->name }}</strong>
                                                                @if($service->description)
                                                                    <br><small class="text-muted">{{ Str::limit($service->description, 40) }}</small>
                                                                @endif
                                                            </div>
                                                            <div class="text-success fw-bold">
                                                                {{ number_format($service->price, 0, '.', ' ') }} ₽
                                                            </div>
                                                        </div>

                                                        {{-- Поле количества --}}
                                                        <div id="quantity_{{ $service->id }}" class="mt-2" style="display: none;">
                                                            <label class="small text-muted">Количество:</label>
                                                            {{-- ✅ name="service_quantity[ID]" — ОБЯЗАТЕЛЬНО --}}
                                                            <input type="number"
                                                                   name="service_quantity[{{ $service->id }}]"
                                                                   class="form-control form-control-sm"
                                                                   value="1"
                                                                   min="1"
                                                                   max="10"
                                                                   style="width: 80px;"
                                                                   onchange="calculateServicesTotal()">
                                                        </div>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            {{-- Итого за услуги --}}
                            <div class="alert alert-success mt-3" id="servicesTotalBlock" style="display: none;">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="fw-semibold">Итого за услуги:</span>
                                    <span class="fw-bold fs-5" id="servicesTotal">0 ₽</span>
                                </div>
                            </div>
                        @else
                            <p class="text-muted mb-0">Дополнительные услуги временно недоступны</p>
                        @endif
                    </div>

                </div>
            </div>
        </div>
    </div>

    <script src="/js/phone-mask.js"></script>
    <script>
        // Показ/скрытие поля количества
        function toggleServiceQuantity(serviceId) {
            const checkbox = document.getElementById('service_' + serviceId);
            const quantityBlock = document.getElementById('quantity_' + serviceId);
            quantityBlock.style.display = checkbox.checked ? 'block' : 'none';
        }

        // Подсчёт общей стоимости
        function calculateServicesTotal() {
            let total = 0;

            document.querySelectorAll('.service-checkbox:checked').forEach(checkbox => {
                const serviceId = checkbox.value;
                const priceText = checkbox.closest('.card-body').querySelector('.text-success').textContent;
                const price = parseInt(priceText.replace(/\D/g, ''));
                const qtyInput = document.querySelector(`input[name="service_quantity[${serviceId}]"]`);
                const quantity = parseInt(qtyInput?.value || 1);
                total += price * quantity;
            });

            const totalBlock = document.getElementById('servicesTotalBlock');
            const totalText = document.getElementById('servicesTotal');

            if (total > 0) {
                totalText.textContent = new Intl.NumberFormat('ru-RU').format(total) + ' ₽';
                totalBlock.style.display = 'block';
            } else {
                totalBlock.style.display = 'none';
            }
        }

        // ✅ Простая подсветка выбранной карточки через CSS
        document.querySelectorAll('.service-checkbox').forEach(cb => {
            cb.addEventListener('change', function() {
                const card = this.closest('.service-select-card');
                if (this.checked) {
                    card.classList.add('border-success', 'bg-success-subtle');
                } else {
                    card.classList.remove('border-success', 'bg-success-subtle');
                }
            });
        });
    </script>
@endsection
