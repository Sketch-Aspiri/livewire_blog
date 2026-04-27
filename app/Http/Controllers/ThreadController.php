<?php

namespace App\Http\Controllers;

use App\Models\Thread;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Auth;

class ThreadController extends Controller
{
    public function create()
    {
        return view('thread.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required',
            'body' => 'required',
            'category_id' => 'required'
        ]);

        Auth::user()->threads()->create($data);

        return Redirect::route('dashboard');
    }

    public function edit(Thread $thread)
    {
        return view('thread.edit', ['thread' => $thread]);
    }

    public function update(Request $request, Thread $thread)
    {
        $data = $request->validate([
            'title' => 'required',
            'body' => 'required',
            'category_id' => 'required'
        ]);

        $thread->update($data);

        return Redirect::route('dashboard');
    }
}