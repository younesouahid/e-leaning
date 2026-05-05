@extends('frontend2.master')

@section('content')
<meta name="csrf-token" content="{{ csrf_token() }}">

<style>
    table {
        width: 90%;
        margin: 15px auto;
        border-collapse: collapse;
        background: #fff;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    thead {
        background-color: #C0C0C0; /* theme color */
        color: white;
    }

    thead th {
        padding: 14px;
        text-align: left;
        font-size: 15px;
        letter-spacing: 0.5px;
    }

    tbody td {
        padding: 12px 14px;
        border-bottom: 1px solid #eee;
        font-size: 14px;
        color: #444;
    }

    tbody tr:hover {
        background-color: #f9f0ff;
    }

    .buttons {
        display: flex;
        gap: 10px;
    }

    .buttons .accept {
        background: #77ba87;
        color: #fff;
        padding: 6px 14px;
        border-radius: 6px;
        font-size: 13px;
        border: none;
        cursor: pointer;
        transition: 0.2s;
    }
    .buttons .accept:hover {
        background: #218838;
    }

    .buttons .reject {
        background: #FF6F91;
        color: #fff;
        padding: 6px 14px;
        border-radius: 6px;
        font-size: 13px;
        border: none;
        cursor: pointer;
        transition: 0.2s;
    }
    .buttons .reject:hover {
        background: #c82333;
    }

    /* Pagination */
    .pagination {
        margin-top: 0;
    }
    .pagination .page-link {
        color: #D689FF;
        border-radius: 8px;
        margin: 0 3px;
        border: 1px solid #D689FF;
        transition: all 0.3s ease;
    }
    .pagination .page-link:hover {
        background-color: #D689FF;
        color: #fff;
    }
    .pagination .active .page-link {
        background-color: #D689FF;
        border-color: #D689FF;
        color: #fff;
        font-weight: bold;
    }
    .pagination .disabled .page-link {
        color: #ccc;
        border-color: #ddd;
    }

    /* Search bar */
    .search-container {
        width: 90%;
        margin: 20px auto;
        display: flex;
        justify-content: flex-end;
    }
    .search-container input[type="search"] {
        padding: 6px 12px;
        border-radius: 25px 0 0 25px;
        border: 1px solid #D689FF;
        width: 250px;
        outline: none;
    }
    .search-container button {
        padding: 6px 12px;
        background-color: #D689FF;
        color: white;
        border-radius: 0 25px 25px 0;
        border: none;
        cursor: pointer;
        transition: 0.3s;
    }
    .search-container button:hover {
        background-color: #B56FFF;
    }
</style>

<!-- Search Form -->
<div class="search-container">
    <form method="GET" action="{{ route('request.index') }}" class="d-flex">
        <input type="search" name="search" placeholder="Search requests..." value="{{ request('search') }}">
        <button type="submit">Search</button>
    </form>
</div>

<table>
    <thead>
        <tr>
            <th>Student</th>
            <th>Module</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($module_requests as $request)
            @if(Auth::user()->hasRole('admin') || $request->module->professor->id === Auth::id())
                @if($request->status != 'accepted')
                    <tr>
                        <td>{{ $request->student->name }} </td>
                        <td>{{ $request->module->name }}</td>
                        <td>
                            <div class="buttons">
                                <button type="button" class="accept" data-id="{{ $request->id }}">Accept</button>
                                <button type="button" class="reject" data-id="{{ $request->id }}">Refuse</button>
                            </div>
                        </td>
                    </tr>
                @endif
            @endif
        @endforeach
    </tbody>
</table>

<div class="d-flex justify-content-center mt-4">
    {{ $module_requests->links('pagination::bootstrap-5') }}
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).on('click', '.accept, .reject', function(e) {
    e.preventDefault();

    let button = $(this);
    let requestId = button.data('id');
    let action = button.hasClass('accept') ? 'accept' : 'reject';
    let url = '/request/' + requestId;

    $.ajax({
        url: url,
        type: action === 'accept' ? 'PUT' : 'DELETE',
        data: {
            _token: $('meta[name="csrf-token"]').attr('content'),
            status: action === 'accept' ? 'accepted' : 'rejected'
        },
        success: function(response) {
            button.closest('tr').fadeOut(500, function() {
                $(this).remove();
            });
        },
        error: function(xhr) {
            alert("Something went wrong!");
            console.error(xhr.responseText);
        }
    });
});
</script>

@endsection
