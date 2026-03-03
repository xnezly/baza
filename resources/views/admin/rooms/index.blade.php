@extends('admin-theme')
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Управление номерами</h1>
        <a href="{{ route('admin.rooms.create') }}" class="btn btn-success rounded-pill px-4">
            <i class="bi bi-plus-circle me-2"></i>Добавить номер
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Фото</th>
                    <th>Название</th>
                    <th>Описание</th>
                    <th>Цена</th>
                    <th>Удобства</th>
                    <th>Действия</th>
                </tr>
                </thead>
                <tbody>
                @forelse($rooms as $room)
                    <tr>
                        <td class="fw-semibold">#{{ $room->id }}</td>
                        <td>
                            @if($room->photo)
                                <img src="{{ asset('storage/' . $room->photo) }}"
                                     alt="{{ $room->name }}"
                                     style="width: 60px; height: 60px; object-fit: cover;"
                                     class="rounded-3">
                            @else
                                <div class="bg-light rounded-3 d-flex align-items-center justify-content-center"
                                     style="width: 60px; height: 60px;">
                                    <i class="bi bi-image text-muted"></i>
                                </div>
                            @endif
                        </td>
                        <td class="fw-semibold">{{ $room->name }}</td>
                        <td>{{ Str::limit($room->description, 50) ?? '—' }}</td>
                        <td class="text-success fw-bold">{{ $room->formatted_price }}</td>
                        <td>
                            @php
                                $amenitiesArray = $room->amenities_array;
                            @endphp
                            @if($amenitiesArray && count($amenitiesArray) > 0)
                                <span class="badge bg-info">{{ count($amenitiesArray) }} шт.</span>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('room.show', $room) }}"
                                   class="btn btn-outline-primary"
                                   target="_blank"
                                   title="Просмотр на сайте">
                                    Просмотреть
                                </a>
                                <a href="{{ route('admin.rooms.edit', $room) }}"
                                   class="btn btn-outline-warning"
                                   title="Редактировать">
                                    Редактировать
                                </a>
                                <form action="{{ route('admin.rooms.destroy', $room) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Удалить номер?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger" title="Удалить">
                                        Удалить
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-5">
                            <i class="bi bi-inbox" style="font-size: 3rem;"></i>
                            <p class="mt-2 mb-0">Номера не добавлены</p>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        @if($rooms->hasPages())
            <div class="p-3 border-top">
                {{ $rooms->links() }}
            </div>
        @endif
    </div>
@endsection
