<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    public function store(Request $request, $productId) {
        $request->validate(['komentar' => 'required']);
        Comment::create([
            'user_id' => Auth::id(),
            'product_id' => $productId,
            'komentar' => $request->komentar
        ]);
        return back()->with('success', 'Komentar ditambahkan.');
    }
}