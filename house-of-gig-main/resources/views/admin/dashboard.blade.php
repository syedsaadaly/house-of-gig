@extends('admin.layouts.app')
@section('content')
<div class="content">
 @include('admin.layouts.partials.topbar')
 <div class="row g-3 mb-4">

    <div class="col-md-3">
        <div class="card shadow-sm border-start border-primary border-4">
            <div class="card-body">
                <h6 class="text-muted mb-1">Total Vendors</h6>
                <h3 class="fw-bold">{{ $totalVendors }}</h3>
                <small class="text-success">
                    <i class="fas fa-store"></i> Active Vendors
                </small>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm border-start border-success border-4">
            <div class="card-body">
                <h6 class="text-muted mb-1">Total Users</h6>
                <h3 class="fw-bold">{{ $totalUsers }}</h3>
                <small class="text-muted">
                    <i class="fas fa-users"></i> Registered Users
                </small>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm border-start border-warning border-4">
            <div class="card-body">
                <h6 class="text-muted mb-1">Total Packages</h6>
                <h3 class="fw-bold">{{ $totalPackages }}</h3>
                <small class="text-muted">
                    <i class="fas fa-box"></i> Vendor Packages
                </small>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm border-start border-info border-4">
            <div class="card-body">
                <h6 class="text-muted mb-1">Total Orders</h6>
                <h3 class="fw-bold">{{ $totalOrders }}</h3>
                <small class="text-muted">
                    <i class="fas fa-shopping-cart"></i> Completed Orders
                </small>
            </div>
        </div>
    </div>

</div>

</div>
<div class="modal fade" id="authentication-modal" tabindex="-1" role="dialog" aria-labelledby="authentication-modal-label" aria-hidden="true">
  <div class="modal-dialog mt-6" role="document">
    <div class="modal-content border-0">
      <div class="modal-header px-5 position-relative modal-shape-header bg-shape">
        <div class="position-relative z-1">
          <h4 class="mb-0 text-white" id="authentication-modal-label">Register</h4>
          <p class="fs-10 mb-0 text-white">Please create your free account</p>
        </div>
        <button class="btn-close position-absolute top-0 end-0 mt-2 me-2" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body py-4 px-5">
        <form>
          <div class="mb-3">
            <label class="form-label" for="modal-auth-name">Name</label>
            <input class="form-control" type="text" autocomplete="on" id="modal-auth-name">
          </div>
          <div class="mb-3">
            <label class="form-label" for="modal-auth-email">Email address</label>
            <input class="form-control" type="email" autocomplete="on" id="modal-auth-email">
          </div>
          <div class="row gx-2">
            <div class="mb-3 col-sm-6">
              <label class="form-label" for="modal-auth-password">Password</label>
              <input class="form-control" type="password" autocomplete="on" id="modal-auth-password">
            </div>
            <div class="mb-3 col-sm-6">
              <label class="form-label" for="modal-auth-confirm-password">Confirm Password</label>
              <input class="form-control" type="password" autocomplete="on" id="modal-auth-confirm-password">
            </div>
          </div>
          <div class="form-check">
            <input class="form-check-input" type="checkbox" id="modal-auth-register-checkbox">
            <label class="form-label" for="modal-auth-register-checkbox">I accept the <a href="#!">terms </a>and <a class="white-space-nowrap" href="#!">privacy policy</a></label>
          </div>
          <div class="mb-3">
            <button class="btn btn-primary d-block w-100 mt-3" type="submit" name="submit">Register</button>
          </div>
        </form>
        <div class="position-relative mt-5">
          <hr>
          <div class="divider-content-center">or register with</div>
        </div>
        <div class="row g-2 mt-2">
          <div class="col-sm-6"><a class="btn btn-outline-google-plus btn-sm d-block w-100" href="#"><span class="fab fa-google-plus-g me-2" data-fa-transform="grow-8"></span> google</a></div>
          <div class="col-sm-6"><a class="btn btn-outline-facebook btn-sm d-block w-100" href="#"><span class="fab fa-facebook-square me-2" data-fa-transform="grow-8"></span> facebook</a></div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection