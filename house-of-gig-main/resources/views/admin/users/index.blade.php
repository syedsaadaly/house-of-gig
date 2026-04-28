@extends('admin.layouts.app')
@section('content')

@include('admin.layouts.partials.topbar')

<div class="card mb-3">
    <div class="card-body">
        <div class="row flex-between-center">
            <div class="col-md">
                <h5 class="mb-2 mb-md-0">Users List</h5>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">

        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        <div class="table-responsive">
            <table class="table table-bordered table-striped" id="usersTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        {{-- <th>Status</th> --}}
                        <th>Created At</th>
                        <th width="120">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($users as $user)

                    <tr>
                        <td>{{ $loop->iteration}}</td>

                        <td>{{ $user->name ?? '-' }}</td>

                        <td>{{ $user->email ?? '-' }}</td>

                        <td>
                            @foreach($user->roles as $role)
                                <span class="badge bg-primary">{{ $role->name ?? 'User' }}</span>
                            @endforeach
                        </td>

                        {{-- <td>
                            @if($user->email_verified_at)
                                <span class="badge bg-success">Verified</span>
                            @else
                                <span class="badge bg-warning">Unverified</span>
                            @endif
                        </td> --}}

                        <td>{{ $user->created_at->format('d M Y') }}</td>

                        <td>
                            <form action="{{ route('admin.users.destroy',$user->id) }}"
                                  method="POST">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="btn btn-danger btn-sm delete-btn">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>

                    @empty
                    <tr>
                        <td colspan="7" class="text-center">No users found</td>
                    </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

    </div>
</div>

@endsection


@push('custom-script')

<style>

.dataTables_wrapper .dataTables_paginate .paginate_button{
    background: none !important;
    border: none !important;
    box-shadow: none !important;
}

.dataTables_wrapper .dataTables_paginate .paginate_button.current{
    background: none !important;
    color: #000 !important;
}

</style>

<script>

$(document).ready(function(){

    $('#usersTable').DataTable({

        pageLength:10,

        pagingType:"simple_numbers",

        lengthMenu:[[10,25,50,100,-1],[10,25,50,100,"All"]],

        responsive:true,

        dom:'<"row"<"col-md-6"l><"col-md-6 text-end"f>>rt<"row"<"col-md-5"i><"col-md-7 text-end"p>>',

        language:{
            search:"",
            searchPlaceholder:"Search users..."
        },

        order:[[0,"asc"]],

        columnDefs:[
            {orderable:false,targets:[5]},
            {searchable:false,targets:[0,3,4,5]},
            {className:"text-center",targets:[0,3,4,5]}
        ]

    });



    $(document).on('click','.delete-btn',function(e){

        e.preventDefault();

        let form=$(this).closest('form');

        Swal.fire({

            title:'Are you sure?',
            text:"You won't be able to revert this!",

            icon:'warning',

            showCancelButton:true,

            confirmButtonColor:'#d33',

            cancelButtonColor:'#3085d6',

            confirmButtonText:'Yes, delete it!'

        }).then((result)=>{

            if(result.isConfirmed){
                form.submit();
            }

        });

    });

});

</script>

@endpush
