@extends('theme')
@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="bg-white rounded-4 shadow-sm border p-4 p-md-5">

                    <!-- Page Title -->
                    <div class="mb-5">
                        <h1 class="fw-bold text-success mb-2">Контакты</h1>
                        <h2 class="h4 fw-semibold text-dark">Свяжитесь с нами</h2>
                    </div>

                    <div class="row g-5">
                        <!-- Contact Information -->
                        <div class="col-md-5">
                            <div class="contact-info">
                                <div class="mb-4">
                                    <h5 class="text-muted small text-uppercase fw-semibold mb-2">Адрес</h5>
                                    <p class="mb-0 text-dark">
                                        Республика Хакасия, г. Абаза,<br>
                                        <strong>ул. Мичурина, д. 60</strong>
                                    </p>
                                </div>

                                <div class="mb-4">
                                    <h5 class="text-muted small text-uppercase fw-semibold mb-2">Телефон</h5>
                                    <p class="mb-0 text-dark">
                                        <a href="tel:+79021234567" class="text-decoration-none text-dark hover-text-success">
                                            +7 (902) 123-45-67
                                        </a>
                                    </p>
                                    <p class="mb-0 text-dark mt-1">
                                        <a href="tel:+739012345678" class="text-decoration-none text-dark hover-text-success">
                                            +7 (39012) 3-45-67
                                        </a>
                                    </p>
                                </div>

                                <div class="mb-4">
                                    <h5 class="text-muted small text-uppercase fw-semibold mb-2">Email</h5>
                                    <p class="mb-0 text-dark">
                                        <a href="mailto:info@kedrovyi.ru" class="text-decoration-none text-dark hover-text-success">
                                            info@kedrovyi.ru
                                        </a>
                                    </p>
                                    <p class="mb-0 text-dark">
                                        <a href="mailto:booking@kedrovyi.ru" class="text-decoration-none text-dark hover-text-success">
                                            booking@kedrovyi.ru
                                        </a>
                                    </p>
                                </div>

                                <div class="mb-4">
                                    <h5 class="text-muted small text-uppercase fw-semibold mb-2">Часы работы</h5>
                                    <p class="mb-1 text-dark">
                                        <span class="fw-medium">Круглосуточно</span>
                                    </p>
                                    <p class="mb-0 text-secondary small">
                                        Прием гостей: с 14:00<br>
                                        Освобождение номеров: до 12:00
                                    </p>
                                </div>

                                <div class="mt-4 pt-3 border-top">
                                    <p class="text-secondary small mb-0">
                                        По всем вопросам звоните или пишите —
                                        мы всегда на связи и рады помочь!
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Map Section -->
                        <div class="col-md-7">
                            <h3 class="h5 fw-bold text-center mb-4">Наша локация</h3>
                            <div class="map-container rounded-3 overflow-hidden shadow-sm border">
                                <iframe src="https://yandex.ru/map-widget/v1/?text=Республика+Хакасия+Абаза+Мичурина+60&amp;z=17"
                                        width="100%"
                                        height="400"
                                        frameborder="0"
                                        class="w-100"
                                        style="min-height: 350px;"
                                        allowfullscreen="true">
                                </iframe>
                            </div>

                            <div class="mt-3 text-center">
                                <a href="https://yandex.ru/maps/?text=Республика+Хакасия+Абаза+Мичурина+60"
                                   target="_blank"
                                   class="btn btn-outline-success btn-sm">
                                    Открыть в Яндекс.Картах
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Additional Info -->
                    <div class="row mt-5 pt-4 border-top">
                        <div class="col-12">
                            <div class="row g-4">
                                <div class="col-md-4 text-center">
                                    <div class="p-3">
                                        <div class="text-success mb-2">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="currentColor" viewBox="0 0 16 16">
                                                <path d="M8 16s6-5.686 6-10A6 6 0 0 0 2 6c0 4.314 6 10 6 10zm0-7a3 3 0 1 1 0-6 3 3 0 0 1 0 6z"/>
                                            </svg>
                                        </div>
                                        <h6 class="fw-semibold">Как добраться</h6>
                                        <p class="text-secondary small mb-0">
                                            2 часа езды от Абакана<br>по трассе Р-257
                                        </p>
                                    </div>
                                </div>
                                <div class="col-md-4 text-center">
                                    <div class="p-3">
                                        <div class="text-success mb-2">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="currentColor" viewBox="0 0 16 16">
                                                <path d="M1 2.5A1.5 1.5 0 0 1 2.5 1h3A1.5 1.5 0 0 1 7 2.5v3A1.5 1.5 0 0 1 5.5 7h-3A1.5 1.5 0 0 1 1 5.5v-3zM8 2.5A1.5 1.5 0 0 1 9.5 1h3A1.5 1.5 0 0 1 14 2.5v3A1.5 1.5 0 0 1 12.5 7h-3A1.5 1.5 0 0 1 6.5 5.5v-3zM1 10.5A1.5 1.5 0 0 1 2.5 9h3A1.5 1.5 0 0 1 7 10.5v3A1.5 1.5 0 0 1 5.5 15h-3A1.5 1.5 0 0 1 6.5 13.5v-3zm7 0A1.5 1.5 0 0 1 9.5 9h3a1.5 1.5 0 0 1 1.5 1.5v3a1.5 1.5 0 0 1-1.5 1.5h-3A1.5 1.5 0 0 1 8 13.5v-3z"/>
                                            </svg>
                                        </div>
                                        <h6 class="fw-semibold">Трансфер</h6>
                                        <p class="text-secondary small mb-0">
                                            Организуем встречу<br>в аэропорту или на вокзале
                                        </p>
                                    </div>
                                </div>
                                <div class="col-md-4 text-center">
                                    <div class="p-3">
                                        <div class="text-success mb-2">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="currentColor" viewBox="0 0 16 16">
                                                <path d="M3.654 1.328a.678.678 0 0 0-1.015-.063L1.605 2.3c-.483.484-.661 1.169-.45 1.77l1.75 5a.5.5 0 0 0 .65.29l1.598-.406a.5.5 0 0 0 .386-.411l.464-4.693a.678.678 0 0 0-.188-.557l-1.71-1.71zM4.5 13.5a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3z"/>
                                                <path d="M11.354 5.646a.5.5 0 1 1 .708.708l-3 3a.5.5 0 0 1-.708 0l-1.5-1.5a.5.5 0 1 1 .708-.708L8.5 8.293l2.854-2.854z"/>
                                                <path d="M1 14s1-1 4-1 5 2 8 2 4-1 4-1V3s-1 1-4 1-5-2-8-2-4 1-4 1v11z"/>
                                            </svg>
                                        </div>
                                        <h6 class="fw-semibold">Маршрут</h6>
                                        <p class="text-secondary small mb-0">
                                            Подробная схема проезда<br>в разделе «Описание»
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection
