@extends('admin.layouts.main')

@section('content')
<div class="main">
    <div class="view_league">
    @if(session('success'))
        <div class="alert alert-success mt-2">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger mt-2">{{ session('error') }}</div>
    @endif

    @php
        $hasJoined = $league->users->contains(auth()->id());
    @endphp

    <div class="card mb-4 shadow-sm">
        <div class="card-header">
            <h3 class="mb-0">{{ $league->name }}</h3>

            <div class="menu-options">
                <a href="{{ route('userLeaderBoardbyLeague', $league->id) }}" class="btn btn-success btn-sm">
                    <i class="bi bi-door-open-fill me-1"></i> Leader Board
                </a>

                <a href="{{ route('admin.leagues.teams', $league->id) }}" class="btn btn-success btn-sm">
                    <i class="bi bi-door-open-fill me-1"></i> Manage Members
                </a>
            </div>
            <form action="{{ route('destroy.league', $league->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this form?');">
                @csrf
                @method('DELETE')
                <button type="submit" title="Delete League" class="btn btn-sm btn-danger icons-design"><i class="material-symbols-outlined">Delete </i> Delete League</button>
            </form>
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

    <h4 class="mt-4">Members</h4>
    <ul class="list-group">
        @foreach($league->users as $user)
            <li class="list-group-item d-flex justify-content-between align-items-center">
                {{ $user->name }}
                <span class="badge bg-secondary">Draft: {{ $user->pivot->draft_order }}</span>
            </li>
        @endforeach
    </ul>
</div>
</div>
@endsection
