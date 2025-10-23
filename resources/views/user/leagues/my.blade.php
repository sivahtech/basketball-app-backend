@extends('user.layouts.main')

@section('content')
<div class="main">
    <div class="toppanel">
        <h2>My Leagues</h2>
    </div>

    @if($leagues->isEmpty())
        <div class="alert alert-warning">You haven’t joined any leagues yet.</div>
    @else
        <div class="mainwrapper d-flex flex-wrap gap-3">
            @foreach($leagues as $league)
            @php
                $teamCount = $league->teams->count();
                $teamLimit = $league->team_limit;
                $percentageJoined = ($teamCount / $teamLimit) * 100;
                $nextPick = $league->draftPicks->whereNull('player_id')->first();
            @endphp

            <div class="col-md-4 col-lg-3 float-start">
                <div class="card shadow h-100">
                    <a href="{{ route('user.leagues.show', $league->id) }}" class="leaguelink_overlay"></a>
                    @if($league->image != "")
                        <div class="league_img"><img src="{{ asset('/'.$league->image) }}" alt="League Image" class="card-img-top"></div>
                    @endif

                    <div class="card-body">
                        <h5 class="card-title mb-2">
                            <a href="{{ route('user.leagues.show', $league->id) }}" class="text-light hoverline">
                                {{ $league->name }}
                            </a>
                        </h5>

                        <p class="mb-1"><strong>Teams:</strong> {{ $teamCount }} / {{ $teamLimit }}</p>

                        <!-- {{-- Picks Section --}}
                        @if($league->myPicks->isNotEmpty())
                            <h6 class="mt-2">Your Picks:</h6>
                            <ul class="list-group my-2 pub">
                                @foreach($league->myPicks as $pick)
                                    <li class="list-group-item py-1">
                                        {{ $pick->player->name }} ({{ $pick->player->position }})
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <p class="text-muted">You haven’t picked any players yet.</p>
                        @endif

                        {{-- Draft Status --}}
                        @if($nextPick)
                            <p class="mb-2">
                                <strong>Next Pick:</strong> #{{ $nextPick->pick_number }}
                                by {{ $nextPick->team->user->name ?? 'N/A' }}
                            </p>
                        @endif

                        {{-- Draft Room Button --}}
                        @if($teamCount == $teamLimit)
                            <a href="{{ route('user.leagues.draft.start', $league->id) }}" class="card_footer_link">
                                Enter Draft Room
                            </a>
                        @else
                            <span class="badge bg-warning bdg_top">Waiting for more teams to join</span>
                        @endif -->
                    </div>

                    <div class="card-footer fw-semibold text-center 
                        @if($teamCount == $teamLimit) bg-success text-white 
                        @elseif($percentageJoined >= 80) bg-warning text-dark 
                        @else bg-light text-dark @endif">
                        @if($teamCount == $teamLimit)
                            League Ready for Draft
                        @elseif($percentageJoined >= 80)
                            Almost Full (80%+)
                        @else
                            Spots Available
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
            <div style="clear: both;"></div>
        </div>
    @endif
</div>
@endsection

@section('scripts')
<!-- Optional JS can go here -->
@endsection
