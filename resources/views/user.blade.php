@extends('layouts.user_template')

@section('content')

<div class="container p-5">
<div class="table-responsive">
        <table class="table table-bordered table-hover">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>

                @foreach($user as $users)
                <tr>
                    <td>{{ $users->id }}</td>
                    <td>{{ $users->name }}</td>
                    <td>{{ $users->email }}</td>
                    
                    <td>
                        <!-- Insert Edit Button -->
                         <button type="button" class="btn btn-primary btn-sm">
                            Edit
                        </button>

                        <!-- Delete Button -->
                        <button type="button" class="btn btn-danger btn-sm">
                            Delete
                        </button>

                    </td>
                    
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@endsection