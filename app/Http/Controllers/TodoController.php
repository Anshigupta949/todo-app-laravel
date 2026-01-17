<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use Illuminate\Http\Request;

class TodoController extends Controller
{
    
   public function index()
{
    $todos = Todo::all();
   return view('index', compact('todos'));

}

    
  public function create()
{
    return view('create');
}


  public function store(Request $request)
{
    $request->validate([
        'title' => 'required|min:3'
    ]);

    Todo::create($request->all());

    return redirect()->route('todos.index')->with('success', 'Todo Created');

}
public function edit(Todo $todo)
{
    return view('edit', compact('todo'));
}

  public function update(Request $request, Todo $todo)
{
    $request->validate([
        'title' => 'required|min:3'
    ]);

    $todo->update([
    'title' => $request->title,
    'description' => $request->description,
    'is_completed' => $request->has('is_completed') ? 1 : 0,
]);


    return redirect()->route('todos.index')->with('success', 'Todo Updated');
}


   
 public function destroy(Todo $todo)
{
    $todo->delete();

    return redirect()->route('todos.index')->with('success', 'Todo Deleted');
}

}
