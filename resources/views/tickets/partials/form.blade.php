@csrf()
@php
$status="";
$created_by="";
$category_id="";
if($ticket<>"vazio"){
    if($ticket->title){ $ticket->title;}
    if($ticket->description){ $ticket->description;}
    if($ticket->status){$status=$ticket->status;}
    if(empty(old('created_by'))){
        $created_by=$ticket->created_by;
    }else{
        $created_by=old('created_by');
    }
    if(empty(old('category_id'))){
        $category_id=$ticket->category_id;
    }else{
        $category_id=old('category_id');
    }
}
@endphp
<div class="card card-primary">
    <div class="card-body" style="display: block;">
        <div class="form-group">
            <label for="title">Title</label>
            <input type="text" id="title" name="title" class="form-control" value="{{ $ticket->title ?? old('title') }}">
        </div>
        <div class="form-group">
            <label for="description">Description</label>
            <textarea name="description" id="description" class="form-control" rows="3">{{ $ticket->description ?? old('description') }}</textarea>
        </div>
        <div>
            <label for="category_id">Category</label>
            <select id="category_id" name="category_id" class="form-control custom-select">
                <option  selected="" disabled="">Select one</option>
                @foreach ($categories as $category)
                    <option value="{{$category["id"]}}" {{ $category_id== $category["id"] ? 'selected' : '' }}>{{ $category["name"] }}</option>
                @endforeach
            </select>
            
        </div>
        @php 
            if($ticket<>"vazio"){
        @endphp
        <div class="form-group">
            <label for="status">Statusss</label>
            <select id="status" name="status" class="form-control custom-select">
                <option selected="" disabled="">Select one</option>
                <option value="o" @if ($status == 'o' ?? old('status') == 'o') selected @endif>Open</option>
                <option value="i" @if ($status == 'i' ?? old('status') == 'i') selected @endif>In Progress</option>
                <option value="r" @if ($status == 'r' ?? old('status') == 'r') selected @endif>Resolved</option>
            </select>
        </div>
        <div>
            <label for="created_by">User</label>
            <select id="created_by" name="created_by" class="form-control custom-select">
                <option selected="" disabled="">Select one</option>
                @foreach ($users as $user)
                    <option value="{{$user["id"]}}" {{ $created_by == $user["id"] ? 'selected' : '' }}>{{ $user["name"] }}</option>
                @endforeach
            </select>
        </div>
        @php 
            }else{
        @endphp
            <input type="hidden" id="created_by" name="created_by" class="form-control" value="{{Auth::id()}}">
        @php
            }
        @endphp
    </div>
</div>