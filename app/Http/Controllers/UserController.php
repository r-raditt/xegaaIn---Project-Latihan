<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Yajra\DataTables\Facades\DataTables;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('home.users.index');
    }

    public function datatables()
    {
        $query = User::query();
        return DataTables::of($query)
            ->addIndexColumn()
            ->addColumn('aksi', function ($row) {
                return '
    <div class="kt-menu" data-kt-menu="true">
        <div
            class="kt-menu-item"
            data-kt-menu-item-toggle="dropdown"
            data-kt-menu-item-trigger="click"
            data-kt-menu-item-offset="0, 10px"
            data-kt-menu-item-placement="bottom-end">

            <button class="kt-menu-toggle kt-btn kt-btn-sm kt-btn-icon kt-btn-ghost">
                <i class="ki-filled ki-dots-vertical text-lg"></i>
            </button>

            <div class="kt-menu-dropdown kt-menu-default w-[150px]">

                <div class="kt-menu-item">
                    <a href="javascript:void(0)"
                       class="kt-menu-link btn-edit"
                       data-id="' . $row->id . '">
                        <span class="kt-menu-icon">
                            <i class="ki-filled ki-pencil"></i>
                        </span>
                        <span class="kt-menu-title">
                            Edit
                        </span>
                    </a>
                </div>

                <div class="kt-menu-separator"></div>

                <div class="kt-menu-item">
                    <a href="javascript:void(0)"
                       class="kt-menu-link btn-delete"
                       data-id="' . $row->id . '">
                        <span class="kt-menu-icon">
                            <i class="ki-filled ki-trash"></i>
                        </span>
                        <span class="kt-menu-title">
                            Hapus
                        </span>
                    </a>
                </div>

            </div>
        </div>
    </div>
    ';
            })
            ->rawColumns(['aksi'])
            ->make(true);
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
    public function store(Request $request)
    {
        //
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
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
