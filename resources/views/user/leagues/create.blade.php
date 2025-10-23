@extends('user.layouts.main')


@section('content')
<div class="main">
    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('user.leagues.create') }}" method="POST" class="form_fields_group d-none">
        @csrf
        <div class="form_group half">
            <label for="league_name">League Name</label>
            <input type="text" class="form_control" name="name" id="league_name" required>
        </div>

        <div class="form_group half">
            <label for="team_limit">Team Limit</label>
            <select class="form_control" name="team_limit" id="team_limit" required>
                <option value="">-- Select --</option>
                <option value="8">8 Teams</option>
                <option value="10">10 Teams</option>
                <option value="12">12 Teams</option>
            </select>
        </div>

        <div class="form_submit_end">
            <button type="submit" class="btn">Create League</button>
        </div>
    </form>


    <div class="card shadow-lg">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Create a New League</h4>
            <a href="{{ route('user.leagues.index') }}" class="btn btn-secondary btn-sm d-inline-flex align-items-center">
                <span class="material-symbols-outlined mr-1 fs-16">arrow_back</span> Back
            </a>
        </div>
        <div class="card-body">
            <form action="{{ route('user.leagues.create') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                <!-- Row 1: League Name & League Type -->
                <div class="row mx-0">
                    <div class="col-md-6 mb-3">
                        <div class="form-group">
                            <label for="league_name" class="form-label">League Name</label>
                            <input type="text" class="form-control" name="name" id="league_name" required>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="form-group">
                            <label for="league_type" class="form-label">League Type</label>
                            <select class="form-select" name="league_type" id="league_type" required>
                                <option value="">-- Select --</option>
                                <option value="single">Single-Season League</option>
                                <option value="dynasty">Dynasty League</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="form-group">
                            <label for="league_size" class="form-label">League Size</label>
                            <select class="form-select" name="team_limit" id="team_limit" required>
                                <option value="">-- Select --</option>
                                <!-- @foreach($team_sizes as $size)
                                    @if($max_teams >= $size)
                                        <option value="{{ $size }}">{{ $size }} Teams</option>
                                    @endif
                                @endforeach -->
                                <option value="8">8 Teams</option>
                                <option value="10">10 Teams</option>
                                <option value="12">12 Teams</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="form-group">
                            <label for="scoring_type" class="form-label">Scoring Type</label>
                            <select class="form-select" name="scoring_type" id="scoring_type" required>
                                <option value="">-- Select --</option>
                                <option value="total wins">Total Wins</option>
                                <option value="kenpom ranking increase"> KenPom Ranking Increase</option>
                                <option value="kenpom rating increase">KenPom Rating Increase</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="form-group">
                            <label for="draft_datetime" class="form-label">Draft Date & Time</label>
                            <input type="datetime-local" class="form-control" name="draft_datetime" id="draft_datetime" required>
                        </div>
                    </div>
                    <!-- League Logo -->
                    <div class="col-md-6 mb-3">
                        <div class="form-group">
                            <label for="league_logo" class="form-label">League Logo</label>
                            <input type="file" class="form-control" name="league_logo" id="league_logo" accept="image/*" required>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="form-group radio_grp">
                            <label for="league_type" class="form-label">Draft Type</label>
                            <label for="online" class="radio_label">Online draft <input type="radio" id="online" name="draft_type" value="online"><span class="custom_radio"></span></label>
                            <label for="auto" class="radio_label">Auto draft <input type="radio" id="auto" name="draft_type" value="auto"><span class="custom_radio"></span></label>
                            <label for="offline" class="radio_label">Offline draft <input type="radio" id="offline" name="draft_type" value="offline"><span class="custom_radio"></span></label>
                        </div>
                    </div>

                <!-- Submit Button -->
                <div class="text-end col-12">
                    <button type="submit" class="btn btn-primary">Create League</button>
                </div>
                </div>

            </form>
        </div>
    </div>

</div>

@endsection


@section('scripts')

@endsection