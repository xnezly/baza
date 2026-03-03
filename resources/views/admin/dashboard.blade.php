@extends('admin-theme')
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Дашборд</h1>
        <div class="text-muted">{{ now()->format('d.m.Y H:i') }}</div>
    </div>

    {{-- Stats --}}
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-icon bg-success bg-opacity-10 text-success">
                    <i class="bi bi-calendar-check"></i>
                </div>
                <div class="stat-value">
                    {{ \App\Models\Application::where('status', 'confirmed')->count() }}
                </div>
                <div class="stat-label">Подтверждено</div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                    <i class="bi bi-hourglass-split"></i>
                </div>
                <div class="stat-value">
                    {{ \App\Models\Application::where('status', 'pending')->count() }}
                </div>
                <div class="stat-label">На рассмотрении</div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-icon bg-info bg-opacity-10 text-info">
                    <i class="bi bi-people"></i>
                </div>
                <div class="stat-value">
                    {{ \App\Models\User::count() }}
                </div>
                <div class="stat-label">Пользователей</div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                    <i class="bi bi-briefcase"></i>
                </div>
                <div class="stat-value">
                    {{ \App\Models\Service::count() }}
                </div>
                <div class="stat-label">Услуг</div>
            </div>
        </div>
    </div>

    {{-- Recent Applications --}}
    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Последние бронирования</h5>
            <a href="{{ route('admin.applications.index') }}" class="btn btn-sm btn-outline-primary">
                Все заявки
            </a>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                    <tr>
                        <th>ID</th>
                        <th>Гость</th>
                        <th>Номер</th>
                        <th>Даты</th>
                        <th>Статус</th>
                        <th>Действия</th>
                    </tr>
                    </thead>
                    <tbody>
                    @php
                        $recentApps = \App\Models\Application::with(['user', 'room'])
                            ->latest()
                            ->take(5)
                            ->get();
                    @endphp

                    @forelse($recentApps as $app)
                        <tr>
                            <td>#{{ $app->id }}</td>
                            <td>
                                <div class="fw-semibold">{{ $app->name }}</div>
                                <small class="text-muted">{{ $app->number }}</small>
                            </td>
                            <td>{{ $app->room->name ?? '—' }}</td>
                            <td>
                                {{ $app->check_in?->format('d.m') }} - {{ $app->check_out?->format('d.m.Y') }}
                            </td>
                            <td>
                                <span class="badge bg-{{ $app->status_color }} rounded-pill">
                                    {{ $app->status_label }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('admin.applications.show', $app) }}"
                                   class="btn btn-sm btn-outline-primary">
                                    Просмотреть
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                Нет бронирований
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Quick Actions --}}
    <div class="row g-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Быстрые действия</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('admin.services.create') }}" class="btn btn-success">
                            <i class="bi bi-plus-circle me-2"></i>Добавить услугу
                        </a>
                        <a href="{{ route('admin.applications.index') }}" class="btn btn-outline-primary">
                            <i class="bi bi-list-check me-2"></i>Просмотреть все заявки
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
