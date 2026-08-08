<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Memo;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;

class MemoController extends Controller
{
    public function index()
    {
        $memos = Memo::where('user_id', Auth::id())->with('category')->latest()->get();
        $categories = Category::all();
        
        return view('index', compact('memos', 'categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'content' => 'required',
        ]);

        Memo::create([
            'content' => $request->content,
            'category_id' => $request->category_id,
            'user_id' => Auth::id(),
        ]);

        return redirect('/memos');
    }

    public function destroy($id)
    {
        $memo = Memo::where('id', $id)->where('user_id', Auth::id())->findOrFail($id);
        $memo->delete();

        return redirect('/memos');
    }

    public function edit($id)
    {
        $memo = Memo::where('id', $id)->where('user_id', Auth::id())->findOrFail($id);
        $categories = Category::all();
        
        return view('edit', compact('memo', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'content' => 'required',
        ]);

        $memo = Memo::where('id', $id)->where('user_id', Auth::id())->findOrFail($id);
        
        $memo->update([
            'content' => $request->content,
            'category_id' => $request->category_id,
        ]);

        return redirect('/memos');
    }
}