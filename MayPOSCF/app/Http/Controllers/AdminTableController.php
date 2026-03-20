<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Table;

class AdminTableController extends Controller
{
    public function index()
    {
        $tables = Table::all();
        return view('admin.tables', compact('tables'));
    }

    public function store(Request $request)
    {
        $request->validate(['name' => 'required']);
        Table::create($request->all());
        return back()->with('success', 'Thêm bàn thành công!');
    }

    public function update(Request $request)
    {
        $table = Table::findOrFail($request->id);
        $table->update($request->all());
        return back()->with('success', 'Cập nhật thành công!');
    }

    public function delete($id)
    {
        Table::destroy($id);
        return back()->with('success', 'Đã xóa bàn!');
    }
}
