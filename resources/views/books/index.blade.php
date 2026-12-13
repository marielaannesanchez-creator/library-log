@extends('layouts.app')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="page-title">Books</h1>
        <p class="page-subtitle">Manage the library collection and available copies.</p>
    </div>
    <div class="d-flex align-items-center gap-3">
        <span class="book-count">{{ $books->count() }} {{ Str::plural('book', $books->count()) }}</span>
        <a href="{{ route('books.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Add New Book
        </a>
    </div>
</div>

<div class="table-card">
    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle">
            <thead>
            <tr>
                <th scope="col">Title</th>
                <th scope="col">Author</th>
                <th scope="col">Category</th>
                <th scope="col" class="text-center">Copies Available</th>
                <th scope="col" class="text-end">Actions</th>
            </tr>
            </thead>
            <tbody>
            @forelse ($books as $book)
                <tr>
                    <td><span class="book-title">{{ $book->title }}</span></td>
                    <td class="book-meta">{{ $book->author }}</td>
                    <td class="book-meta">{{ $book->category ?: 'Uncategorized' }}</td>
                    <td class="text-center">
                        <span class="copies-badge">{{ $book->copies_available }}</span>
                    </td>
                    <td>
                        <div class="action-group">
                            <a href="{{ route('books.show', $book) }}"
                               class="btn btn-sm btn-action btn-view"
                               aria-label="View {{ $book->title }}">
                                <i class="bi bi-eye"></i> View
                            </a>
                            <a href="{{ route('books.edit', $book) }}"
                               class="btn btn-sm btn-action btn-edit"
                               aria-label="Edit {{ $book->title }}">
                                <i class="bi bi-pencil"></i> Edit
                            </a>
                            <form action="{{ route('books.destroy', $book) }}" method="POST"
                                  onsubmit="return confirm('Delete this book?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-action btn-delete"
                                        aria-label="Delete {{ $book->title }}">
                                    <i class="bi bi-trash"></i> Delete
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="empty-state text-center">
                        <i class="bi bi-book d-block fs-3 mb-2"></i>
                        No books have been added yet.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection