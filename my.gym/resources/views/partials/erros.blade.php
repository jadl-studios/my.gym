@if ($errors->any())
    <ul class="alerta alerta-erro">
        @foreach ($errors->all() as $erro)
            <li>{{ $erro }}</li>
        @endforeach
    </ul>
@endif
