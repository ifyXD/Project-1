<div class="dashboard-header">
    <!-- Menu Toggle -->
    <i class="uil uil-bars menu-toggle"></i>

    <!-- Search -->
    <div class="search-box">
        <i class="uil uil-search"></i>
        <input type="text" placeholder="Search...">
    </div>

    <!-- Right Side Icons -->
    <div class="header-right">

        <!-- Dark Mode Toggle -->
        <i class="uil uil-moon" id="darkModeToggle"></i>

        <!-- Notifications -->
        <div class="notification">
            <i class="uil uil-bell"></i>
            <span class="badge">3</span>
        </div>

        <!-- Profile Dropdown -->
        <div class="profile" id="profileDropdown">
            <img src="{{ asset('images/dashboard.png') }}" alt="Profile" class="profile-img">

            <div class="profile-menu">
                <ul>
                    <li><i class="uil uil-user"></i> My Profile</li>
                    <li><i class="uil uil-setting"></i> Settings</li>

                    <!-- ✅ Logout -->
                  <li>
    <a href="{{ route('logout') }}"
       onclick="event.preventDefault(); 
       if(confirm('Are you sure you want to logout?')) {
           document.getElementById('logout-form').submit();
       }">
        <i class="uil uil-signout"></i> Logout
    </a>
</li>
                </ul>
            </div>
        </div>

    </div>
</div>

<!-- Hidden Logout Form -->
<form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
    @csrf
</form>

