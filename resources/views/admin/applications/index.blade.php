@extends('admin-theme')
@section('content')
    <div class="container-fluid py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 mb-0">Заявки на бронирование</h1>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary rounded-pill">
                ← На дашборд
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- Фильтры --}}
        <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
            <form method="GET" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label small text-muted">Статус</label>
                    <select name="status" class="form-select" onchange="this.form.submit()">
                        <option value="">Все статусы</option>
                        <option value="pending" {{ request('status')==='pending'?'selected':'' }}>На рассмотрении</option>
                        <option value="confirmed" {{ request('status')==='confirmed'?'selected':'' }}>Подтверждено</option>
                        <option value="cancelled" {{ request('status')==='cancelled'?'selected':'' }}>Отменено</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small text-muted">Дата заезда от</label>
                    <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}" onchange="this.form.submit()">
                </div>
                <div class="col-md-3">
                    <label class="form-label small text-muted">Дата заезда до</label>
                    <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}" onchange="this.form.submit()">
                </div>
                <div class="col-md-3">
                    <label class="form-label small text-muted">Поиск</label>
                    <div class="input-group">
                        <input type="text" name="search" class="form-control" placeholder="Имя или телефон" value="{{ request('search') }}">
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                </div>
            </form>
        </div>

        {{-- Таблица заявок --}}
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                    <tr>
                        <th class="ps-4">№</th>
                        <th>Номер</th>
                        <th>Дата заезда</th>
                        <th>Дата выезда</th>
                        <th>Ночей</th>
                        <th>Услуги</th>
                        <th>Гостей</th>
                        <th>Статус</th>
                        <th>Дата создания</th>
                        <th class="text-end pe-4">Действия</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($applications as $app)
                        <tr>
                            <td class="ps-4 fw-semibold">#{{ $app->id }}</td>
                            <td>
                                @if($app->room)
                                    <a href="{{ route('room.show', $app->room) }}" class="text-decoration-none fw-semibold" target="_blank">
                                        {{ $app->room->name }}
                                    </a>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $app->check_in?->format('d.m.Y') }}</div>
                                <small class="text-muted">{{ $app->check_in?->format('H:i') }}</small>
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $app->check_out?->format('d.m.Y') }}</div>
                                <small class="text-muted">{{ $app->check_out?->format('H:i') }}</small>
                            </td>
                            <td>
                                @if($app->check_in && $app->check_out)
                                    <span class="badge bg-light text-dark">
                                        {{ $app->check_in->diffInDays($app->check_out) }}
                                    </span>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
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
                            <td>{{ $app->count }}</td>
                            <td>
                                @php
                                    $statusColors = [
                                        'pending' => 'warning',
                                        'confirmed' => 'success',
                                        'cancelled' => 'danger',
                                    ];
                                    $statusLabels = [
                                        'pending' => 'На рассмотрении',
                                        'confirmed' => 'Подтверждено',
                                        'cancelled' => 'Отменено',
                                    ];
                                @endphp
                                <span class="badge bg-{{ $statusColors[$app->status] ?? 'secondary' }} rounded-pill">
                                    {{ $statusLabels[$app->status] ?? $app->status }}
                                </span>
                            </td>
                            <td>
                                <small class="text-muted">
                                    {{ $app->created_at->format('d.m.Y') }}<br>
                                    {{ $app->created_at->format('H:i') }}
                                </small>
                            </td>
                            <td class="text-end pe-4">
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('admin.applications.show', $app) }}"
                                       class="btn btn-outline-primary"
                                       title="Просмотр">
                                        <i class="bi bi-eye"></i>
                                    </a>

                                    {{-- Смена статуса --}}
                                    <form action="{{ route('admin.applications.status', $app) }}" method="POST" class="d-inline">
                                        @csrf
                                        <select name="status" class="form-select form-select-sm" onchange="this.form.submit()" title="Изменить статус" style="min-width: 100px;">
                                            <option value="pending" {{ $app->status==='pending'?'selected':'' }}>⏳</option>
                                            <option value="confirmed" {{ $app->status==='confirmed'?'selected':'' }}>✅</option>
                                            <option value="cancelled" {{ $app->status==='cancelled'?'selected':'' }}>❌</option>
                                        </select>
                                    </form>

                                    {{-- Удаление --}}
                                    <form action="{{ route('admin.applications.destroy', $app) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Удалить заявку?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger" title="Удалить">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center text-muted py-5">
                                <i class="bi bi-inbox" style="font-size: 3rem;"></i>
                                <p class="mt-3 mb-0">Заявок не найдено</p>
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            @if($applications->hasPages())
                <div class="p-3 border-top">
                    {{ $applications->links() }}
                </div>
            @endif
        </div>
    </div>

    <script>
        // Инициализация tooltip
        document.addEventListener('DOMContentLoaded', function() {
            const tooltipTriggerList = [].slice.call(document.querySelectorAll('[title]'));
            tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
        });
    </script>
@endsection
