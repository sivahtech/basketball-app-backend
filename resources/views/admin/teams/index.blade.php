@extends('admin.layouts.main')
<!-- @section('title','Users |')
    @section('activeMenuId','#menu-users') -->
@section('content')
<div class="main">
    <div class="card">
        <div class="card-header align-items-center d-flex">
            <h4 class="card-title mb-0 flex-grow-1">Members List</h4>
            <h2>{{ $league->name }}</h2>
        </div>
        <!-- end card header -->
        <div class="card-body">
            <div class="live-preview">
                <div class="table-responsive table-card">
                    <table class="table align-middle noborderTable table-nowrap table-striped-columns mb-0">
                        <thead >
                            <tr>
                                <th scope="col">Member Name</th>
                                <th scope="col" style="width: 150px;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($league->teams as $team)
                            <tr>
                                <td>{{ $team->name }}</td>
                                <td class="action-icons">
                                    <div class="d-flex flex-wrap gap-2">
                                        <!-- <a href="{{ url('/admin/users/edit/' . $team->id) }}" title="Edit"  class="btn btn-sm btn-secondary icons-design"><i class="fa fa-edit"></i></a> -->
                                        <form action="{{ route('admin.leagues.teams.destroy', ['id' =>  $team->id, 'leagueID' => $league->id ]) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this form?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" title="Delete" class="btn btn-sm btn-danger icons-design"><i class="material-symbols-outlined">delete</i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4">No members found.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <!-- end card-body -->
    </div>
    <!-- end card -->
</div>
@endsection