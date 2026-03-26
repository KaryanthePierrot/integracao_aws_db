@extends('layouts.main')

@section('title', 'Lista de Carros')

@section('content')

@foreach ($carros as $carro)

<div class="card mb-3">
    <div class="card-body">
        <h5 class="card-title">{{ $carro->modelo }}</h5>
        <p class="card-text">Cor: {{ $carro->cor }}</p>
        <p class="card-text">Fabricante: {{ $carro->fabricante }}</p>
        <p class="card-text">Ano de Fabricação: {{ $carro->anoFabricacao }}</p>
        <p class="card-text">Preço: R$ {{ number_format($carro->valor, 2, ',', '.') }}</p>
        <a href="{{ route('carros.edit', $carro->id) }}" class="btn btn-primary">Editar</a>
        <a href="{{ route('carros.destroy', $carro->id) }}" class="btn btn-danger">Excluir</a>
    </div>
</div>
@endforeach

@endsection