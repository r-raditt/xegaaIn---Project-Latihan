@extends('layouts.app')
@section('content')
    <div class="kt-card kt-card-grid min-w-full">
        <div class="kt-card-header flex-wrap gap-2">
            <h3 class="kt-card-title text-sm">
                Showing 10 of 49,053 users
            </h3>
            <div class="flex flex-wrap gap-2 lg:gap-5">
                <div class="flex">
                    <label class="kt-input">
                        <i class="ki-filled ki-magnifier">
                        </i>
                        <input placeholder="Search users" type="text" value="" />
                    </label>
                </div>
                <div class="flex flex-wrap gap-2.5">
                    <select class="kt-select w-36" data-kt-select="true" data-kt-select-placeholder="Select a status">
                        <option value="1">
                            Active
                        </option>
                        <option value="2">
                            Disabled
                        </option>
                        <option value="2">
                            Pending
                        </option>
                    </select>
                    <select class="kt-select w-36" data-kt-select="true" data-kt-select-placeholder="Select a sort">
                        <option value="1">
                            Latest
                        </option>
                        <option value="2">
                            Older
                        </option>
                        <option value="3">
                            Oldest
                        </option>
                    </select>
                    <button class="kt-btn kt-btn-outline kt-btn-primary">
                        <i class="ki-filled ki-setting-4">
                        </i>
                        Filters
                    </button>
                </div>
            </div>
        </div>
        <div class="kt-card-content">
            <div class="grid" data-kt-datatable="true" data-kt-datatable-page-size="10">
                <div class="kt-scrollable-x-auto">
                    <table class="kt-table table-auto kt-table-border" data-kt-datatable-table="true" id="users-table">
                        <thead>
                            <tr>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
                <div
                    class="kt-card-footer justify-center md:justify-between flex-col md:flex-row gap-5 text-secondary-foreground text-sm font-medium">
                    <div class="flex items-center gap-2 order-2 md:order-1">
                        Show
                        <select class="kt-select w-16" data-kt-datatable-size="true" data-kt-select="" name="perpage">
                        </select>
                        per page
                    </div>
                    <div class="flex items-center gap-4 order-1 md:order-2">
                        <span data-kt-datatable-info="true">
                        </span>
                        <div class="kt-datatable-pagination" data-kt-datatable-pagination="true">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection