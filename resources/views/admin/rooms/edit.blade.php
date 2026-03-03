@extends('admin-theme')
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Редактировать номер</h1>
        <a href="{{ route('admin.rooms.index') }}" class="btn btn-outline-secondary rounded-pill">
            ← Назад
        </a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.rooms.update', $room) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                    <h5 class="fw-bold mb-4">Основная информация</h5>

                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold">Название номера *</label>
                        <input type="text"
                               class="form-control @error('name') is-invalid @enderror"
                               id="name"
                               name="name"
                               value="{{ old('name', $room->name) }}"
                               required>
                        @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label fw-semibold">Описание</label>
                        <textarea class="form-control @error('description') is-invalid @enderror"
                                  id="description"
                                  name="description"
                                  rows="4">{{ old('description', $room->description) }}</textarea>
                        @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="price" class="form-label fw-semibold">Цена за ночь (руб) *</label>
                        <input type="number"
                               class="form-control @error('price') is-invalid @enderror"
                               id="price"
                               name="price"
                               value="{{ old('price', $room->price) }}"
                               min="0"
                               step="0.01"
                               required>
                        @error('price')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                    <h5 class="fw-bold mb-4">Удобства</h5>

                    <div class="row">
                        @php
                            $amenitiesList = [
                                'Wi-Fi' => 'bi-wifi',
                                'Телевизор' => 'bi-tv',
                                'Кондиционер' => 'bi-snow',
                                'Собственная ванная комната' => 'bi-droplet',
                                'Фен' => 'bi-wind',
                                'Холодильник' => 'bi-snow2',
                                'Чайник' => 'bi-cup-hot',
                                'Парковка' => 'bi-car-front',
                            ];
                            $currentAmenities = $room->amenities_array ?? [];
                        @endphp

                        @foreach($amenitiesList as $amenity => $icon)
                            <div class="col-md-6 mb-2">
                                <div class="form-check">
                                    <input class="form-check-input"
                                           type="checkbox"
                                           name="amenities[]"
                                           value="{{ $amenity }}"
                                           id="amenity_{{ str_replace(' ', '_', $amenity) }}"
                                        {{ in_array($amenity, old('amenities', $currentAmenities)) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="amenity_{{ str_replace(' ', '_', $amenity) }}">
                                        <i class="bi {{ $icon }} me-2"></i>{{ $amenity }}
                                    </label>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 p-4 sticky-top" style="top: 20px;">
                    <h5 class="fw-bold mb-4">Фото номера</h5>

                    @if($room->photo)
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Текущее фото</label>
                            <img src="{{ asset('storage/' . $room->photo) }}"
                                 alt="{{ $room->name }}"
                                 class="img-fluid rounded-3 mb-2">
                        </div>
                    @endif

                    <div class="mb-3">
                        <label for="photo" class="form-label fw-semibold">Загрузить новое фото</label>
                        <input type="file"
                               class="form-control @error('photo') is-invalid @enderror"
                               id="photo"
                               name="photo"
                               accept="image/*"
                               onchange="previewImage(this)">
                        @error('photo')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">Оставьте пустым, чтобы не менять</div>
                    </div>

                    <div id="imagePreview" class="mb-3" style="display: none;">
                        <img src="" alt="Preview" class="img-fluid rounded-3" id="previewImg">
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-success rounded-pill">
                            <i class="bi bi-check-circle me-2"></i>Сохранить изменения
                        </button>
                        <a href="{{ route('admin.rooms.index') }}" class="btn btn-outline-secondary rounded-pill">
                            Отмена
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </form>

    <script>
        function previewImage(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('previewImg').src = e.target.result;
                    document.getElementById('imagePreview').style.display = 'block';
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
@endsection
