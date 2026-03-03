@extends('theme')
@section('content')

    <div class="bg-success text-white py-4 py-md-5">
        <div class="container text-center">
            <h1 class="fw-bold mb-2 display-5">Номера</h1>
            <p class="mb-0 opacity-75">Выберите комфортный номер для вашего отдыха</p>
        </div>
    </div>
    <section id="rooms" class="py-5">
        <div class="container">
            <div class="row g-4">
                @forelse($rooms as $room)
                    <div class="col-12 col-md-6 col-lg-4">
                        @include('parts.room', ['room' => $room])
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <p class="text-muted mb-0">Номера временно недоступны</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Modal for ordering service -->
    <div class="modal fade" id="serviceModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold">Заказ услуги</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="text-muted mb-3">Выберите дату и время для услуги "<span id="selectedService" class="fw-semibold"></span>"</p>
                    <form action="/admin/services/order" method="POST">
                        @csrf
                        <input type="hidden" name="service" id="serviceInput">
                        <div class="mb-3">
                            <label class="form-label small text-muted">Дата</label>
                            <input type="date" class="form-control" name="date" required min="{{ date('Y-m-d') }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small text-muted">Время</label>
                            <select class="form-select" name="time" required>
                                <option value="">Выберите время</option>
                                <option value="10:00">10:00</option>
                                <option value="12:00">12:00</option>
                                <option value="14:00">14:00</option>
                                <option value="16:00">16:00</option>
                                <option value="18:00">18:00</option>
                                <option value="20:00">20:00</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-success w-100 rounded-pill">Подтвердить заказ</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('serviceModal').addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget;
            const service = button.getAttribute('data-service');
            document.getElementById('selectedService').textContent = service;
            document.getElementById('serviceInput').value = service;
        });
    </script>

@endsection
