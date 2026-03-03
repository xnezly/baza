@extends('admin-theme')
@section('content')
    <div class="container-fluid py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 mb-0">Заявка #{{ $application->id }}</h1>
            <div>
                <a href="{{ route('admin.applications.index') }}" class="btn btn-outline-secondary rounded-pill me-2">
                    ← Назад
                </a>
                <a href="{{ route('room.show', $application->room) }}" target="_blank" class="btn btn-outline-primary rounded-pill">
                    <i class="bi bi-box-arrow-up-right me-1"></i>Открыть номер
                </a>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="row g-4">
            {{-- Левая колонка: Информация --}}
            <div class="col-lg-8">

                {{-- Информация о бронировании --}}
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0 fw-bold">📋 Информация о бронировании</h5>
                    </div>
                    <div class="card-body">
                        <dl class="row mb-0">
                            <dt class="col-sm-4 text-muted">Номер</dt>
                            <dd class="col-sm-8">
                                @if($application->room)
                                    <span class="fw-semibold">{{ $application->room->name }}</span>
                                    <div class="text-muted small">{{ Str::limit($application->room->description, 100) }}</div>
                                @else
                                    <span class="text-muted">Номер удалён</span>
                                @endif
                            </dd>

                            <dt class="col-sm-4 text-muted">Статус</dt>
                            <dd class="col-sm-8">
                            <span class="badge bg-{{ $application->status_color }} rounded-pill fs-6">
                                {{ $application->status_label }}
                            </span>
                            </dd>

                            <dt class="col-sm-4 text-muted">Дата заезда</dt>
                            <dd class="col-sm-8">{{ $application->check_in?->format('d.m.Y H:i') ?? '—' }}</dd>

                            <dt class="col-sm-4 text-muted">Дата выезда</dt>
                            <dd class="col-sm-8">{{ $application->check_out?->format('d.m.Y H:i') ?? '—' }}</dd>

                            <dt class="col-sm-4 text-muted">Ночей</dt>
                            <dd class="col-sm-8">
                                @if($application->check_in && $application->check_out)
                                    <span class="badge bg-light text-dark">
                                    {{ $application->check_in->diffInDays($application->check_out) }}
                                </span>
                                @else
                                    —
                                @endif
                            </dd>

                            <dt class="col-sm-4 text-muted">Гостей</dt>
                            <dd class="col-sm-8">{{ $application->count }} чел.</dd>

                            @if($application->comment)
                                <dt class="col-sm-4 text-muted">Комментарий</dt>
                                <dd class="col-sm-8">{{ $application->comment }}</dd>
                            @endif
                        </dl>
                    </div>
                </div>

                {{-- ✅ Выбранные услуги --}}
                @if($application->services && $application->services->count() > 0)
                    <div class="card border-0 shadow-sm rounded-4 mb-4">
                        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                            <h5 class="mb-0 fw-bold">Дополнительные услуги</h5>
                            <span class="badge bg-info rounded-pill">
                            {{ $application->services->sum(fn($s) => $s->pivot->quantity) }} шт.
                        </span>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-sm mb-0">
                                    <thead class="table-light">
                                    <tr>
                                        <th class="ps-4">Услуга</th>
                                        <th>Цена</th>
                                        <th>Кол-во</th>
                                        <th class="text-end pe-4">Сумма</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @php
                                        $servicesTotal = 0;
                                    @endphp

                                    @foreach($application->services as $service)
                                        @php
                                            $quantity = $service->pivot->quantity;
                                            $sum = $service->price * $quantity;
                                            $servicesTotal += $sum;
                                        @endphp
                                        <tr>
                                            <td class="ps-4">
                                                <strong>{{ $service->name }}</strong>
                                                @if($service->description)
                                                    <br><small class="text-muted">{{ Str::limit($service->description, 50) }}</small>
                                                @endif
                                            </td>
                                            <td>{{ number_format($service->price, 0, '.', ' ') }} ₽</td>
                                            <td>
                                                <span class="badge bg-light text-dark">{{ $quantity }} шт.</span>
                                            </td>
                                            <td class="text-end pe-4 fw-bold">{{ number_format($sum, 0, '.', ' ') }} ₽</td>
                                        </tr>
                                    @endforeach

                                    <tr class="table-success">
                                        <td colspan="3" class="text-end fw-bold ps-4">Итого за услуги:</td>
                                        <td class="text-end pe-4 fw-bold fs-5">{{ number_format($servicesTotal, 0, '.', ' ') }} ₽</td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="card border-0 shadow-sm rounded-4 mb-4">
                        <div class="card-body text-center text-muted py-4">
                            <i class="bi bi-briefcase" style="font-size: 2rem;"></i>
                            <p class="mb-0 mt-2">Дополнительные услуги не выбраны</p>
                        </div>
                    </div>
                @endif

                {{-- Информация о госте --}}
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0 fw-bold">👤 Информация о госте</h5>
                    </div>
                    <div class="card-body">
                        <dl class="row mb-0">
                            <dt class="col-sm-4 text-muted">Имя</dt>
                            <dd class="col-sm-8 fw-semibold">{{ $application->name }}</dd>

                            <dt class="col-sm-4 text-muted">Возраст</dt>
                            <dd class="col-sm-8">{{ $application->age }} лет</dd>

                            <dt class="col-sm-4 text-muted">Телефон</dt>
                            <dd class="col-sm-8">
                                <a href="tel:{{ $application->number }}" class="text-decoration-none">
                                    {{ $application->number }}
                                </a>
                                <a href="https://wa.me/{{ preg_replace('/\D+/', '', $application->number) }}"
                                   target="_blank"
                                   class="btn btn-sm btn-success rounded-pill ms-2">
                                    <i class="bi bi-whatsapp"></i> WhatsApp
                                </a>
                            </dd>

                            @if($application->user)
                                <dt class="col-sm-4 text-muted">Аккаунт</dt>
                                <dd class="col-sm-8">
                                    <span class="text-muted">#{{ $application->user->id }}</span>
                                    <span class="badge bg-light text-dark ms-2">{{ $application->user->email ?? 'Без email' }}</span>
                                </dd>
                            @endif

                            <dt class="col-sm-4 text-muted">Создана</dt>
                            <dd class="col-sm-8">{{ $application->created_at->format('d.m.Y H:i') }}</dd>

                            <dt class="col-sm-4 text-muted">Обновлена</dt>
                            <dd class="col-sm-8">{{ $application->updated_at->format('d.m.Y H:i') }}</dd>
                        </dl>
                    </div>
                </div>

            </div>

            {{-- Правая колонка: Действия --}}
            <div class="col-lg-4">

                {{-- Статус --}}
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0 fw-bold">⚙️ Управление статусом</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin.applications.status', $application) }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label small text-muted">Текущий статус</label>
                                <select name="status" class="form-select" onchange="this.form.submit()">
                                    <option value="pending" {{ $application->status==='pending'?'selected':'' }}>
                                        ⏳ На рассмотрении
                                    </option>
                                    <option value="confirmed" {{ $application->status==='confirmed'?'selected':'' }}>
                                        ✅ Подтверждено
                                    </option>
                                    <option value="cancelled" {{ $application->status==='cancelled'?'selected':'' }}>
                                        ❌ Отменено
                                    </option>
                                </select>
                            </div>
                        </form>

                        @if($application->status === 'confirmed')
                            <div class="alert alert-success small mb-0">
                                <i class="bi bi-check-circle me-1"></i>
                                Бронирование подтверждено
                            </div>
                        @elseif($application->status === 'cancelled')
                            <div class="alert alert-danger small mb-0">
                                <i class="bi bi-x-circle me-1"></i>
                                Бронирование отменено
                            </div>
                        @else
                            <div class="alert alert-warning small mb-0">
                                <i class="bi bi-hourglass-split me-1"></i>
                                Ожидает подтверждения
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Контакты --}}
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0 fw-bold">📞 Связаться с гостем</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <a href="tel:{{ $application->number }}" class="btn btn-outline-success">
                                <i class="bi bi-telephone me-2"></i>Позвонить
                            </a>
                            <a href="https://wa.me/{{ preg_replace('/\D+/', '', $application->number) }}"
                               target="_blank"
                               class="btn btn-success">
                                <i class="bi bi-whatsapp me-2"></i>WhatsApp
                            </a>
                            @if($application->user->email)
                                <a href="mailto:{{ $application->user->email }}" class="btn btn-outline-primary">
                                    <i class="bi bi-envelope me-2"></i>Написать email
                                </a>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Опасная зона --}}
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0 fw-bold text-danger">Удаление заявки</h5>
                    </div>
                    <div class="card-body">
                        <p class="text-muted small mb-3">
                            Удаление заявки необратимо. Все данные будут потеряны.
                        </p>
                        <form action="{{ route('admin.applications.destroy', $application) }}"
                              method="POST"
                              onsubmit="return confirm('Вы уверены? Заявка будет удалена безвозвратно.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger w-100 rounded-pill">
                                <i class="bi bi-trash me-2"></i>Удалить заявку
                            </button>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection
