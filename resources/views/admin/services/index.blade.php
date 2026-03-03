@extends('theme')
@section('content')
    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary rounded-pill">
                ← На дашборд
            </a>
            <h1 class="fw-bold mb-0">Управление услугами</h1>
            <a href="{{ route('admin.services.create') }}" class="btn btn-success rounded-pill px-4">
                + Добавить услугу
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="bg-white rounded-4 shadow-sm border p-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Фото</th>
                        <th>Название</th>
                        <th>Описание</th>
                        <th>Цена</th>
                        <th>Порядок</th>
                        <th>Статус</th>
                        <th>Действия</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($services as $service)
                        <tr>
                            <td>{{ $service->id }}</td>
                            <td>
                                @if($service->photo)
                                    <img src="{{ asset('storage/' . $service->photo) }}"
                                         alt="{{ $service->name }}"
                                         style="width: 60px; height: 60px; object-fit: cover;"
                                         class="rounded-3">
                                @else
                                    <div class="bg-light rounded-3 d-flex align-items-center justify-content-center"
                                         style="width: 60px; height: 60px;">
                                        <span class="text-muted">Нет</span>
                                    </div>
                                @endif
                            </td>
                            <td class="fw-semibold">{{ $service->name }}</td>
                            <td>{{ Str::limit($service->description, 50) }}</td>
                            <td class="text-success fw-bold">{{ $service->formatted_price }}</td>
                            <td>{{ $service->sort_order }}</td>
                            <td>
                                @if($service->is_active)
                                    <span class="badge bg-success">Активна</span>
                                @else
                                    <span class="badge bg-secondary">Неактивна</span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <form action="{{ route('admin.services.toggle', $service) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-outline-warning" title="Изменить статус">
                                            {{ $service->is_active ? 'Неактивна' : 'Активна' }}
                                        </button>
                                    </form>
                                    <a href="{{ route('admin.services.edit', $service) }}"
                                       class="btn btn-outline-primary" title="Редактировать">
                                        Редактировать
                                    </a>
                                    <form action="{{ route('admin.services.destroy', $service) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Удалить услугу?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger" title="Удалить">Удалить</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                Услуги не добавлены
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $services->links() }}
            </div>
        </div>
    </div>
@endsection
