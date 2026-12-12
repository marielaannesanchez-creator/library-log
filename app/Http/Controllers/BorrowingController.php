<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use Illuminate\Http\Request;

class BorrowingController extends Controller
{
    public function index(Request $request)
{
    $status = $request->query('status', 'all');

    $query = Borrowing::with('book')->latest('id');

    if ($status === 'borrowed') {
        $query->whereNull('returned_at')
              ->where('due_date', '>=', today());
    } elseif ($status === 'overdue') {
        $query->whereNull('returned_at')
              ->where('due_date', '<', today());
    } elseif ($status === 'returned') {
        $query->whereNotNull('returned_at');
    }

    $borrowings = $query->get();

    return view('borrowings.index', compact('borrowings', 'status'));
}

    public function create()
    {
        // Only books with copies available (Rule #1 in the dropdown)
        $books = Book::where('copies_available', '>', 0)->orderBy('title')->get();
        return view('borrowings.create', compact('books'));
    }

    public function store(Request $request)
    {
        // Rule #2: due date must be after today
        $validated = $request->validate([
            'book_id' => 'required|exists:books,id',
            'borrower_name' => 'required|string|max:255',
            'borrower_id_number' => 'required|string|max:255',
            'due_date' => 'required|date|after:today',
        ]);

        $book = Book::findOrFail($validated['book_id']);

        // Rule #1: cannot borrow if no copies are available
        if ($book->copies_available <= 0) {
            return back()->withInput()
                ->with('error', 'This book has no copies available.');
        }

        Borrowing::create([
            'book_id' => $book->id,
            'borrower_name' => $validated['borrower_name'],
            'borrower_id_number' => $validated['borrower_id_number'],
            'borrowed_at' => today(),
            'due_date' => $validated['due_date'],
        ]);

        $book->decrement('copies_available');

        return redirect()->route('books.index')
            ->with('success', 'Book borrowed successfully.');
    }

    public function returnBook(Borrowing $borrowing)
{
    // Rule #5: cannot return the same borrowing twice
    if ($borrowing->returned_at !== null) {
        return redirect()->route('borrowings.index')
            ->with('error', 'This book has already been returned.');
    }

    $borrowing->update(['returned_at' => today()]);
    $borrowing->book->increment('copies_available');

    return redirect()->route('borrowings.index')
        ->with('success', 'Book returned successfully.');
}
}