@extends('layouts.app')

@section('title', 'SCM Dashboard')

@section('content')
<ul class="nav nav-tabs">
    <li class="nav-item">
        <a class="nav-link active" aria-current="page" href="#">Active</a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="#linka">Link</a>
    </li>
    <li class="nav-item nav-it">
        <a class="nav-link" href="#linkb">Link</a>
    </li>
    <li class="nav-item">
        <a class="nav-link disabled">Disabled</a>
    </li>
</ul>
@endsection

@section('scripts')
<script>
    $('.nav-it').click(function(){
        $(this).addClass('active');
    })
</script>
@endsection
