@extends('theme')
@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-12">

                {{-- Уведомления --}}
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                        <i class="bi bi-exclamation-triangle me-2"></i>{{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <div class="bg-white rounded-4 shadow-sm border p-4 p-md-5">

                    {{-- Заголовок --}}
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <h1 class="fw-bold mb-1">Личный кабинет</h1>
                            <p class="text-muted mb-0">👤 {{ Auth::user()->name }}</p>
                        </div>
                        <a href="{{ route('booking.calendar') }}" class="btn btn-outline-success rounded-pill px-4">
                            <i class="bi bi-plus-circle me-2"></i>Забронировать номер
                        </a>
                    </div>

                    {{-- Статистика --}}
                    <div class="row g-4 mb-4">
                        <div class="col-md-3">
                            <div class="card border-0 shadow-sm rounded-4 p-3 text-center">
                                <div class="text-success mb-2">
                                    <i class="bi bi-calendar-check" style="font-size: 2rem;"></i>
                                </div>
                                <div class="fs-4 fw-bold">
                                    {{ $applications->where('status', 'confirmed')->count() }}
                                </div>
                                <div class="text-muted small">Подтверждено</div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card border-0 shadow-sm rounded-4 p-3 text-center">
                                <div class="text-warning mb-2">
                                    <i class="bi bi-hourglass-split" style="font-size: 2rem;"></i>
                                </div>
                                <div class="fs-4 fw-bold">
                                    {{ $applications->where('status', 'pending')->count() }}
                                </div>
                                <div class="text-muted small">На рассмотрении</div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card border-0 shadow-sm rounded-4 p-3 text-center">
                                <div class="text-info mb-2">
                                    <i class="bi bi-briefcase" style="font-size: 2rem;"></i>
                                </div>
                                <div class="fs-4 fw-bold">
                                    {{ $applications->sum(fn($app) => $app->services->sum(fn($s) => $s->pivot->quantity)) }}
                                </div>
                                <div class="text-muted small">Услуг заказано</div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card border-0 shadow-sm rounded-4 p-3 text-center">
                                <div class="text-primary mb-2">
                                    <i class="bi bi-clock-history" style="font-size: 2rem;"></i>
                                </div>
                                <div class="fs-4 fw-bold">
                                    {{ $applications->count() }}
                                </div>
                                <div class="text-muted small">Всего заявок</div>
                            </div>
                        </div>
                    </div>

                    {{-- Таблица заявок --}}
                    <h3 class="h5 fw-bold mb-4">Мои бронирования</h3>

                    @if($applications->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                <tr>
                                    <th>№</th>
                                    <th>Номер</th>
                                    <th>Дата заезда</th>
                                    <th>Дата выезда</th>
                                    <th>Ночей</th>
                                    <th>Услуги</th>
                                    <th>Гостей</th>
                                    <th>Статус</th>
                                    <th>Дата создания</th>
                                    <th>Действия</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($applications as $app)
                                    <tr>
                                        <td class="fw-semibold">#{{ $app->id }}</td>
                                        <td>
                                            @if($app->room)
                                                <a href="{{ route('room.show', $app->room) }}"
                                                   class="text-decoration-none fw-semibold">
                                                    {{ $app->room->name }}
                                                </a>
                                            @else
                                                <span class="text-muted">Номер удалён</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div
                                                class="fw-semibold">{{ $app->check_in ? $app->check_in->format('d.m.Y') : '—' }}</div>
                                        </td>
                                        <td>
                                            <div
                                                class="fw-semibold">{{ $app->check_out ? $app->check_out->format('d.m.Y') : '—' }}</div>
                                        </td>
                                        <td>
                                            @if($app->services && $app->services->count() > 0)
                                                <div class="d-flex flex-column">
            <span class="badge bg-info rounded-pill mb-1">
                {{ $app->services->sum(fn($s) => $s->pivot->quantity) }} шт.
            </span>
                                                    <small class="text-muted" style="font-size: 0.75rem;">
                                                        {{ number_format($app->services_total, 0, '.', ' ') }} ₽
                                                    </small>
                                                </div>
                                            @else
                                                <span class="text-muted">—</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($app->services && $app->services->count() > 0)
                                                <span class="badge bg-info rounded-pill">
                                                    {{ $app->services->sum(fn($s) => $s->pivot->quantity) }} шт.
                                                </span>
                                                <button type="button"
                                                        class="btn btn-sm btn-link p-0 ms-1"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#servicesModal{{ $app->id }}">
                                                    <i class="bi bi-eye"></i>
                                                </button>
                                            @else
                                                <span class="text-muted">—</span>
                                            @endif
                                        </td>
                                        <td>{{ $app->count }}</td>
                                        <td>
                                            @php
                                                $statusColors = [
                                                    'pending' => 'warning',
                                                    'confirmed' => 'success',
                                                    'cancelled' => 'danger',
                                                ];
                                                $statusIcons = [
                                                    'pending' => 'bi-hourglass-split',
                                                    'confirmed' => 'bi-check-circle',
                                                    'cancelled' => 'bi-x-circle',
                                                ];
                                            @endphp
                                            <span
                                                class="badge bg-{{ $statusColors[$app->status] ?? 'secondary' }} rounded-pill">
                                                <i class="bi {{ $statusIcons[$app->status] ?? '' }} me-1"></i>
                                                {{ $app->status_label }}
                                            </span>
                                        </td>
                                        <td>
                                            <small class="text-muted">
                                                {{ $app->created_at->format('d.m.Y H:i') }}
                                            </small>
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                {{-- Просмотр деталей --}}
                                                <button type="button"
                                                        class="btn btn-outline-primary"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#detailModal{{ $app->id }}"
                                                        title="Подробности">
                                                    <i class="bi bi-eye"></i>
                                                </button>

                                                {{-- Отмена (только для pending) --}}
                                                @if($app->status === 'pending')
                                                    <form action="{{ route('application.cancel', $app) }}"
                                                          method="POST"
                                                          class="d-inline"
                                                          onsubmit="return confirm('Отменить бронирование?')">
                                                        @csrf
                                                        <button type="submit"
                                                                class="btn btn-outline-danger"
                                                                title="Отменить">
                                                            <i class="bi bi-x-circle"></i>
                                                        </button>
                                                    </form>
                                                @elseif($app->status === 'cancelled')
                                                    <span class="text-muted small" title="Отменено">—</span>
                                                @else
                                                    <span class="text-muted small" title="Нельзя отменить">—</span>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>

                                    {{-- Модальное окно с деталями заявки --}}
                                    <div class="modal fade" id="detailModal{{ $app->id }}" tabindex="-1"
                                         aria-hidden="true">
                                        <div class="modal-dialog modal-lg modal-dialog-centered">
                                            <div class="modal-content rounded-4">
                                                <div class="modal-header border-0 pb-0">
                                                    <h5 class="modal-title fw-bold">Заявка #{{ $app->id }}</h5>
                                                    <button type="button" class="btn-close"
                                                            data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="row g-4">
                                                        <div class="col-md-6">
                                                            <h6 class="fw-semibold mb-3">📋 Информация о
                                                                бронировании</h6>
                                                            <dl class="row mb-0 small">
                                                                <dt class="col-5 text-muted">Номер</dt>
                                                                <dd class="col-7">{{ $app->room->name ?? 'Удалён' }}</dd>

                                                                <dt class="col-5 text-muted">Статус</dt>
                                                                <dd class="col-7">
                                                                    <span
                                                                        class="badge bg-{{ $statusColors[$app->status] ?? 'secondary' }}">
                                                                        {{ $app->status_label }}
                                                                    </span>
                                                                </dd>

                                                                <dt class="col-5 text-muted">Заезд</dt>
                                                                <dd class="col-7">{{ $app->check_in?->format('d.m.Y H:i') ?? '—' }}</dd>

                                                                <dt class="col-5 text-muted">Выезд</dt>
                                                                <dd class="col-7">{{ $app->check_out?->format('d.m.Y H:i') ?? '—' }}</dd>

                                                                <dt class="col-5 text-muted">Ночей</dt>
                                                                <dd class="col-7">
                                                                    @if($app->check_in && $app->check_out)
                                                                        {{ $app->check_in->diffInDays($app->check_out) }}
                                                                    @else
                                                                        —
                                                                    @endif
                                                                </dd>

                                                                <dt class="col-5 text-muted">Гостей</dt>
                                                                <dd class="col-7">{{ $app->count }}</dd>
                                                            </dl>
                                                        </div>

                                                        <div class="col-md-6">
                                                            <h6 class="fw-semibold mb-3">👤 Информация о госте</h6>
                                                            <dl class="row mb-0 small">
                                                                <dt class="col-5 text-muted">Имя</dt>
                                                                <dd class="col-7 fw-semibold">{{ $app->name }}</dd>

                                                                <dt class="col-5 text-muted">Возраст</dt>
                                                                <dd class="col-7">{{ $app->age }} лет</dd>

                                                                <dt class="col-5 text-muted">Телефон</dt>
                                                                <dd class="col-7">
                                                                    <a href="tel:{{ $app->number }}"
                                                                       class="text-decoration-none">
                                                                        {{ $app->number }}
                                                                    </a>
                                                                </dd>

                                                                <dt class="col-5 text-muted">Создана</dt>
                                                                <dd class="col-7">{{ $app->created_at->format('d.m.Y H:i') }}</dd>

                                                                <dt class="col-5 text-muted">Обновлена</dt>
                                                                <dd class="col-7">{{ $app->updated_at->format('d.m.Y H:i') }}</dd>
                                                            </dl>
                                                        </div>
                                                    </div>

                                                    @if($app->comment)
                                                        <div class="mt-4 p-3 bg-light rounded-3">
                                                            <h6 class="fw-semibold mb-2">💬 Комментарий</h6>
                                                            <p class="mb-0 small">{{ $app->comment }}</p>
                                                        </div>
                                                    @endif
                                                </div>
                                                <div class="modal-footer border-0">
                                                    <button type="button" class="btn btn-outline-secondary rounded-pill"
                                                            data-bs-dismiss="modal">
                                                        Закрыть
                                                    </button>
                                                    @if($app->status === 'pending')
                                                        <form action="{{ route('application.cancel', $app) }}"
                                                              method="POST" class="d-inline">
                                                            @csrf
                                                            <button type="submit"
                                                                    class="btn btn-outline-danger rounded-pill"
                                                                    onclick="return confirm('Отменить бронирование?')">
                                                                Отменить бронирование
                                                            </button>
                                                        </form>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Модальное окно с услугами --}}
                                    @if($app->services && $app->services->count() > 0)
                                        <div class="modal fade" id="servicesModal{{ $app->id }}" tabindex="-1"
                                             aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered">
                                                <div class="modal-content rounded-4">
                                                    <div class="modal-header border-0 pb-0">
                                                        <h5 class="modal-title fw-bold">🎁 Дополнительные услуги</h5>
                                                        <button type="button" class="btn-close"
                                                                data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="table-responsive">
                                                            <table class="table table-sm mb-0">
                                                                <thead class="table-light">
                                                                <tr>
                                                                    <th>Услуга</th>
                                                                    <th>Цена</th>
                                                                    <th>Кол-во</th>
                                                                    <th>Сумма</th>
                                                                </tr>
                                                                </thead>
                                                                <tbody>
                                                                @php
                                                                    $servicesTotal = 0;
                                                                @endphp

                                                                @foreach($app->services as $service)
                                                                    @php
                                                                        $quantity = $service->pivot->quantity;
                                                                        $sum = $service->price * $quantity;
                                                                        $servicesTotal += $sum;
                                                                    @endphp
                                                                    <tr>
                                                                        <td>
                                                                            <strong>{{ $service->name }}</strong>
                                                                            @if($service->description)
                                                                                <br><small
                                                                                    class="text-muted">{{ Str::limit($service->description, 30) }}</small>
                                                                            @endif
                                                                        </td>
                                                                        <td>{{ number_format($service->price, 0, '.', ' ') }}
                                                                            ₽
                                                                        </td>
                                                                        <td>{{ $quantity }} шт.</td>
                                                                        <td class="fw-bold">{{ number_format($sum, 0, '.', ' ') }}
                                                                            ₽
                                                                        </td>
                                                                    </tr>
                                                                @endforeach

                                                                <tr class="table-success">
                                                                    <td colspan="3" class="text-end fw-bold">Итого:</td>
                                                                    <td class="fw-bold fs-5">{{ number_format($servicesTotal, 0, '.', ' ') }}
                                                                        ₽
                                                                    </td>
                                                                </tr>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer border-0">
                                                        <button type="button"
                                                                class="btn btn-outline-secondary rounded-pill"
                                                                data-bs-dismiss="modal">
                                                            Закрыть
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endif

                                @endforeach
                                </tbody>
                            </table>
                        </div>

                        {{-- Пагинация --}}
                        <div class="mt-4">
                            {{ $applications->links() }}
                        </div>
                    @else
                        {{-- Пустое состояние --}}
                        <div class="text-center py-5">
                            <div class="text-muted mb-3">
                                <svg xmlns="http://www.w3.org/2000/svg" width="80" height="80" fill="currentColor"
                                     viewBox="0 0 16 16">
                                    <path
                                        d="M8 16s6-5.686 6-10A6 6 0 0 0 2 6c0 4.314 6 10 6 10zm0-7a3 3 0 1 1 0-6 3 3 0 0 1 0 6z"/>
                                </svg>
                            </div>
                            <h3 class="fw-bold mb-2">У вас пока нет бронирований</h3>
                            <p class="text-muted mb-4">Выберите номер и забронируйте его для отдыха</p>
                            <a href="{{ route('rooms') }}" class="btn btn-success btn-lg rounded-pill px-5">
                                <i class="bi bi-plus-circle me-2"></i>Выбрать номер
                            </a>
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>

    <style>
        .table-hover tbody tr:hover {
            background-color: rgba(25, 135, 84, 0.05);
        }

        .badge {
            padding: 0.35em 0.65em;
            font-weight: 500;
        }
    </style>
@endsection
