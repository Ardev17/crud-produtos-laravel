@extends('layouts.app')

@section('content')
<div class="container">
    <h1>{{ $product->name }}</h1>
    <p><strong>Descrição:</strong> {{ $product->description }}</p>
    <p><strong>Preço:</strong> R$ {{ number_format($product->price, 2, ',', '.') }}</p>
    <p><strong>Categoria:</strong> {{ $product->category }}</p>
    <a href="{{ route('products.index') }}" class="btn btn-secondary">Voltar</a>
</div>
@endsection