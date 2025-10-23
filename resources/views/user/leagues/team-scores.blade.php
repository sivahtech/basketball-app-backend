@extends('user.layouts.main')
@section('content')
<div class="main">
<h2>Teams Scores Board</h2>
<div class="card">
        <div class="card-header align-items-center d-flex">
            <h4 class="card-title mb-0 flex-grow-1">Selected Teams standings </h4>
        </div><!-- end card header -->
        <div class="card-body">
            <div class="live-preview">
                <div class="table-responsive table-card">
                    <table class="table align-middle noborderTable table-nowrap table-striped-columns mb-0">
                        <thead >
                            <tr>
                                <!-- <th scope="col">User Name</th> -->
                                <th scope="col">Team No.</th>
                                <th scope="col">User Name</th>
                                <th scope="col">Win</th>
                                <th scope="col">Lose</th>
                                <th scope="col">Position</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $i=1; ?> 
                            @foreach($allScoresTeams as $data)
                            <tr>
                                <!-- <td>John Doe</td> -->
                                <td> {{ $i }} </td>
                                <td>{{ $data->name }} </td>
                                <td>{{ $data->win ?? 0 }} </td>
                                <td>{{ $data->lose ?? 0 }} </td>
                                <td>{{ $data->position ?? 0 }} </td>
                                
                            </tr>
                            <?php $i++; ?>
                            @endforeach
                            <!-- <tr>
                                <td colspan="4">No forms found.</td>
                            </tr> -->
                        </tbody>
                    </table>
                </div>
                <div>
                    {{ $allScoresTeams->links() }}
                </div>
            </div>
        </div><!-- end card-body -->
    </div>
</div>
@endsection