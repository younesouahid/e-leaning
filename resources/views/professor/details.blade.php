@extends('frontend2.master')

@section('content')
<meta name="csrf-token" content="{{ csrf_token() }}">

<style>
    /* Table styling */
    table {
        width: 90%;
        margin: 20px auto 30px auto;
        border-collapse: collapse;
        background: #fff;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    thead {
        background-color: #C0C0C0; /* main theme color */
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
        background-color: #f9f0ff; /* soft hover shade */
    }

    .buttons {
        display: flex;
        gap: 10px;
    }

    /* Edit button */
    .buttons a.edit {
        background: #F4A261;
        color: #fff;
        padding: 6px 14px;
        border-radius: 6px;
        font-size: 13px;
        text-decoration: none;
        transition: 0.2s;
    }

    .buttons a.edit:hover {
        background: #E76F51;
    }

    /* Delete button */
    .buttons button.delete {
        background: #FF6F91;
        color: #fff;
        padding: 6px 14px;
        border-radius: 6px;
        font-size: 13px;
        border: none;
        cursor: pointer;
        transition: 0.2s;
    }

    .buttons button.delete:hover {
        background: #E94E77;
    }

    /* Pagination */
    .pagination {
        margin-top: 20px;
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
        color: #fff;
        border: none;
        border-radius: 0 25px 25px 0;
        cursor: pointer;
        transition: 0.3s;
    }

    .search-container button:hover {
        background-color: #B56FFF;
    }
</style>

<!-- Search Form -->
<div class="search-container">
    <form method="GET" action="{{ route('professor.index') }}">
        <input type="search" name="search" placeholder="Search professors..."
               value="{{ request('search') }}">
        <button type="submit">Search</button>
    </form>
</div>

<!-- Professors Table -->
<table>
    <thead>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Role</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($professors as $professor)
        <tr>
            <td>{{ $professor->name }}</td>
            <td>{{ $professor->email }}</td>
            <td>{{ $professor->getRoleNames()[0] }}</td>
            <td>
                <div class="buttons">
                    <a href="{{ route('professor.edit', $professor->id) }}" class="edit">Edit</a>
                    <button type="button" class="delete" data-id="{{ $professor->id }}">Delete</button>
                </div>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<!-- Pagination -->
<div class="d-flex justify-content-center mt-4">
    {{ $professors->links('pagination::bootstrap-5') }}
</div>

<!-- jQuery & Delete Script -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).on('click', '.delete', function(e) {
    e.preventDefault();
    if(!confirm("Are you sure you want to delete this professor?")) return;

    let button = $(this);
    let professorId = button.data('id');

    $.ajax({
        url: '/professor/' + professorId,
        type: 'DELETE',
        data: {
            _token: $('meta[name="csrf-token"]').attr('content')
        },
        success: function(response) {
            button.closest('tr').fadeOut(500, function() {
                $(this).remove();
            });
        },
        error: function(xhr) {
            alert("Failed to delete professor. Please try again.");
            console.error(xhr.responseText);
        }
    });
});
</script>

@endsection
