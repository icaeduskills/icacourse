@extends('administrator.layouts.admin')
@section('content')
  <!-- Basic Layout & Basic with Icons -->
  <div class="row">
    <div class="col-xl-4 col-lg-5 order-1 order-md-0">
      <!-- User Card -->
      <div class="card mb-6">
        <div class="card-body pt-12">
          <div class="user-avatar-section">
            <div class=" d-flex align-items-center flex-column">
              <div class="user-info text-center">
                <h5>{{ $value->first_name . ' ' . $value->last_name }}</h5>
                <span class="badge bg-label-secondary">Student</span>
              </div>
            </div>
          </div>

          <h5 class="pb-4 border-bottom mb-4">Details</h5>
          <div class="info-container">
            <ul class="list-unstyled mb-6">
              <li class="mb-2">
                <span class="h6">Email:</span>
                <span>{{$value->emai}}</span>
              </li>
              <li class="mb-2">
                <span class="h6">Mobile:</span>
                <span>{{$value->mobile}}</span>
              </li>
              <li class="mb-2">
                <span class="h6">State:</span>
                <span>{{$value->state}}</span>
              </li>
              <li class="mb-2">
                <span class="h6">City:</span>
                <span>{{$value->city}}</span>
              </li>
              <li class="mb-2">
                <span class="h6">Pincode:</span>
                <span>{{$value->pincode}}</span>
              </li>
            </ul>
            <div class="d-flex justify-content-center">
              <a href="{{ route('admin-view-student', $value->uuid) }}" class="btn btn-primary me-4">Edit</a>
            </div>
          </div>
        </div>
      </div>
      <!-- /User Card -->

    </div>
    <div class="col-xl-8 col-lg-7 order-0 order-md-1">
      <div class="card">
        <div class="card-header d-flex flex-wrap justify-content-between gap-3">
          <div class="card-title mb-0 me-1">
            <h5 class="mb-1"> {{ count($orders) }} Records found</h5>
          </div>
        </div>
        @if(count($orders) > 0)
          <div class="card-body">

            <div class="table-responsive">
              <table id="" class="table">
                <thead>
                  <tr>
                    <th>Order ID</th>
                    <th>Total Amount</th>
                    <th>Payment Status</th>
                    <th>Coupon</th>
                    <th>Student Code</th>
                    <th>Money Receipt</th>
                    <th>Payment Id</th>
                    <th>ERP Status</th>
                    <th>Created At</th>
                  </tr>
                </thead>

                <tbody>
                  @foreach($orders as $value)
                    <tr>
                      <td><a href="{{ route('admin-order-detail', $value->id) }}"><span>#{{ $value->order_id }}</span></a></td>
                      <td>{{ number_format($value->amount) }}</td>
                      <td>{{ $value->status }}</td>
                      <td>{{ $value->coupon }}</td>
                      <td>{{ $value->student_code }}</td>
                      <td>{{ $value->money_receipt }}</td>
                      <td>{{ $value->payment_id }}</td>
                      <td>{{ $value->erp_status }}</td>
                      <td>{{ $value->created_at->format("d M, Y") }}</td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
          </div>
        @endif
      </div>
    </div>
  </div>
@endsection
@section('script')

@endsection