@extends('user.layouts.main')

@section('content')
<div class="main">
    <h2>{{ $league->name }} - Draft Room</h2>

    {{-- TURN NOTIFICATION --}}
    @if($myTurn)
        <div class="alert alert-info" id="turn-alert">
            Your turn! Pick #{{ $nextPick->pick_number }} - Team: {{ $nextPick->team->name }}
            <br>
            <strong id="countdown">Time Left: 30s</strong>
        </div>
    @endif

    {{-- DRAFT PROGRESS --}}
    @php
        $totalPicks = $draftPicks->count();
        $completed = $draftPicks->whereNotNull('player_id')->count();
        $currentRound = ceil(($completed + 1) / $league->teams->count());
    @endphp

    <div class="progress_group">
        <div class="progress">
            <div class="progress-bar bg-success" role="progressbar" style="width: {{ ($completed / $totalPicks) * 100 }}%" aria-valuenow="{{ $completed }}" aria-valuemin="0" aria-valuemax="{{ $totalPicks }}">
                {{ $completed }} / {{ $totalPicks }} picks complete
            </div>
        </div>
        <p class="">Current Round: <strong>{{ $currentRound }}</strong></p>
    </div>

    {{-- PICK FORM --}}
    @if($myTurn)
        <form id="pick-form" method="POST" action="{{ route('user.leagues.draft.pick', $nextPick->id) }}">
            @csrf
            <div class="form-group">
                <label for="player_id">Select Player:</label>
                <select class="form-control" name="player_id" id="player_id" required>
                    @foreach($availablePlayers as $player)
                        <option value="{{ $player->id }}">{{ $player->name }} ({{ $player->position }})</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn btn-success" id="make-pick-button">Make Pick</button>
        </form>
    @endif


    <div class="your_draft_players">
        <h4>Your Drafted Players</h4>
        @php
            $myPicks = $draftPicks->where('team.user_id', auth()->id())->whereNotNull('player');
        @endphp
        @if($myPicks->isEmpty())
            <p class="text-muted">You haven’t picked any players yet.</p>
        @else
            <ul class="list-group">
                @foreach($myPicks as $pick)
                    <li class="list-group-item">{{ $pick->player->name }} ({{ $pick->player->position }})</li>
                @endforeach
            </ul>
        @endif
    </div>

    {{-- DRAFT TABLE --}}
    <div class="draft_picks">
        <h4>Draft Picks</h4>
        <div class="table-responsive">
            <table class="table table-bordered table-striped mt-3">
                <thead class="thead-dark">
                    <tr>
                        <th>Pick #</th>
                        <th>Round</th>
                        <th>Team</th>
                        <th>Player</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($draftPicks as $pick)
                        <tr
                            @if($pick->id == optional($nextPick)->id)
                                class="table-primary"
                            @elseif($pick->team->user_id === auth()->id())
                                class="table-success"
                            @endif
                        >
                            <td>{{ $pick->pick_number }}</td>
                            <td>{{ ceil($pick->pick_number / $league->teams->count()) }}</td>
                            <td>{{ $pick->team->user->name ?? 'N/A' }}</td>
                            <td>{{ $pick->player->name ?? '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@section('scripts')
@if($myTurn)
<script>
    document.addEventListener("DOMContentLoaded", function () {
        let timer = 30;
        const countdownEl = document.getElementById('countdown');
        const pickForm = document.getElementById('pick-form');

        const interval = setInterval(() => {
            timer--;
            countdownEl.innerText = 'Time Left: ' + timer + 's';

            if (timer <= 0) {
                clearInterval(interval);
                countdownEl.innerText = 'Auto-picking...';

                // Auto-submit the pick form
                pickForm.submit();
            }
        }, 1000);
    });
</script>
@endif
@endsection
