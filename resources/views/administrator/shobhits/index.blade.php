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
                            <a href="{{ route('admin-add-shobhit-blog') }}" class="btn btn-secondary add-new btn-primary"
                                tabindex="0">
                                <span>
                                    <i class="bx bx-plus me-0 me-sm-1"></i>
                                    <span class="d-none d-sm-inline-block">Add New Shobhit</span>
                                </span>
                            </a>
                            <a class="btn create-new btn-danger" href="{{ route('admin-trash-shobhit-blogs') }} ">
                                <span>
                                    <span class="d-flex align-items-center gap-2">
                                        <i class="icon-base bx bx-trash icon-sm"></i>
                                        <span class="d-none d-sm-inline-block">Trash</span>
                                    </span>
                                </span>
                            </a>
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
                                                    <a href="{{ route('admin-show-shobhit-blog', $value->uuid) }}"
                                                        class="btn btn-sm btn-icon"><i class="bx bx-edit"></i></a>
                                                @endcan
                                                @can('delete')
													<form action="{{ route('admin-delete-shobhit-blog') }}" method="POST"
														onsubmit="return confirm('Are you sure to delete this record?')">
														@csrf
														@method('DELETE')
														<input type="hidden" name="uuid" value="{{ $value->uuid }}">
														<button type="submit" class="btn btn-sm btn-icon delete-record">
															<i class="bx bx-trash"></i>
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