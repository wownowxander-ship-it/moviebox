@extends('admin.layout')

@section('title', 'Dashboard')


@section('content')


<style>
    .page_content {
        max-width: 1000px;
        margin: 40px auto;
        padding: 32px;
        background: rgba(35, 20, 45, 0.88);
        backdrop-filter: blur(8px);
        border: 1px solid rgba(255, 255, 255, 0.12);
        border-radius: 16px;
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.45);
        color: #fff;
        overflow-x: auto;
    }

    .page_content h1 {
        margin: 0 0 24px;
        font-size: 1.5rem;
        font-weight: 700;
        color: #ffd166;
    }

    .page_content .table_deg {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        overflow: hidden;
        border: 1px solid rgba(255, 255, 255, 0.12);
        border-radius: 12px;
    }

    .page_content .table_deg th {
        padding: 14px 16px;
        text-align: left;
        font-size: 0.8rem;
        font-weight: 700;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        color: #2a1636;
        background: #ffd166;
    }

    .page_content .table_deg td {
        padding: 14px 16px;
        font-size: 0.95rem;
        color: #fff;
        vertical-align: middle;
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        transition: background 0.2s;
    }

    .page_content .table_deg tbody tr:nth-child(even) td {
        background: rgba(255, 255, 255, 0.04);
    }

    .page_content .table_deg tbody tr:hover td {
        background: rgba(255, 209, 102, 0.12);
    }

    .page_content .table_deg tbody tr:last-child td {
        border-bottom: none;
    }

    /* long descriptions get cut off after 2 lines */
    .page_content .table_deg td.desc {
        max-width: 280px;
        color: #ccc;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .page_content .table_deg td img {
        display: block;
        width: 60px;
        height: 80px;
        object-fit: cover;
        border-radius: 8px;
        border: 1px solid rgba(255, 255, 255, 0.2);
    }
</style>

<div class="page_content">

    @if(session()->has('message'))

    <div class="alert alert-danger">
        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">X</button>
        {{session()->get('message')}}

    </div>
    
    @endif
        
    
    <h1>All the movies available</h1>
   
    <table class="table_deg">
        <tr>
            <th>Movie name</th>
            <th>Rating</th>
            <th>Description</th>
            <th>Image</th>
        </tr>

@foreach($post as $post)
        <tr>
            <td>{{$post->title}}</td>
            <td>{{$post->rating}}</td>
            <td>{{$post->description}}</td>
            <td>
            <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}" width="80">
        </td>

        <td>
            <a href="{{route('delete_post',$post->id)}}" class="btn btn-danger">Delete</a>
        </td>

        <td><a href="" class="btn btn-primary">Edit</a></td>
        </tr>
@endforeach
          
       
    </table>

</div>

@endsection