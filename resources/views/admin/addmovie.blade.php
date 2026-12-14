@extends('admin.layout')

@section('title', 'Dashboard')


@section('content')

<style>
     .deg {
        max-width: 520px;
        margin: 40px auto;
        padding: 32px;
        background: rgba(35, 20, 45, 0.88);
        backdrop-filter: blur(8px);
        border: 1px solid rgba(255, 255, 255, 0.12);
        border-radius: 16px;
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.45);
        color: #fff;
    }

    .deg .form_deg {
        margin-bottom: 20px;
    }

    .deg .form_deg label {
        display: block;
        margin-bottom: 6px;
        font-size: 0.9rem;
        font-weight: 600;
        color: #ffd166;
    }

    .deg .form_deg input[type="text"],
    .deg .form_deg textarea {
        display: block;
        width: 100%;
        padding: 10px 14px;
        font-size: 1rem;
        color: #fff;
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.2);
        border-radius: 8px;
        outline: none;
        transition: border-color 0.2s, box-shadow 0.2s;
    }

    .deg .form_deg textarea {
        min-height: 120px;
        resize: vertical;
    }

    .deg .form_deg input[type="text"]:focus,
    .deg .form_deg textarea:focus {
        border-color: #ffd166;
        box-shadow: 0 0 0 3px rgba(255, 209, 102, 0.25);
    }

    .deg .form_deg input[type="file"] {
        display: block;
        width: 100%;
        color: #ccc;
    }

    .deg .form_deg input[type="file"]::file-selector-button {
        margin-right: 12px;
        padding: 8px 14px;
        color: #fff;
        background: rgba(255, 255, 255, 0.15);
        border: none;
        border-radius: 8px;
        cursor: pointer;
        transition: background 0.2s;
    }

    .deg .form_deg input[type="file"]::file-selector-button:hover {
        background: rgba(255, 255, 255, 0.25);
    }

    .deg .form_deg input[type="submit"] {
        display: block;
        width: 100%;
        padding: 12px;
        font-size: 1rem;
        font-weight: 700;
        color: #2a1636;
        background: #ffd166;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        transition: transform 0.15s, background 0.2s;
    }

    .deg .form_deg input[type="submit"]:hover {
        background: #ffc233;
        transform: translateY(-1px);
   

</style>


<div class="deg">
    <form action="{{ url('/addmovie') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="form_deg">
            <label>Movie name</label>
            <input type="text" name="title">
        </div>

        <div class="form_deg">
            <label>Rating</label>
            <input type="text" name="rating">
        </div>

        <div class="form_deg">
            <label>Movie Description</label>
            <textarea name="description"></textarea>
        </div>

        <div class="form_deg">
            <label>Image</label>
            <input type="file" name="image">
        </div>

        <div class="form_deg">
            <input type="submit" value="Add Movie">
        </div>
    </form>
</div>
@endsection