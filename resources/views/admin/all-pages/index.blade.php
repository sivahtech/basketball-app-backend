@extends('admin.layouts.main')
@section('content')
<div class="main">
    <h3>View Pages</h3>
    <div class="card">
        <div class="card-header align-items-center d-flex">
            <h4 class="card-title mb-0 flex-grow-1">Pages List</h4>
            <div class="flex-shrink-0">
                <button type="button" onclick="window.location.href='{{route('create.page')}}'" class="btn btn-primary">
                Add
                </button>
            </div>
        </div>
        <!-- end card header -->
        <div class="card-body">
            <div class="live-preview">
                <div class="table-responsive table-card">
                    <table class="table align-middle noborderTable table-nowrap table-striped-columns mb-0">
                        <thead>
                            <tr>
                                <th scope="col">Page Title</th>
                                <th scope="col">Type </th>
                                <th scope="col" style="width: 150px;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php //print_r($Policy); die(); ?>
                            @foreach($Policy as $value)
                            <tr>
                                <td>{{ $value->title }}</td>
                                <td>{{ $value->type }}</td>
                                <td class="action-icons">
                                    <div class="d-flex flex-wrap gap-2">
                                        <a href="{{ route('view.page', $value->id) }}" title="View"  class="btn btn-sm btn-secondary icons-design"><span class="material-symbols-outlined">visibility</span></a>    
                                        <a href="{{ route('update.page', $value->id) }}" title="Edit" class="btn btn-sm btn-secondary icons-design">
                                            <i class="material-symbols-outlined">edit_square</i>
                                        </a>
                                        <form action="{{ route('delete.page', $value->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this form?');">
                                        @csrf                          
                                            <input type="hidden" name="_method" value="DELETE">                                            
                                            <button type="submit" title="Delete" class="btn btn-sm btn-danger icons-design"><i class="material-symbols-outlined">delete</i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <!-- end card-body -->
    </div>
</div>
@endsection