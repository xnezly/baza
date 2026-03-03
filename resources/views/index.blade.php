@extends('theme')

@section('content')
    <h1 class="text-center my-5 fw-bold display-5">Номера и цены:</h1>
    <div class="container">
        <div class="row g-4">
            @foreach($rooms as $room)
                <div class="col-12 col-md-6 col-lg-4">
                    @include('parts.room', ['room'=>$room])
                </div>
            @endforeach
        </div>
    </div>
    <h2 class="text-center my-5 fw-bold display-6">Красивые виды на отдыхе:</h2>
    <div class="container mb-5">
        <div class="row align-items-center mb-4 gallery-row">
            <div class="col-md-6 mb-3 mb-md-0">
                <img src="/img/vid1.png" class="img-fluid rounded shadow-sm w-100" alt="Вид 1">
            </div>
            <div class="col-md-6">
                <div class="p-3 rounded-end border-start border-4 border-success">
                    <h5 class="fw-bold mb-2">Lorem ipsum dolor sit amet</h5>
                    <p class="text-muted mb-0">
                        Lorem ipsum dolor sit amet consectetur adipisicing elit.
                        Aut, earum pariatur vero dolor voluptates consectetur distinctio
                        dolores odio nam, adipisci deleniti error!
                    </p>
                </div>
            </div>
        </div>

        <div class="row align-items-center mb-4 gallery-row flex-md-row-reverse">
            <div class="col-md-6 mb-3 mb-md-0">
                <img src="/img/vid2.png" class="img-fluid rounded shadow-sm w-100" alt="Вид 2">
            </div>
            <div class="col-md-6">
                <div class="p-3 rounded-start border-end border-4 border-success">
                    <h5 class="fw-bold mb-2">Consectetur adipisicing elit</h5>
                    <p class="text-muted mb-0">
                        Eius, cumque! Beatae ratione nisi perspiciatis veniam cupiditate!
                        Velit, dolorum tempora quibusdam nobis sunt explicabo.
                    </p>
                </div>
            </div>
        </div>

        <!-- Вид 3 -->
        <div class="row align-items-center mb-4 gallery-row">
            <div class="col-md-6 mb-3 mb-md-0">
                <img src="/img/vid3.png" class="img-fluid rounded shadow-sm w-100" alt="Вид 3">
            </div>
            <div class="col-md-6">
                <div class="p-3 rounded-end border-start border-4 border-success">
                    <h5 class="fw-bold mb-2">Velit dolorum tempora quibusdam</h5>
                    <p class="text-muted mb-0">
                        Nobis sunt explicabo, exercitationem voluptatum architecto
                        assumenda quaerat ipsam eveniet fuga perferendis.
                    </p>
                </div>
            </div>
        </div>

        <!-- Вид 4 (зеркально) -->
        <div class="row align-items-center gallery-row flex-md-row-reverse">
            <div class="col-md-6 mb-3 mb-md-0">
                <img src="/img/vid4.png" class="img-fluid rounded shadow-sm w-100" alt="Вид 4">
            </div>
            <div class="col-md-6">
                <div class="p-3 rounded-start border-end border-4 border-success">
                    <h5 class="fw-bold mb-2">Architecto assumenda quaerat</h5>
                    <p class="text-muted mb-0">
                        Ipsam eveniet fuga perferendis, deleniti voluptate
                        consectetur temporibus labore! Quis, quam distinctio.
                    </p>
                </div>
            </div>
        </div>
    </div>
@endsection
