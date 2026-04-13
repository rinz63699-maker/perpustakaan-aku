<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Borrowing;
use App\Models\Book;

class BorrowingController extends Controller
{
    public function pinjam($id)
    {
        $book = Book::findOrFail($id);

        if ($book->stock <= 0) {
            return back()->with('error','Stok habis');
        }

        Borrowing::create([
            'user_id' => auth()->id(),
            'book_id' => $id,
            'borrowed_date' => now(),
            'status' => 'dipinjam'
        ]);

        $book->decrement('stock');

        return back()->with('success','Berhasil pinjam');
    }

    public function kembalikan($id)
    {
        $borrow = Borrowing::findOrFail($id);

        $borrow->update([
            'status' => 'dikembalikan',
            'returned_at' => now()
        ]);

        $borrow->book->increment('stock');

        return back()->with('success','Berhasil kembali');
    }
}