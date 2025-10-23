@extends('admin.layouts.main')

@section('content')
<div class="main">
    <h2>My Leagues</h2>

    @if($leagues->isEmpty())
        <div class="alert alert-warning">You haven’t joined any leagues yet.</div>
    @else
        <div class="row my_leagues">
            @foreach($leagues as $league)
                <div class="col-md-4">
                    <div class="card mb-4 shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title">{{ $league->name }}</h5>
                            <p><strong>Teams:</strong> {{ $league->teams->count() }} / {{ $league->team_limit }}</p>
                            @if($league->myPicks->isNotEmpty())
                                <div class="mt-3">
                                    <h6>Your Picks:</h6>
                                    <ul class="list-group my-2">
                                        @foreach($league->myPicks as $pick)
                                            <li class="list-group-item py-1">
                                                {{ $pick->player->name }} ({{ $pick->player->position }})
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            @else
                                <p class="text-muted">You haven’t picked any players yet.</p>
                            @endif
                            {{-- Draft Status --}}
                            @php
                                $nextPick = $league->draftPicks->whereNull('player_id')->first();
                            @endphp

                            @if($nextPick)
                                <p class="mb-2">
                                    <strong>Next Pick:</strong> #{{ $nextPick->pick_number }}
                                    by {{ $nextPick->team->user->name ?? 'N/A' }}
                                </p>
                            @endif

                            {{-- Show Draft Room Button only when league is full --}}
                            @if($league->teams->count() == $league->team_limit)
                                <a href="{{ route('user.leagues.draft.start', $league->id) }}" class="btn btn-sm btn-primary">
                                    Enter Draft Room
                                </a>
                            @else
                                <span class="badge bg-warning top_rt">Waiting for more teams to join</span>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection

@section('scripts')
<!-- Optional JS can go here -->
@endsection
