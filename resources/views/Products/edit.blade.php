@extends('layouts.app')

@section('title', 'View Product')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-sm-8">
                <div class="card mt-3 p-3">
                    <form action="/products/{{$product->id}}/update" method="POST" enctype="multipart/form-data" >
                        @method('PUT')
                        @csrf
                        <h3>Product Edit #{{$product->name}}</h3>
                        <div class="form-group">
                            <label for="">Name</label>
                            <input type="text" name="name" class="form-control"
                            value="{{old('name',$product->name)}}">
                             @if($errors->has('name'))
                        <span class="text-danger">{{$errors->first('name')}}</span>
                        @endif
                        </div>
                       
                          <div class="form-group">
                            <label for="">Description</label>
                            <textarea  name="description" class="form-control"  rows="4">{{old('description',$product->description)}}</textarea>
                                @if($errors->has('description'))
                        <span class="text-danger">{{$errors->first('description')}}</span>
                        @endif
                        </div>
                         <div class="form-group">
                            <label for="">Image</label>
                            <input type="file" name="image" class="form-control" value="{{old('image')}}">
                                @if($errors->has('image'))
                        <span class="text-danger">{{$errors->first('image')}}</span>
                        @endif
                        </div>
                        <button type="submit" class="btn btn-dark mt-2">Update</button>
                    </form>
                </div>

            </div>
        </div>
    </div>

@endsection