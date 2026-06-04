@extends('layouts.app')

@section('title') Edit @endsection

@section('content')

<form method="POST" action="{{route('posts.update', $post->id)}}">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label class="form-label">Title</label>
        <input name="title" type="text" value="{{$post->title}}" class="form-control">
    </div>
    <div class="mb-3">
        <label class="form-label">Description</label>
        <textarea name="description" rows="3" class="form-control">{{$post->description}}</textarea>
    </div>

    <div class="mb-3">
        <label class="form-label">Post Creator</label>
        <select name="posts_creator" class="form-control">
            @foreach ($users as $user)
                <option value="{{$user->id}}">{{$user->name}}</option>
            @endforeach

        </select>
    </div>

    <button class="btn btn-primary">Edit</button>
</form>






@endsection

