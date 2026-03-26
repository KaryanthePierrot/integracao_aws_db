@extends('layouts.main')

@section('title', 'Lista de Carros')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-12">
                <form action="/carros/store" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="modelo" class="form-label">Modelo</label>
                        <input type="text" class="form-control" id="modelo" name="modelo" required>
                    </div>
                    <div class="mb-3">
                        <label for="cor" class="form-label">Cor</label>
                        <input type="text" class="form-control" id="cor" name="cor" required>
                    </div>
                    <div class="mb-3">
                        <label for="fabricante" class="form-label">Fabricante</label>
                        <input type="text" class="form-control" id="fabricante" name="fabricante" required>
                    </div>
                    <div class="mb-3">
                        <label for="anoFabricacao" class="form-label">Ano de Fabricação</label>
                        <input type="number" class="form-control" id="anoFabricacao" name="anoFabricacao" min="1886" max="2026" required>
                    </div>
                    <div class="mb-3">
                        <label for="valor" class="form-label">Valor</label>
                        <input type="number" class="form-control" id="valor" name="valor" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Salvar</button>
                </form>
            </div>
        </div>
    </div>
@endsection