<?php

namespace App\Http\Controllers;

use App\Models\ToDo;
use Illuminate\Http\Request;

class ToDoController extends Controller
{
    //
    public function showToDo(){

        // Select * from todo where user_id = 1
        $todos = ToDo::where('user_id', session('user')->id)->get();

        // ([ 'todos' => $todos ])
        return view('todo', compact('todos'));
    }

    public function addToDo(Request $request){
        // insert into todo ...
        ToDo::create([
            'user_id' => session('user')->id,
            'task' => $request->todo
        ]);

        return back()->with('success', 'Task added successfully');
    }

    public function deleteTodo($id){
        // Select * from todo where id = '$id' AND user_id = '$user_id'
        $todo = ToDo::where('id', $id)->where('user_id', session('user')->id)->first();

        if(!$todo){
            return back()->with('error', 'Unable to delete task');
        }

        // Delete From ..
        $todo->delete();

        return back()->with('success', 'Task deleted successfully');

    }

    public function editTodo(Request $request, $id){
        $todo = ToDo::where('id', $id)->where('user_id', session('user')->id)->first();

        if(!$todo){
            return back()->with('error', 'Unable to edit task');
        }

        $todo->update([
            'task' => $request->task
        ]);
        
        return back()->with('success', 'Task updated successfully');

    }
}
