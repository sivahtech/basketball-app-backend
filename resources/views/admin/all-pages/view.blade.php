@extends('admin.layouts.main')
@section('content')
<div class="main">
    <div class="card">
        <div class="card-header">
            <h4 class="card-title mb-0 fs-4">{{ $page->title }}</h4>
        </div>
        <div class="card-body card_form">
            {!! $page->description !!}
        </div>
    </div>
</div>
@endsection
