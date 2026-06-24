@extends('app')
@section('title') {{' | Participantes'}} @endsection
@section('content')
        <main id="participants" class="base">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h2 class="title">Athletes</h2>
                    @if(count($atletas))
                    <ul id="participants-list" class="color-coded">
                    @foreach($atletas as $atleta)
                            <style>
                                .color-coded li.{{ str_replace(" ", "_", $atleta->Pais->nombre) }} {
                                    background-color: #{{ $atleta->Pais->colorA }};
                                    @if($atleta->Pais->colorA == "eaeaea")
                                    color: #000;
                                    @endif
                                }
                                .color-coded li.{{ str_replace(" ", "_", $atleta->Pais->nombre) }} a {
                                    border-color: #{{ $atleta->Pais->colorC }};
                                    background-color: #{{ $atleta->Pais->colorC }}88;
                                    color: #fff;
                                }
                                .color-coded li.{{ str_replace(" ", "_", $atleta->Pais->nombre) }} a:hover {
                                    box-shadow: 0 0 10px #000, 0 0 10px #{{ $atleta->Pais->colorC }} inset;
                                    text-shadow: 0 0 2px #fff;
                                }
                                .color-coded li.{{ str_replace(" ", "_", $atleta->Pais->nombre) }} p::before {
                                    border-color: #{{ $atleta->Pais->colorB }};
                                }
                            </style>

                            <li class="{{ str_replace(" ", "_", $atleta->Pais->nombre) }}">
                            <img src="/images/countries/{{$atleta->Pais->imagen ?? "default.png"}}" alt="{{ $atleta->nombre }}">
                            <p>{{ $atleta->nombre }} <span>{{ $atleta->integrantes }}</span></p>

                            <a style="border-color: #{{ $atleta->Pais->colorC }};" href="/athlete/{{ $atleta->nombre }}">See detail</a>
                        </li>
                    @endforeach
                    </ul>
                    @else
                        <p>No registered athletes yet.</p>
                    @endif
                </div>
            </div>
        </div>
    </main>
@endsection
