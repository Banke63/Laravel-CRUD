@extends('layouts.app')

@section('title', 'Show Product')

@section('content')
<div class="container mt-4">
    <h2>Product Details</h2>

    <div class="card shadow-sm p-4">
        <p>Id:<b>{{ $product->id }}</b></p>

        <p>Name:<b>{{ $product->name }}</b></p>
        <p>Description:<b>{{ $product->description }}</b></p>

        Image: <img src="{{ asset('products/'.$product->image) }}" width="150" class="rounded mt-2">


        <div class="mt-3">
            <a href="{{ route('products.index') }}" class="btn btn-secondary">Back</a>
        </div>
    </div>
</div>
@endsection