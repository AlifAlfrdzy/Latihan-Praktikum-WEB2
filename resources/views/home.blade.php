@extends('layouts.app')

@section('content')

<div class="card shadow-sm">

<div class="card-body">

<h2 class="fw-bold">

Selamat Datang Nama User

</h2>

<p class="text-muted">

Lorem ipsum dolor sit amet consectetur adipisicing elit.
Facilis id inventore rerum animi sint consequuntur.

</p>

<button class="btn btn-primary">

Create New Post

</button>

</div>

</div>

<br>

<div class="card shadow-sm mb-3">

<div class="card-body">

<div>

<strong>@user0912</strong>

<small class="text-muted">
5 minutes ago
</small>

</div>

<hr>

<p>

Lorem ipsum dolor sit amet consectetur adipisicing elit.
Quia error tempore praesentium hic rem amet.

</p>

<a href="#">Like</a>

<a href="#" class="ms-3">Comment</a>

</div>

</div>

<div class="card shadow-sm">

<div class="card-body">

<div>

<strong>@yourname</strong>

<small class="text-muted">

1 hour ago

</small>

</div>

<hr>

<p>

Lorem ipsum dolor sit amet consectetur adipisicing elit.
Quia error tempore praesentium hic rem amet.

</p>

<a href="#">Like</a>

<a href="#" class="ms-2">Comment</a>

<a href="#" class="ms-2">Edit</a>

<a href="#" class="ms-2 text-danger">Delete</a>

</div>

</div>

@endsection