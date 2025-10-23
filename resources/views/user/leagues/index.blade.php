@extends('user.layouts.main')

@section('content')
<div class="main">

    <div class="toppanel">
        <h2>All Public Leagues</h2>

        <a href="{{ route('user.leagues.create') }}" class="btn btn-primary">Create League</a>
    </div>
    @if($leagues->isEmpty())
    <div class="alert alert-warning">No leagues have been created yet.</div>
    @else
    <div class="mainwrapper d-flex flex-wrap gap-3">
        @foreach($leagues as $league)
        @php
        $joined = $league->users->contains(auth()->id());
        $teamCount = $league->teams_count;
        $teamLimit = $league->team_limit;
        $percentageJoined = ($teamCount / $teamLimit) * 100;
        @endphp

        <div class="col-md-4 col-lg-3 float-start">
            <div class="card shadow h-100">
                <a href="{{ route('user.leagues.show', $league->id) }}" class="leaguelink_overlay"></a>
                @if($league->image != "")
                <div class="league_img"><img src="{{asset('/'.$league->image)}}" alt="Profile Image" class="card-img-top"></div>
                @endif
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-1">
                        <h5 class="card-title mb-0">
                            @if($joined)
                            <a href="{{ route('user.leagues.show', $league->id) }}" class="text-white hoverline">
                                @endif
                                <span>{{ $league->name }}</span>
                                @if($joined)
                            </a>
                            @endif
                        </h5>
                    </div>

                    <p class="mb-0">Teams: {{ $teamCount }} / {{ $teamLimit }}</p>
                    <!-- @if($league->myPicks->isNotEmpty())
                    <p class="text-success">You picked {{ $league->myPicks->count() }} player(s)</p>
                    <h6 class="mt-2">Your Picks:</h6>
                    <ul class="list-group my-2 pub">
                        @foreach($league->myPicks as $pick)
                        <li class="list-group-item py-1">{{ $pick->player->name }} ({{ $pick->player->position }})</li>
                        @endforeach
                    </ul>
                    @endif

                    @if(!$joined && $teamCount < $teamLimit)
                        <form action="{{ route('user.leagues.join', $league->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="card_footer_link">Join League</button>
                        </form>
                    @endif -->
                </div>
                @if(!($joined))
                <div class="card-footer fw-semibold text-center @if($teamCount == $teamLimit) bg-danger text-white @elseif($percentageJoined >= 80) bg-warning text-dark @else bg-light text-dark @endif ">
                    @if($teamCount == $teamLimit)
                    League Full
                    @elseif($percentageJoined >= 80)
                    80% Full
                    @else
                    Spots Available
                    @endif
                </div>
                @else
                <div class="card-footer fw-semibold text-center bg-success text-white ">
                    <a href="{{ route('user.leagues.show', $league->id) }}" class="text-white hoverline">
                        Already Joined
                    </a>
                </div>
                @endif

            </div>
        </div>
        @endforeach
        <div style="clear: both;"></div>
    </div>
    @endif
</div>
@endsection