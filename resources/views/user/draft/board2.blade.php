@extends('user.layouts.main')
<!-- Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
@section('content')
<div class="main">
    <h2>Draft Room</h2>
    <div class="card">
        <div class="card-header">
            <h3>
                {{ $league->name }}
            </h3>

        </div>
        <div class="card-body">
            <!-- Countdown Timer UI -->
            @if($limitreached == "false")
                <div class="countdowntimer text-white text-center rounded fs-3 bg-success shadow p-2">
                    <span id="timer">00:00:00</span> left
                </div>
            @else
            <div id="status" class="text-warning mb-3"> You have reached the maximum limit of members you can pick.</div>
            @endif
            <div id="status" class="text-warning mb-3"></div>

            <form action="#" class="mt-3">
                <input type="hidden" name="league_id" id="league_id" value="{{ $league->id }}">
                <div class="row">
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label for="team"> Select Team </label>
                            <select name="teams" id="teams" multiple class="form-select">
                                <option value="">Select Team</option>
                                @foreach($players as $player)
                                <option value="{{ $player->id }}"> {{ $player->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-auto">
                        <div class="form-group">
                            <label class="w-100"> &nbsp; </label>
                            <button1 class="btn btn-primary" id="selectTeam"> Submit </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <div class="card">
        <div class="card-header align-items-center d-flex">
            <h4 class="card-title mb-0 flex-grow-1">Picked Teams</h4>
        </div><!-- end card header -->
        <div class="card-body">
            <div class="live-preview">
                <div class="table-responsive table-card">
                    <table class="table align-middle noborderTable table-nowrap table-striped-columns mb-0">
                        <thead >
                            <tr>
                                <!-- <th scope="col">User Name</th> -->
                                <th scope="col">Sr No.</th>
                                <th scope="col">Team Name</th>
                                <th scope="col" style="width: 150px;">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $i=1; ?> 
                            @foreach($selectedPlayers as $player)
                            <tr>
                                <!-- <td>John Doe</td> -->
                                <td> {{ $i }} </td>
                                <td>{{ $player->name }} </td>
                                <td class="action-icons">
                                    <span class="badge badge-success">Picked</span>
                                </td>
                            </tr>
                            <?php $i++; ?>
                            @endforeach
                            <!-- <tr>
                                <td colspan="4">No forms found.</td>
                            </tr> -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div><!-- end card-body -->
    </div>
</div>
@endsection
@section('scripts')

<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    $(document).ready(function() {
        $('#teams').select2();  
        
        let totalSeconds = 30; // 10 minutes

        let countdown = setInterval(function() {
            totalSeconds--;

            $('.countdowntimer').text(formatTime(totalSeconds));

            // Update background color based on time left
            let $timerDiv = $('.countdowntimer');
            if (totalSeconds <= 60) {
                $timerDiv.removeClass('bg-success bg-warning').addClass('bg-danger');
            } else if (totalSeconds <= 5 * 60) {
                $timerDiv.removeClass('bg-success bg-danger').addClass('bg-warning');
            } else {
                $timerDiv.removeClass('bg-warning bg-danger').addClass('bg-success');
            }

            // When time is up
            if (totalSeconds <= 0) {
                clearInterval(countdown);
                $timerDiv.removeClass('bg-warning bg-success').addClass('bg-danger').text("Time's up!");
            }
        }, 1000);
    });

    $('#selectTeam').on('click', function(e)
    {
        if ($(this).is(':disabled')) {
            e.preventDefault();
            return false; // stop execution
        }
        
        // e.preventDefault();

        var league_id = $('#league_id').val();

        var team=$('#teams').val();

        console.log(team);
        $.ajax({
            url: "{{ route('user.leagues.draft.pick') }}",
            type: "POST",
            data: { 'league_id': league_id , 'team_id' : team },
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            success: function (response) {
                if (response.status === 'success') {
                    $('#status').html('Team Selected successfully');
                     location.reload();

                }
                else if(response.status === 'error')
                {
                    $('#status').html(response.message);
                    $('.countdowntimer').hide();

                }
            },
            error: function (xhr) {

                $('#loadingimg').hide();
                $('#submit').prop('disabled', false);
                console.log(xhr);
                if (xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;
                    
                    $.each(errors, function (key, value) {
                        let field = $('[name="' + key + '"]');
                        field.addClass('is-invalid');
                        field.after('<span class="invalid-feedback d-block"><strong>' + value[0] + '</strong></span>');
                    });
                } else {
                    console.log('An error occurred. Please try again.');
                }
            }
        });
    });
    
    function formatTime(seconds) {
        let hrs = String(Math.floor(seconds / 3600)).padStart(2, '0');
        let mins = String(Math.floor((seconds % 3600) / 60)).padStart(2, '0');
        let secs = String(seconds % 60).padStart(2, '0');
        return `${hrs}:${mins}:${secs}`;
    }
</script>
@endsection