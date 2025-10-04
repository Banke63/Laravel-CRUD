@extends('layouts.app')

@section('title', 'index')

@section('content')
    <div class="text-end">
      <a href="products/create" class="btn btn-dark mt-2">New Products</a>

    
<form action="search" class="mt-2" method="get">
  @csrf
<input type="text" name="search" placeholder="search with name" />
  <button>Search</button>
</form>

  <table class="table table-hover mt-2">
    <thead>
      <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Image</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
      @foreach ($products as $product)
      <tr>
        <td>{{ $product->id }}</td>
        <td>{{ $product->name }}</td>
        <td>{{ $product->description }}</td>
        <td>
          <img src="products/{{$product->image}}" class="rounded-circle" width="50" height="50" alt="">
        </td>
        <td>
              <a href="{{ route('products.show', $product->id) }}" class="btn btn-sm btn-info">View</a>

          <a href="{{ route('products.edit', $product->id) }}" class="btn btn-sm btn-primary">Edit</a>
          {{-- <a href="{{ route('products.delete', $product->id) }}" class="btn btn-sm btn-danger">Delete</a> --}}
          <form class="d-inline" action="{{ route('products.delete', $product->id) }}" method="POST">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-sm btn-danger ">Delete</button>
          </form>
        </td>

      </tr>
      @endforeach
    </tbody>
   
   
  </table>
   {{ $products->links() }}
  

@endsection