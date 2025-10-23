@extends('admin.layouts.main')

@section('content')
<div class="main">
    <h2>Leagues You Created</h2>

    @if($leagues->isEmpty())
        <div class="alert alert-info">You haven’t created any leagues yet.</div>
    @else
        <div class="row created_leagues">
            @foreach($leagues as $league)
                <div class="col-md-4">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title">{{ $league->name }}</h5>
                            <p>Teams Joined: {{ $league->teams_count }} / {{ $league->team_limit }}</p>

                            <a href="{{ route('user.leagues.show', $league->id) }}" class="btn btn-outline-primary btn-sm">
                                View League
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
