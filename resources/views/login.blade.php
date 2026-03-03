@extends('theme')
@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="card border-0 shadow-lg rounded-4 overflow-hidden">

                    <div class="card-header bg-white border-0 pt-5 pb-4 text-center">
                        <h2 class="fw-bold text-dark mb-1">Вход</h2>
                        <p class="text-muted small">Войдите для управления бронированиями</p>
                    </div>

                    <div class="card-body px-4 px-md-5 pb-5">
                        @if($errors->any())
                            <div class="alert alert-danger border-0 shadow-sm mb-4 rounded-3" role="alert">
                                <div class="d-flex">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-exclamation-triangle-fill flex-shrink-0 me-2" viewBox="0 0 16 16">
                                        <path d="M8.982 1.566a1.13 1.13 0 0 0-1.96 0L.165 13.233c-.457.778.091 1.767.98 1.767h13.713c.889 0 1.438-.99.98-1.767L8.982 1.566zM8 5c.535 0 .954.462.9.995l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 5.995A.905.905 0 0 1 8 5zm.002 6a1 1 0 1 1 0 2 1 1 0 0 1 0-2z"/>
                                    </svg>
                                    <div>
                                        <h6 class="alert-heading mb-1">Ошибка входа:</h6>
                                        <ul class="mb-0 small ps-3">
                                            @foreach($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <form action="/login" method="post">
                            @csrf
                            <div class="form-floating mb-3">
                                <input type="tel"
                                       class="form-control @error('phone') is-invalid @enderror"
                                       id="login_phone"
                                       name="phone"
                                       placeholder="+7 (___) ___-__-__"
                                       inputmode="tel"
                                       maxlength="18"
                                       value="{{ old('phone') }}"
                                       data-phone-mask>
                                <label for="login_phone">Номер телефона</label>
                                @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text small">Пример: +7 (999) 123-45-67</div>
                            </div>

                            <div class="form-floating mb-4">
                                <input type="password"
                                       class="form-control @error('password') is-invalid @enderror"
                                       id="login_password"
                                       name="password"
                                       placeholder="Пароль">
                                <label for="login_password">Пароль</label>
                                @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4 form-check">
                                <input type="hidden" name="remember" value="0">
                                <input type="checkbox"
                                       class="form-check-input"
                                       id="remember_me"
                                       name="remember"
                                       value="1"
                                    {{ old('remember') ? 'checked' : '' }}>
                                <label class="form-check-label text-secondary" for="remember_me">
                                    Запомнить меня
                                </label>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-success btn-lg rounded-pill py-3 fw-semibold shadow-sm">
                                    Войти
                                </button>
                            </div>

                            <div class="text-center mt-4">
                                <p class="text-muted small mb-0">
                                    Нет аккаунта?
                                    <a href="/register" class="text-success fw-semibold text-decoration-none">Зарегистрироваться</a>
                                </p>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
