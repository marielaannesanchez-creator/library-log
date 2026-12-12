# Library Book Borrowing Log

A Laravel web application that lets a school librarian manage books and record borrowing and returning transactions.

## Group Members
- Mariela Anne Sanchez
- Emilia Angela Simon
- Chloe Morano

## Features
- Books CRUD (add, edit, view, delete) with borrowing history
- Borrow a book (decreases available copies)
- Return a book (increases available copies)
- Borrowing log with status labels (Borrowed, Overdue, Returned) and filters
- Business rules: unique ISBN, due date after today, no borrowing with 0 copies, no deleting books with unreturned borrowings, no double returns

## Requirements
- PHP 8.2 or higher
- Composer
- PostgreSQL

## Setup Instructions

1. Clone the repository:
```bash
git clone https://github.com/marielaannesanchez-creator/library-log.git
cd library-log
```

2. Install dependencies:
```bash
composer install
```

3. Copy the environment file and generate the app key:
```bash
cp .env.example .env
php artisan key:generate
```

4. Create an empty PostgreSQL database named `library_log`, then edit `.env`:
```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=library_log
DB_USERNAME=postgres
DB_PASSWORD=your_password
```

5. Run the migrations and seeders:
```bash
php artisan migrate:fresh --seed
```

6. Start the server:
```bash
php artisan serve
```

7. Open `http://127.0.0.1:8000`

## Screenshots

### Books List
![Books List](screenshots/books-index.png)

### Add Book
![Add Book](screenshots/books-create.png)

### Book Details
![Book Details](screenshots/books-show.png)

### Borrow a Book
![Borrow a Book](screenshots/borrow-form.png)

### Borrowing Log
![Borrowing Log](screenshots/borrowing-log.png)