@extends('admin.layouts.main')

@section('content')
<div class="container">
    <h1 class="mb-4">League Standings</h1>

    @if($standings->isEmpty())
        <div class="alert alert-warning">
            No games have been played yet.
        </div>
    @else
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>Rank</th>
                    <th>Team</th>
                    <th>Wins</th>
                    <th>Losses</th>
                    <th>Win %</th>
                </tr>
            </thead>
            <tbody>
                @php $rank = 1; @endphp
                @foreach ($standings as $teamName => $record)
                    <tr>
                        <td>{{ $rank++ }}</td>
                        <td>{{ $teamName }}</td>
                        <td>{{ $record['wins'] }}</td>
                        <td>{{ $record['losses'] }}</td>
                        <td>
                            @php
                                $totalGames = $record['wins'] + $record['losses'];
                                $winPercentage = $totalGames > 0 
                                    ? round(($record['wins'] / $totalGames) * 100, 1) 
                                    : 0;
                            @endphp
                            {{ $winPercentage }}%
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection

@section('scripts')
<!-- Optional JS can go here -->
@endsection