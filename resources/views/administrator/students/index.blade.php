@extends('administrator.layouts.admin')
@section('content')
	<div class="col-12">
		@if($students)
			<div class="card">
				@if(session()->has('message'))
					<div class="alert alert-success">
						{{ session()->get('message') }}
					</div>
				@endif
				<div class="card-header d-flex flex-wrap justify-content-between gap-3">
					<div class="card-title mb-0 me-1">
						<h5 class="mb-1"> {{ count($students) }} Records found</h5>
					</div>
					<div class="d-flex justify-content-md-end align-items-center gap-3 flex-wrap">

					</div>
				</div>
				<div class="card-body">
					<div class="table-responsive text-nowrap">
						<table id="zero_config" class="table table-striped">
							<thead>
								<tr>
									<th>Name</th>
									<th>Email</th>
									<th>State</th>
									<th>City</th>
									<th>Pincode</th>
									<th>Action</th>
								</tr>
							</thead>
							<tbody class="table-border-bottom-0">
								@foreach ($students as $value)
									<tr>
										<td>
											<div class="d-flex justify-content-start align-items-center order-name text-nowrap">
												<div class="avatar-wrapper">
													<div class="avatar avatar-sm me-3">
														<span class="avatar-initial rounded-circle bg-label-dark">ST</span>
													</div>
												</div>
												<div class="d-flex flex-column">
													<h6 class="m-0">
														<a href="{{ route('admin-show-student', $value->uuid) }}"
															class="text-heading">
															{{ $value->first_name . ' ' . $value->last_name }}</a>
													</h6>
													<small>{{ $value->mobile }}</small>
												</div>
											</div>
										</td>
										<td>{{ $value->email }}</td>
										<td>{{ $value->state }}</td>
										<td>{{ $value->city }}</td>
										<td>{{ $value->pincode }}</td>
										<td>
											<div class="d-inline-block text-nowrap">
												@can('update')
													<a href="{{ route('admin-view-student', $value->uuid) }}"
														class="btn btn-sm btn-icon"><i class="bx bx-edit"></i></a>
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
@section('script')
@endsection