@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content_header')
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Category {{ $category->id }}</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="../">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('categories.index')}}">Categories</a></li>
                    <li class="breadcrumb-item active">View</li>
                </ol>
            </div>
        </div>
    </div>
@stop

@section('content')
    <p>
    <div class="card card-primary">
        <div class="card-body" style="display: block;">
            <div class="form-group">
                <label for="name">Name</label>
                {{ $category->name }}
            </div>
        </div>

    </div>
    <div class="row">
        <div class="col-12">
            <a href="{{ route('categories.index')}}" class="btn btn-secondary">Back categories</a>
            <form action="{{ route('categories.delete', $category->id) }} " method="POST" >
                @csrf()
                @method('delete')
                <input type="submit" value="Delete Category" class="btn btn-danger float-right">
            </form>
            
        </div>
    </div>
    </p>
@stop
