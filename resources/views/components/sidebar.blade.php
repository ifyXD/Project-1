<div class="sidebar">
    <!-- Logo Section -->
    <div class="logo">
        <div class="logo-image">
            <a href="/dashboard">
                <img src="{{ asset('images/dashboard.png') }}" alt="Logo">
            </a>
            <span class="logo-text">DTO System</span>
        </div>
    </div>

    <div class="menu-lists">
        <ul class="menu-list">

            <!-- ===== DTO FEATURES (SUPER ADMIN) ===== -->
            <li class="menu-title">DTO FEATURES</li>

            <li>
                <a href="/dashboard">
                    <i class="uil uil-estate"></i>
                    <span class="link-name">Dashboard</span>
                </a>
            </li>

            <li>
                <a href="{{ route('users.index') }}">
                    <i class="uil uil-users-alt"></i>
                    <span class="link-name">Manage Users</span>
                </a>
            </li>

            <!-- Departments Management -->
            <li class="dropdown">
                <a href="#" class="dropdown-toggle">
                    <i class="uil uil-building"></i>
                    <span class="link-name">Departments</span>
                </a>
                <ul class="dropdown-menu">
                    <li><a href="{{ route('departments.index') }}">Department List</a></li>
                    <li><a href="{{ route('departments.create') }}">Add Department</a></li>
                </ul>
            </li>


            <!-- ===== GSO FEATURES (ADMIN) ===== -->
            <li class="menu-title">GSO FEATURES</li>

            <!-- Vehicle Management -->
            <li class="dropdown">
                <a href="#" class="dropdown-toggle">
                    <i class="uil uil-car"></i>
                    <span class="link-name">Vehicle Management</span>
                </a>
                <ul class="dropdown-menu">
                    <li><a href="/vehicles">Vehicle List</a></li>
                    <li><a href="/vehicles/create">Add Vehicle</a></li>
                    <li><a href="/maintenance">Maintenance Records</a></li>
                    <li><a href="/fuel">Fuel Monitoring</a></li>
                </ul>
            </li>

            <!-- Trips -->
            <li class="dropdown">
                <a href="#" class="dropdown-toggle">
                    <i class="uil uil-clipboard-notes"></i>
                    <span class="link-name">Request Management</span>
                </a>
                <ul class="dropdown-menu">
                    <li><a href="/requests">Service request management</a></li>
                    <li><a href="/trips/approved">Approval and Rejection</a></li>
                    <li><a href="/trips/history">Personel Assignment and Scheduling</a></li>
                </ul>
            </li>

            <!-- Drivers -->
            <li class="dropdown">
                <a href="#" class="dropdown-toggle">
                    <i class="uil uil-user"></i>
                    <span class="link-name">Drivers</span>
                </a>
                <ul class="dropdown-menu">
                    <li><a href="/drivers">Driver List</a></li>
                    <li><a href="/drivers/assign">Assign Driver</a></li>
                    <li><a href="/drivers/records">Driver Records</a></li>
                </ul>
            </li>

            <!-- Reports -->
            <li class="dropdown">
                <a href="#" class="dropdown-toggle">
                    <i class="uil uil-chart"></i>
                    <span class="link-name">Reports</span>
                </a>
                <ul class="dropdown-menu">
                    <li><a href="/reports/vehicles">Vehicle Usage Reports</a></li>
                    <li><a href="/reports/maintenance">Maintenance Reports</a></li>
                    <li><a href="/reports/fuel">Fuel Reports</a></li>
                </ul>
            </li>


            <!-- ===== FACULTY / DEPARTMENTS ===== -->
            <li class="menu-title">FACULTY</li>

            <li>
                <a href="/faculty/request">
                    <i class="uil uil-file-alt"></i>
                    <span class="link-name">Request Vehicle</span>
                </a>
            </li>

            <li>
                <a href="/faculty/history">
                    <i class="uil uil-history"></i>
                    <span class="link-name">Request History</span>
                </a>
            </li>


            <!-- ===== SETTINGS ===== -->
            <li class="menu-title">SETTINGS</li>

            <li>
                <a href="/account">
                    <i class="uil uil-setting"></i>
                    <span class="link-name">Account</span>
                </a>
            </li>

            <li>
                <a href="/logout">
                    <i class="uil uil-signout"></i>
                    <span class="link-name">Logout</span>
                </a>
            </li>

        </ul>
    </div>
</div>