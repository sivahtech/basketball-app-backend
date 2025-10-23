@extends('user.layouts.main')
@section('content')
<div class="main">
<h2>Leader Board</h2>
<div class="card">
        <div class="card-header align-items-center d-flex">
            <h4 class="card-title mb-0 flex-grow-1">Ranking </h4>
        </div><!-- end card header -->
        <div class="card-body">
            <div class="live-preview">
                <div class="table-responsive table-card">
                    <table class="table align-middle noborderTable table-nowrap table-striped-columns mb-0">
                        <thead >
                            <tr>
                                <!-- <th scope="col">User Name</th> -->
                                <th scope="col">Rank No.</th>
                                <th scope="col">User Name</th>
                                <th scope="col">Total Scores</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $i=1; ?> 
                            @foreach($team as $user)
                            <tr>
                                <!-- <td>John Doe</td> -->
                                <td> {{ $i }} </td>
                                <td>{{ $user->name }} </td>
                                <td>{{ $user->total_scores ?? 0 }} </td>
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