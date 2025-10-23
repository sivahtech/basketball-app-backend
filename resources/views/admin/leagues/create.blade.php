@extends('admin.layouts.main')


@section('content')
<div class="main">
    <h2>Create a League</h2>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    

    <form action="{{ route('user.leagues.create') }}" method="POST" class="form_fields_group">
        @csrf
        <div class="form_group half">
            <label for="leaguename">League Name</label>
            <input type="text" class="form_control" name="name" id="leaguename" required>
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

        <div class="form_group half">
            <label for="team_limit">Team Limit</label>
            <select class="form_control" name="team_limit" id="team_limit" required>
                <option value="">-- Select --</option>
                <option value="8">8 Teams</option>
                <option value="10">10 Teams</option>
                <option value="12">12 Teams</option>
            </select>
        </div>

        <div class="form_submit_end"><button type="submit" class="btn">Create League</button></div>
    </form>
</div>

@endsection


@section('scripts')

@endsection