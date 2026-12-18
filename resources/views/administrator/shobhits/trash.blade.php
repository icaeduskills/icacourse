@extends('administrator.layouts.app')
@section('content')
    <div class="col-12">
        @if($shobhits)
            <div class="card">
                @if(session()->has('message'))
                    <div class="alert alert-success">
                        {{ session()->get('message') }}
                    </div>
                @endif
                <div class="card-header d-flex flex-wrap justify-content-between gap-3">
                    <div class="card-title mb-0 me-1">
                        <h5 class="mb-1"> {{ count($shobhits) }} Records found</h5>
                    </div>
                    <div class="d-flex justify-content-md-end align-items-center gap-3 flex-wrap">
                        <div class="position-relative">
                            <form method="post" action="{{ route('admin-restore-all-shobhit-blogs') }} "
                                onsubmit="return confirm('are you sure to restore all records?')">
                                @csrf
                                @method('PUT')
                                <button type="submit" class="btn create-new btn-primary">
                                    <span class="d-flex align-items-center gap-2">
                                        <i class="icon-base bx bx-refresh icon-sm"></i>
                                        <span class="d-none d-sm-inline-block">Restore all</span>
                                    </span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive text-nowrap">
                        <table id="zero_config" class="table table-striped">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Category</th>
                                    <th>Slug</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody class="table-border-bottom-0">
                                @foreach ($shobhits as $value)
                                    <tr>
                                        <td>{{ $value->id }}</td>
                                        <td>{{ $value->name }}</td>
                                        <td>{{ $value->category }}</td>
                                        <td>{{ $value->slug }}</td>
                                        <td>{{ $value->status }}</td>
                                        <td>
                                            <div class="d-inline-block text-nowrap d-flex">
                                                <a href="{{ route('shobhit-online-view', $value->slug) }}"
                                                    class="btn btn-sm btn-icon">
                                                    <i class="bx bx-show"></i>
                                                </a>
                                                @can('update')
                                                   <form method="post" action="{{ route('admin-restore-shobhit-blog') }}"
														onsubmit="return confirm('Do you really want to restore this record?')">
														@csrf
														@method('PUT')
														<input type="hidden" name="uuid" value="{{ $value->uuid }}">
														<button class="btn btn-sm btn-icon">
															<i class="bx bx-refresh"></i>
														</button>
													</form>
                                                @endcan
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection