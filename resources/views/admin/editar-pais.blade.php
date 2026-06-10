@extends('app')
@section('title')
    {{' | Admin'}}
@endsection
@section('content')
    <main id="admin" class="base">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h2 class="title">Editar Pais</h2>
                    <p><a href="/admin">Volver a Admin</a></p>
                    @if(session('msg'))
                        <p class="message">{{ session('msg') }}</p>
                    @endif
                    <form action="/update-pais" method="post">
                        @csrf

                        <input type="hidden" name="id" value="{{ $pais->id }}">
                        <label for="pais">Pais</label>
                        <input id="pais" type="text" name="nombre" maxlength="64" value="{{ $pais->nombre }}" required>

                        <label for="imagen">Imagen</label>
                        <input name="imagen" type="text" id="imagen" maxlength="64" value="{{ $pais->imagen }}">

                        <label for="color-a">Color A</label>
                        <input class="w100" id="color-a" name="colora" type="color" value="#{{ $pais->colorA }}">

                        <label for="color-b">Color B</label>
                        <input class="w100" id="color-b" name="colorb" type="color" value="#{{ $pais->colorB }}">

                        <label for="color-c">Color C</label>
                        <input class="w100" id="color-c" name="colorc" type="color" value="#{{ $pais->colorC }}">

                        <hr>
                        <button type="submit">Enviar</button>
                    </form>
                </div>
            </div>
        </div>
    </main>
@endsection
