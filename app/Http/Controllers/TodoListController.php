<?php

namespace App\Http\Controllers;

use App\Http\Requests\TodoListRequest;
use App\Models\TodoList;
use Illuminate\Http\Request;

class TodoListController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $todolists = $this->fetchData();
        return response()->json([
            'data' => $todolists
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(TodoListRequest $request)
    {
        $todolist = TodoList::create($request->validated());
        return response()->json([
            'success' => true,
            'msg' => '新增成功',
            'data' => $todolist,
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(TodoListRequest $request, string $id)
    {
        $todolist = TodoList::findOrFail($id);
        $todolist->update($request->validated());
        $todolist->refresh();
        return response()->json([
            'success' => true,
            'msg' => '更新成功',
            // 'data' => $todolist,
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $todolist = TodoList::findOrFail($id);
        $todolist->delete();
        return response()->json([
            'success' => true,
            'msg' => '刪除成功',
        ], 200);
    }

    private function fetchData()
    {
        $todolists = TodoList::orderBy('created_at', 'desc')->get();
        return $todolists;
    }


    public function swIsCompleted(Request $request, string $id)
    {
        $validated = $request->validate([
            'is_completed' => 'required|in:0,1',
        ]);

        $todolist = TodoList::findOrFail($id);
        $todolist->is_completed = $validated['is_completed'];
        $todolist->save();
    }
}
