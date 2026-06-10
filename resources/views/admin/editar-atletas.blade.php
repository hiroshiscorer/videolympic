@extends('app')
@section('title')
    {{' | Admin'}}
@endsection
@section('content')
    <main id="admin" class="base">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h2 class="title">Editar Atletas</h2>
                    <p><a href="/admin">Volver a Admin</a></p>
                    @if(session('msg'))
                        <p class="message">{{ session('msg') }}</p>
                    @endif

                    <div>
                        <form action="/update-atleta" method="post" id="editar-atleta-form">
                            @csrf
                            <input type="hidden" value="{{ $atleta->id }}" name="id">
                            <label for="atleta">Atleta</label>
                            <input id="atleta" type="text" name="nombre" maxlength="120" value="{{ $atleta->nombre }}" required>
{{--
                            <label for="integrantes">Integrantes</label>
                            <input id="integrantes" value="{{ $atleta->integrantes }}" type="text" name="integrantes" maxlength="64">

                            <label for="imagen">Imagen</label>
                            <input name="imagen" value="{{ $atleta->imagen }}" type="text" id="imagen" maxlength="64">
--}}
                            <label for="pais">País</label>
                            <select id="pais" name="pais" required>
                                <option value="">--- Selecciona País ---</option>
                                @foreach($paises as $pais)
                                    <option value="{{ $pais->id }}">{{ $pais->nombre }}</option>
                                @endforeach
                            </select>

                            <hr>
                            <button type="submit">Enviar</button>
                        </form>
                    </div>
                    <script>
                        $('#pais').val('{{ $atleta->Pais->id }}');
                    </script>

                </div>
            </div>
        </div>
    </main>
@endsection
