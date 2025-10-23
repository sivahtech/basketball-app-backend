@extends('admin.layouts.main')

<!-- @section('title','Users |')
@section('activeMenuId','#menu-users') -->
@section('content')
<div class="main">
    <div class="card">
        <div class="card-header align-items-center d-flex">
            <h4 class="card-title mb-0 flex-grow-1">Users List</h4>

            <div class="flex-shrink-0">
            <button type="button" onclick="window.location.href='{{url('/admin/users/add')}}'"  class="btn btn-primary">
                Add
            </button>
            </div>
        </div><!-- end card header -->

        <div class="card-body">
            <div class="live-preview">
                <div class="table-responsive table-card">
                    <table class="table align-middle noborderTable table-nowrap table-striped-columns mb-0">
                        <thead >
                            <tr>
                                <th scope="col">ID</th>
                                <th scope="col">Name</th>
                                <th scope="col">Email </th>
                                <th scope="col" style="width: 150px;">Action</th>
                            </tr>
                        </thead>
                        <tbody>

                            @forelse ($users as $user)
                            <tr>
                                <td>{{ $user->id }}</td>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td class="action-icons">
                                <div class="d-flex flex-wrap gap-2">
                                        <a href="{{ url('/admin/users/edit/' . $user->id) }}" title="Edit"  class="btn btn-sm btn-secondary icons-design"><i class="material-symbols-outlined">edit_square</i></a>
                                        
                                        <form action="{{ route('users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this form?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" title="Delete" class="btn btn-sm btn-danger icons-design"><i class="material-symbols-outlined">delete</i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4">No forms found.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div><!-- end card-body -->
    </div>
</div>
@endsection