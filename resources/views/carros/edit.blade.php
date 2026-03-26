@extends('layouts.main')

@section('title', 'Editar Carro')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-12">
                <form action="{{ route('carros.update', $carro->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="modelo" class="form-label">Modelo</label>
                        <input type="text" class="form-control" id="modelo" name="modelo" value="{{ $carro->modelo }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="cor" class="form-label">Cor</label>
                        <input type="text" class="form-control" id="cor" name="cor" value="{{ $carro->cor }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="fabricante" class="form-label">Fabricante</label>
                        <input type="text" class="form-control" id="fabricante" name="fabricante" value="{{ $carro->fabricante }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="anoFabricacao" class="form-label">Ano de Fabricação</label>
                        <input type="number" class="form-control" id="anoFabricacao" name="anoFabricacao" value="{{ $carro->anoFabricacao }}" min="1886" max="2026" required>
                    </div>
                    <div class="mb-3">
                        <label for="preco" class="form-label">preco</label>
                        <input type="number" class="form-control" id="preco" name="preco" value="{{ $carro->preco }}" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Atualizar</button>
                </form>
            </div>
        </div>
    </div>
@endsection