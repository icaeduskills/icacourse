@extends('administrator.layouts.admin')
@section('content')
	<div class="col-12">
		<div class="card">
			<div class="card-body">
				@if($tag)
					<form class="form-horizontal" method="post" action="{{ route('admin-update-tag') }}">
						@csrf
						@method('put')
						<div class="card-body">
							@if ($errors->any())
								<div class="alert alert-danger">
									<ul>
										@foreach ($errors->all() as $error)
											<li>{{ $error }}</li>
										@endforeach
									</ul>
								</div>
							@endif
							@if(session()->has('message'))
								<div class="alert alert-success">
									{{ session()->get('message') }}
								</div>
							@endif
							<div class="row">
								<div class="col-md-7">
									<div class="form-group row mb-2">
										<label for="name" class="col-sm-3 text-right control-label col-form-label">Name</label>
										<div class="col-sm-9">
											<input type="text" class="form-control" name="name" id="name"
												placeholder="Enter Course Name Here" value="{{ $tag->name }}">
										</div>
									</div>
									<div class="form-group row mb-2">
										<label for="slug" class="col-sm-3 text-right control-label col-form-label">Slug</label>
										<div class="col-sm-9">
											<input type="text" class="form-control" name="slug" id="slug"
												placeholder="Slug Here" value="{{ $tag->slug }}">
										</div>
									</div>
									<div class="form-group row mb-2">
										<label for="excerpt"
											class="col-sm-3 text-right control-label col-form-label">Excerpt</label>
										<div class="col-sm-9">
											<textarea class="form-control" name="excerpt" id="excerpt"
												placeholder="Enter Excerpt Here">{{ $tag->excerpt }}</textarea>
										</div>
									</div>

									<div class="form-group row mb-2">
										<label for="description"
											class="col-sm-3 text-right control-label col-form-label">Description</label>
										<div class="col-sm-9">
											<textarea class="form-control editor" name="description" id="description"
												placeholder="Enter description Here">{{ $tag->description }}</textarea>
										</div>
									</div>

							<div class="form-group row mb-2">
								<label for="faqs"
									class="col-sm-3 text-right control-label col-form-label">Faqs</label>
								<div class="col-sm-9">
									<div class="multiselect-checkbox">
										@foreach ($faqs as $faq)
											<div class="checkbox">
												<input type="checkbox" name="faqs[]" value="{{ $faq->id }}"
													@foreach ($tag->faqs ? json_decode($tag->faqs) : [] as $faqCourse)
														@if ($faq->id == $faqCourse)
															checked="checked"
														@endif
													@endforeach>
												<label for="faqs[]">{{ $faq->name }}</label>
											</div>
										@endforeach
									</div>
								</div>
							</div>

									<div class="form-group row mb-2">
										<label for="state"
											class="col-sm-3 text-right control-label col-form-label">Status</label>
										<div class="col-sm-9">
											<select name="status" id="status" class="select2 form-control custom-select"
												style="width: 100%; height:36px;">
												<option value="">Update Status</option>
												<option value="1" {{ ($tag->status == '1') ? 'selected' : '' }}> Publish</option>
												<option value="0" {{ ($tag->status == '0') ? 'selected' : '' }}> Private
												</option>
												<select>
										</div>
									</div>

									<h4 class="card-title"> Search Engine Options </h4>
									<div class="form-group row mb-2">
										<label for="title"
											class="col-sm-3 text-right control-label col-form-label">Title</label>
										<div class="col-sm-9">
											<input type="text" class="form-control" name="title" id="title"
												placeholder="Title Here" value="{{ $tag->title }}">
										</div>
									</div>

									<div class="form-group row mb-2">
										<label for="meta_description"
											class="col-sm-3 text-right control-label col-form-label">Meta Description</label>
										<div class="col-sm-9">
											<textarea class="form-control" name="meta_description" id="meta_description"
												placeholder="Enter Meta Description Here">{{ $tag->meta_description }}</textarea>
										</div>
									</div>

									<div class="form-group row mb-2">
										<label for="schema" class="col-sm-3 text-right control-label col-form-label">Schema
											Code</label>
										<div class="col-sm-9">
											<textarea class="form-control" name="schema" id="schema"
												placeholder="Enter Schema Code">{{ $tag->schema }}</textarea>
										</div>
									</div>

									<div class="form-group row mb-2">
										<label for="utm_campaign"
											class="col-sm-3 text-right control-label col-form-label">Campaign</label>
										<div class="col-sm-9">
											<input type="text" value="{{ $tag->utm_campaign }}" class="form-control"
												name="utm_campaign" id="utm_campaign" placeholder="Enter Utm Campaign Here">
										</div>
									</div>

									<div class="form-group row mb-2">
										<label for="utm_source"
											class="col-sm-3 text-right control-label col-form-label">Source</label>
										<div class="col-sm-9">
											<input type="text" value="{{ $tag->utm_source }}" class="form-control"
												name="utm_source" id="utm_source" placeholder="Enter Utm Source Here">
										</div>
									</div>

									<div class="form-group row mb-2">
										<label for="robots" class="col-sm-3 text-right control-label col-form-label">Robots
											Content</label>
										<div class="col-sm-9">
											<input type="text" value="{{ $tag->robots }}" class="form-control" name="robots"
												id="robots" value="index, follow" placeholder="Enter Robots Here">
										</div>
									</div>
									@include('administrator.custom-fields.form-fields', ['model' => $tag])
								</div>

								<div class="col-md-5">
									<div class="table-responsive">
										<table id="zero_config" class="table table-striped table-bordered">
											<thead>
												<tr>
													<th>Name</th>
													<th>Slug</th>
													<th>Actions</th>
												</tr>
											</thead>
											<tbody>
												@foreach ($tags as $value)
													<tr>
														<td>{{ $value->name }}</td>
														<td>{{ $value->slug }}</td>
														<td>
															<a href="{{ route('admin-show-tag', $value->uuid) }}" class=""><i
																	class="bx bx-edit"></i></a>


														</td>
													</tr>

												@endforeach
											</tbody>
										</table>
									</div>
								</div>
							</div>

							<div class="border-top">
								<div class="card-body">
									<button type="submit" class="btn btn-primary">Submit</button>
									<input type="hidden" name="uuid" id="uuid" value="{{ $tag->uuid }}">
								</div>
							</div>
						</div>
					</form>
				@endif
			</div>
		</div>
	</div>
@endsection
@section('script')
	<!-- ============================================================= -->
	<!-- CHARTS -->
@endsection