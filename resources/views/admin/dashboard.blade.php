
@include('admin.includes.header')
@include('admin.includes.sidebar')
@include('admin.includes.navbar')


  <!-- Content -->
  <div class="content">
    <div class="container-fluid">
      <h2>Welcome, Admin 🌍</h2>
      <p>This is your travel management dashboard.</p>

      <div class="row">
        <div class="col-md-3">
          <div class="card text-bg-primary mb-3">
            <div class="card-body">
              <h5 class="card-title"><i class="fa-solid fa-map-location-dot"></i> Tours</h5>
              <p class="card-text">32 active</p>
            </div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card text-bg-success mb-3">
            <div class="card-body">
              <h5 class="card-title"><i class="fa-solid fa-calendar-check"></i> Bookings</h5>
              <p class="card-text">128 this month</p>
            </div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card text-bg-warning mb-3">
            <div class="card-body">
              <h5 class="card-title"><i class="fa-solid fa-users"></i> Customers</h5>
              <p class="card-text">450 total</p>
            </div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card text-bg-danger mb-3">
            <div class="card-body">
              <h5 class="card-title"><i class="fa-solid fa-mountain-sun"></i> Destinations</h5>
              <p class="card-text">15 places</p>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>

@include('admin.includes.footer')

 