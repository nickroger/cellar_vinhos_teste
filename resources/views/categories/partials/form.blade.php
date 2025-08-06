@csrf()
@php
$created_by="";
if(!empty($category)){
    if($category->name){ $category->name;}
    if(empty(old('created_by'))){
        $created_by=$ticket->created_by;
    }else{
        $created_by=old('created_by');
    }
}
@endphp
<div class="card card-primary">
    <div class="card-body" style="display: block;">
        <div class="form-group">
            <label for="name">Name</label>
            <input type="text" id="name" name="name" class="form-control" value="{{ $category->name ?? old('name') }}">
        </div>
        @php 
            if(!empty($category)){
        @endphp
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