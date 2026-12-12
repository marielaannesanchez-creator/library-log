@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Borrowing Log</h2>
    <a href="{{ route('borrowings.create') }}" class="btn btn-primary">Borrow a Book</a>
</div>

<table class="table table-bordered table-striped bg-white">
    <thead>
        <tr>
            <th>Book</th>
            <th>Borrower</th>
            <th>ID Number</th>
            <th>Borrowed</th>
            <th>Due Date</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($borrowings as $borrowing)
            <tr>
                <td>{{ $borrowing->book->title }}</td>
                <td>{{ $borrowing->borrower_name }}</td>
                <td>{{ $borrowing->borrower_id_number }}</td>
                <td>{{ $borrowing->borrowed_at->format('M d, Y') }}</td>
                <td>{{ $borrowing->due_date->format('M d, Y') }}</td>
                <td>
                    @if ($borrowing->returned_at)
                        <span class="badge bg-success">Returned</span>
                    @elseif ($borrowing->due_date->lt(today()))
                        <span class="badge bg-danger">Overdue</span>
                    @else
                        <span class="badge bg-primary">Borrowed</span>
                    @endif
                </td>
                <td>
                    @unless ($borrowing->returned_at)
                        <form action="{{ route('borrowings.return', $borrowing) }}" method="POST" class="d-inline">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-sm btn-success">Return</button>
                        </form>
                    @endunless
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="7" class="text-center">No borrowing records yet.</td>
            </tr>
        @endforelse
    </tbody>
</table>
@endsection