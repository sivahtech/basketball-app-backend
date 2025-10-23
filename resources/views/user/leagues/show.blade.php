@extends('user.layouts.main')

@section('content')

{{-- Join/Draft Logic --}}
@php
    $hasJoined = $league->users->contains(auth()->id());
@endphp
<div class="main gap-0">

        {{-- League Info Card --}}

    @if (!$hasJoined && $league->users->count() < $league->team_limit)
        <form action="{{ route('user.leagues.join', $league->id) }}" method="POST" class="mb-3">
            @csrf
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-person-plus-fill me-1"></i> Join League
            </button>
        </form>

    @elseif ($hasJoined)
        <div class="alert alert-info d-flex align-items-center" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>
            You have already joined this league.
        </div>

        <!-- @if (!($league->teams->count() == $league->team_limit))
            <div class="text-warning mt-2 mb-2">
                <i class="bi bi-clock-history me-1"></i> Waiting for all teams to join before starting the draft.
            </div>
        @endif -->

    @else
        <div class="alert alert-warning d-flex align-items-center" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            This league is full.
        </div>
    @endif
    <div class="card mb-4 shadow-sm">
        <div class="card-header">
            <h3 class="mb-0">{{ $league->name }}</h3>
            <div class="menu-options">
            @if ($hasJoined)
            <a href="{{ route('user.leagues.draft.frontend', $league->id) }}" class="btn btn-success btn-sm">
                <i class="bi bi-door-open-fill me-1"></i> Go to Draft Room
            </a>

            <a href="{{ route('usermemberTeamsScores', $league->id) }}" class="btn btn-success btn-sm">
                <i class="bi bi-door-open-fill me-1"></i> Check Team Scores
            </a>

            @endif

            <a href="{{ route('userLeaderBoardbyLeague', $league->id) }}" class="btn btn-success btn-sm">
                <i class="bi bi-door-open-fill me-1"></i> Leader Board
            </a>
            
            </div>
            
            @if(auth()->check() && auth()->id() === $league->creator->id)
            <form action="{{ route('destroy.league', $league->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this form?');">
                @csrf
                @method('DELETE')
                <button type="submit" title="Delete League" class="btn btn-sm btn-danger icons-design"><i class="material-symbols-outlined">Delete </i> Delete League</button>
            </form>
            @endif
            <!-- @if ($league->teams->count() == $league->team_limit) -->
            
            <!-- @endif -->
        </div>

        <div class="card-body">

            {{-- League Details --}}
            <div class="mb-2">
                <h5 class="mb-2">League Information</h5>
                <span class="badge bg-primary me-2 py-2">Team Limit: {{ $league->team_limit }}</span>
                <span class="badge bg-success py-2">Teams Joined: {{ $league->teams->count() }}</span>
            </div>



        </div>
    </div>

    {{-- League Members --}}
    <h4 class="mb-3">League Members</h4>
    <div class="row row-cols-1 row-cols-lg-3 row-cols-md-2 g-3 row_gutter">
        @foreach($league->users as $user)
            <div class="col">
                <div class="card shadow-sm h-100">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="card-title mb-1">{{ $user->name }}</h5>
                            <span class="badge bg-secondary">Draft: {{ $user->pivot->draft_order }}</span>
                        </div>
                        <i class="bi bi-person-circle fs-3 text-muted"></i>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection