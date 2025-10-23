@extends('admin.layouts.main')

@section('content')
<div class="main">
    <div class="toppanel">
        <h2>All Public Leagues</h2>
    </div>

    @if($leagues->isEmpty())
        <div class="alert alert-warning">No leagues have been created yet.</div>
    @else
        <div class="mainwrapper d-flex flex-wrap gap-3">
            @foreach($leagues as $league)
            @php
                $teamCount = $league->teams_count;
                $teamLimit = $league->team_limit;
                $percentageJoined = ($teamCount / $teamLimit) * 100;
            @endphp

            <div class="col-md-4 col-lg-3 float-start">
                <div class="card shadow h-100">
                    <a href="{{ route('admin.leagues.show', ['id' => $league->id]) }}" class="leaguelink_overlay"></a>
                    @if($league->image != "")
                        <div class="league_img"><img src="{{ asset('/'.$league->image) }}" alt="League Image" class="card-img-top"></div>
                    @endif
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-1">
                            <h5 class="card-title mb-0">
                                <a href="{{ route('admin.leagues.teams', ['id' => $league->id]) }}" class="text-white hoverline">
                                    {{ $league->name }}
                                </a>
                            </h5>
                        </div>

                        <p class="mb-0">Teams: {{ $teamCount }} / {{ $teamLimit }}</p>

                        @if($league->myPicks->isNotEmpty())
                            <p class="text-success">You picked {{ $league->myPicks->count() }} player(s)</p>
                            <h6 class="mt-2">Your Picks:</h6>
                            <ul class="list-group my-2 pub">
                                @foreach($league->myPicks as $pick)
                                    <li class="list-group-item py-1">{{ $pick->player->name }} ({{ $pick->player->position }})</li>
                                @endforeach
                            </ul>
                        @endif
                    </div>

                    <div class="card-footer fw-semibold text-center 
                        @if($teamCount == $teamLimit) bg-danger text-white 
                        @elseif($percentageJoined >= 80) bg-warning text-dark 
                        @else bg-light text-dark @endif">
                        @if($teamCount == $teamLimit)
                            League Full
                        @elseif($percentageJoined >= 80)
                            80% Full
                        @else
                            Spots Available
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
