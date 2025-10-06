<!-- Start aside =================================== -->
<aside id="left-aside" class="left-aside" onmouseenter="handleMouseEnter()" onmouseleave="handleMouseLeave()">
    {{-- <aside id="left-aside" class="left-aside expand stay-open" > --}}


    <ul class="accordion" id="dropdown-menu">

        <!-- Dashboard Section -->
        <li class="accordion-item mb-3">
            <a href="{{ route('dashboard') }}"
                class="single-nav-link dashboard-active {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                data-dashboard="true">
                <i class="bi bi-grid-1x2-fill"></i>
                <span>Dashboard</span>
            </a>
        </li>

        <!-- Modules Section Header -->
        <li class="accordion-item">
            <span class="accordion-item-title">BUSINESS MODULES</span>
        </li>

        <!-- Departments -->
        @canany(['department.index', 'department.create', 'department.edit', 'department.show'])
            <li class="accordion-item">
                <a href="#" class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#department"
                    aria-expanded="false" aria-controls="department">
                    <i class="bi bi-building-gear"></i>
                    <span class="me-auto">Departments</span>
                    <i class="bi bi-chevron-down"></i>
                </a>

                <ul id="department" class="accordion-collapse collapse" data-bs-parent="#dropdown-menu">
                    <li>
                        <x-link route="department.index" :checkActive="['department.index', 'department.show']" name="All Departments" />
                    </li>
                    <li>
                        <x-link route="department.create" :checkActive="['department.create', 'department.edit']" name="New Department" />
                    </li>
                </ul>
            </li>
        @endcanany

        <!-- Add more module items here as needed -->

        <!-- User & Role Permission Section Header -->
        <li class="accordion-item">
            <span class="accordion-item-title">ACCESS MANAGEMENT</span>
        </li>

        <!-- Users -->
        @canany(['user.index', 'user.create', 'user.edit', 'user.show'])
            <li class="accordion-item">
                <a href="#" class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#user"
                    aria-expanded="false" aria-controls="user">
                    <i class="bi bi-people-fill"></i>
                    <span class="me-auto">User Management</span>
                    <i class="bi bi-chevron-down"></i>
                </a>

                <ul id="user" class="accordion-collapse collapse" data-bs-parent="#dropdown-menu">
                    <li>
                        <x-link route="user.index" :checkActive="['user.index', 'user.show']" name="All Users" />
                    </li>
                    <li>
                        <x-link route="user.create" :checkActive="['user.create', 'user.edit']" name="Add New User" />
                    </li>
                </ul>
            </li>
        @endcanany

        <!-- Roles & Permissions -->
        @canany(['role.index', 'role.create', 'role.edit', 'role.show'])
            <li class="accordion-item">
                <a href="#" class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#role"
                    aria-expanded="false" aria-controls="role">
                    <i class="bi bi-shield-lock-fill"></i>
                    <span class="me-auto">Roles & Permissions</span>
                    <i class="bi bi-chevron-down"></i>
                </a>

                <ul id="role" class="accordion-collapse collapse" data-bs-parent="#dropdown-menu">
                    <li>
                        <x-link route="role.index" :checkActive="['role.index', 'role.show']" name="All Roles" />
                    </li>
                    <li>
                        <x-link route="role.create" :checkActive="['role.create', 'role.edit']" name="Create Role" />
                    </li>
                </ul>
            </li>
        @endcanany

    </ul>
    <!-- Sidebar Footer -->
    <div class="sidebar-footer">
        <div class="sidebar-version">Dada Dhaka Ltd</div>
    </div>
</aside>
<!-- End aside =================================== -->

<div id="aside-layer" onclick="toggleSidebar()"></div>
