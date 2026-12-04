@extends('layouts.main')

@section('title', 'Dashboard')

@section('content')

<section class="dashboard-content">

  <h1>Dashboard</h1>
  <p>Overview of vehicle operations and system activity.</p>

  <!-- ===== CARDS ===== -->
  <div class="card-container">

    <div class="card accent-blue">
      <div class="card-left">
        <!-- Vehicle icon -->
        <svg class="icon" viewBox="0 0 24 24" width="28" height="28" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M3 11v4a1 1 0 0 0 1 1h1a1 1 0 0 0 1-1v-1h10v1a1 1 0 0 0 1 1h1a1 1 0 0 0 1-1v-4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M5 11l1.5-4.5A2 2 0 0 1 8.4 5h7.2a2 2 0 0 1 1.9 1.5L19 11" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
      </div>
      <div class="card-body">
        <div class="card-title">Total Vehicles</div>
        <div class="card-value">{{ $totalVehicles ?? 0 }}</div>
      </div>
      <div class="card-right">
        <svg class="progress-ring" viewBox="0 0 36 36"><circle class="bg" cx="18" cy="18" r="15"/><circle class="fg" cx="18" cy="18" r="15" stroke-dasharray="94" stroke-dashoffset="28"/></svg>
      </div>
    </div>

    <div class="card accent-green">
      <div class="card-left">
        <!-- Driver icon -->
        <svg class="icon" viewBox="0 0 24 24" width="28" height="28" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M4 20a8 8 0 0 1 16 0" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
      </div>
      <div class="card-body">
        <div class="card-title">Total Drivers</div>
        <div class="card-value">{{ $totalDrivers ?? 0 }}</div>
      </div>
      <div class="card-right">
        <svg class="progress-ring" viewBox="0 0 36 36"><circle class="bg" cx="18" cy="18" r="15"/><circle class="fg" cx="18" cy="18" r="15" stroke-dasharray="94" stroke-dashoffset="60"/></svg>
      </div>
    </div>

    <div class="card accent-yellow">
      <div class="card-left">
        <!-- Clock icon -->
        <svg class="icon" viewBox="0 0 24 24" width="28" height="28" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.5"/><path d="M12 7v6l4 2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
      </div>
      <div class="card-body">
        <div class="card-title">Pending Requests</div>
        <div class="card-value">{{ $pendingRequests ?? 0 }}</div>
      </div>
      <div class="card-right">
        <svg class="progress-ring" viewBox="0 0 36 36"><circle class="bg" cx="18" cy="18" r="15"/><circle class="fg" cx="18" cy="18" r="15" stroke-dasharray="94" stroke-dashoffset="70"/></svg>
      </div>
    </div>

    <div class="card accent-indigo">
      <div class="card-left">
        <!-- Check icon -->
        <svg class="icon" viewBox="0 0 24 24" width="28" height="28" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M20 6L9 17l-5-5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
      </div>
      <div class="card-body">
        <div class="card-title">Approved Trips Today</div>
        <div class="card-value">{{ $approvedToday ?? 0 }}</div>
      </div>
      <div class="card-right">
        <svg class="progress-ring" viewBox="0 0 36 36"><circle class="bg" cx="18" cy="18" r="15"/><circle class="fg" cx="18" cy="18" r="15" stroke-dasharray="94" stroke-dashoffset="16"/></svg>
      </div>
    </div>

  </div>  


  <!-- ===== QUICK ACTIONS ===== -->
  <div class="quick-actions">
    <a href="/vehicles/create" class="btn">➕ Add Vehicle</a>
    <a href="/drivers/create" class="btn">👤 Add Driver</a>
    <a href="/requests" class="btn">📄 View Requests</a>
  </div>


  <!-- ===== CHARTS ===== -->
<div class="chart-container">

  <!-- BIG: Vehicle Status -->
  <div class="chart-box large">
      <div class="chart-header">
        <h3 id="vehicleChartTitle">Vehicle Status</h3>
        <div class="chart-controls">
          <button class="btn switch-btn active" data-target="vehicles">Status</button>
          <button class="btn switch-btn" data-target="users">Users</button>
          <button class="btn switch-btn" data-target="departments">Departments</button>
        </div>
      </div>
    <canvas id="vehicleChart"></canvas>
  </div>

  <!-- RIGHT TOP: Monthly Trip Request -->
  <div class="chart-box medium">
    <h3>Monthly Trip Request</h3>
    <canvas id="monthlyChart"></canvas>
  </div>

  <!-- RIGHT BOTTOM: Trip Request -->
  <div class="chart-box medium">
    <h3>Trip Request</h3>
    <canvas id="tripChart"></canvas>
  </div>

</div>

  <!-- ===== RECENT ACTIVITY ===== -->
<div class="tables-container">

  <!-- Recent Requests -->
  <div class="table-box">
    <h3>Recent Requests</h3>

    <table class="styled-table">
      <thead>
        <tr>
          <th>Department</th>
          <th>Vehicle</th>
          <th>Status</th>
          <th>Date</th>
        </tr>
      </thead>
      <tbody>
        @forelse($recentRequests ?? [] as $request)
        <tr>
          <td>{{ $request->department }}</td>
          <td>{{ $request->vehicle }}</td>
          <td>{{ $request->status }}</td>
          <td>{{ $request->created_at->format('M d') }}</td>
        </tr>
        @empty
        <tr>
          <td colspan="4">No recent requests</td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <!-- Manage Users -->
  <div class="table-box">
    <h3>Manage Users</h3>

    <table class="styled-table">
      <thead>
        <tr>
          <th>Name</th>
          <th>Email</th>
          <th>Role</th>
        </tr>
      </thead>
      <tbody>
        @forelse($users ?? [] as $user)
        <tr>
          <td>{{ $user->name }}</td>
          <td>{{ $user->email }}</td>
          <td>{{ $user->role ?? 'User' }}</td>
        </tr>
        @empty
        <tr>
          <td colspan="3">No users found</td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>

</div>

</section>

@endsection