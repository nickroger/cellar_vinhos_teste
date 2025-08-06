@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content_header')
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Ticket {{ $ticket->id }}</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="../">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('tickets.index')}}">Tickets</a></li>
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
                <label for="title">Title</label>
                {{ $ticket->title }}
            </div>
            <div class="form-group">
                <label for="status">State</label>
                {{ $ticket->status }}
            </div>
            <div class="form-group">
                <label for="description">Description</label>
                {{ $ticket->description }}
            </div>
            <div class="form-group">
                <label for="category_id">Category</label>
                {{ $ticket->category_id }}
            </div>
        </div>

    </div>
    <div class="row">
        <div class="col-12">
            <a href="{{ route('tickets.index')}}" class="btn btn-secondary">Back tickets</a>
            <form action="{{ route('tickets.delete', $ticket->id) }} " method="POST" >
                @csrf()
                @method('delete')
                <input type="submit" value="Delete Ticket" class="btn btn-danger float-right">
            </form>
            
        </div>
    </div>
    </p>
@stop
