@section('title', 'Meeting Dashboard')

<x-app-layout>
    @php
        $month = request('month', now()->month);
        $year = request('year', now()->year);

        // Sample stats
        $totalMeetings = 25;
        $departmentCount = 6;
        $pendingMeetings = 8;
        $activeUsers = 15;

        // Days of month
        $days = range(1, \Carbon\Carbon::create($year, $month)->daysInMonth);

        // Sample Daily Meetings by Type
        $meetingTypeDatasets = [
            [
                'label' => 'Physical',
                'backgroundColor' => 'rgba(226, 124, 34, 0.7)',
                'borderColor' => 'rgba(226, 124, 34, 1)',
                'borderWidth' => 1,
                'data' => array_map(fn() => rand(0,5), $days),
            ],
            [
                'label' => 'Virtual',
                'backgroundColor' => 'rgba(108, 117, 125, 0.7)',
                'borderColor' => 'rgba(108, 117, 125, 1)',
                'borderWidth' => 1,
                'data' => array_map(fn() => rand(0,5), $days),
            ]
        ];

        // Department-wise Monthly Meetings (sample)
        $monthlyDepartmentCounts = collect([
            ['name' => 'IT', 'count' => rand(1, 10)],
            ['name' => 'HR', 'count' => rand(1, 10)],
            ['name' => 'Finance', 'count' => rand(1, 10)],
            ['name' => 'Production', 'count' => rand(1, 10)],
            ['name' => 'Marketing', 'count' => rand(1, 10)],
            ['name' => 'Admin', 'count' => rand(1, 10)],
        ]);
    @endphp

    <div class="dashboard-container">
        <!-- Welcome Header -->
        <div class="dashboard-header">
            <div class="d-flex justify-content-between align-items-center flex-wrap">
                <div class="welcome-section">
                    <h1>Meeting Dashboard</h1>
                    <p class="welcome-text">
                        Welcome back, <span class="text-primary fw-semibold">{{ auth()->user()->name ?? 'Guest' }}</span>! Here's your meeting overview.
                    </p>
                </div>
                <div class="date-display">
                    <i class="bi bi-calendar3"></i>
                    <span>{{ now()->format('l, F j, Y') }}</span>
                </div>
            </div>
        </div>

        <!-- Stats Widgets -->
        <div class="stats-grid">
            @foreach ([
                ['label' => 'Total Meetings', 'icon' => 'bi-calendar-check', 'count' => $totalMeetings, 'color' => 'primary', 'trend' => '+12%'],
                ['label' => 'Departments', 'icon' => 'bi-building', 'count' => $departmentCount, 'color' => 'info', 'trend' => '+2'],
                ['label' => 'Pending Meetings', 'icon' => 'bi-hourglass-split', 'count' => $pendingMeetings, 'color' => 'warning', 'trend' => '-3'],
                ['label' => 'Active Users', 'icon' => 'bi-people', 'count' => $activeUsers, 'color' => 'success', 'trend' => '+5%'],
            ] as $widget)
                <div class="stats-card stats-{{ $widget['color'] }}">
                    <div class="stats-header">
                        <div class="stats-icon">
                            <i class="bi {{ $widget['icon'] }}"></i>
                        </div>
                        <span class="stats-trend {{ str_contains($widget['trend'], '-') ? 'trend-down' : '' }}">
                            {{ $widget['trend'] }}
                        </span>
                    </div>
                    <div class="stats-content">
                        <h3>{{ $widget['count'] }}</h3>
                        <p>{{ $widget['label'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Charts Row -->
        <div class="charts-grid">
            <!-- Daily Meetings by Type -->
            <div class="chart-card">
                <div class="chart-header">
                    <div class="d-flex justify-content-between align-items-center flex-wrap">
                        <div>
                            <h5>Daily Meetings by Type</h5>
                            <p>Overview of physical vs virtual meetings</p>
                        </div>
                        <div class="chart-controls">
                            <form method="GET" class="d-flex align-items-center gap-2 flex-wrap">
                                <select name="month" class="form-select">
                                    @for ($m = 1; $m <= 12; $m++)
                                        <option value="{{ $m }}" {{ $m == $month ? 'selected' : '' }}>
                                            {{ \Carbon\Carbon::create(null, $m, 1)->format('F') }}
                                        </option>
                                    @endfor
                                </select>
                                <select name="year" class="form-select">
                                    @for ($y = now()->year; $y >= now()->year - 5; $y--)
                                        <option value="{{ $y }}" {{ $y == $year ? 'selected' : '' }}>{{ $y }}</option>
                                    @endfor
                                </select>
                                <button type="submit" class="btn btn-primary btn-sm">
                                    <i class="bi bi-filter me-1"></i>Apply
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="chart-body">
                    <canvas id="meetingTypeChart"></canvas>
                </div>
            </div>

            <!-- Department Distribution -->
            <div class="chart-card">
                <div class="chart-header">
                    <div class="d-flex justify-content-between align-items-center flex-wrap">
                        <div>
                            <h5>Department Distribution</h5>
                            <p>Meeting count by department</p>
                        </div>
                        <div class="chart-controls">
                            <form method="GET" class="d-flex align-items-center gap-2 flex-wrap">
                                <select name="month" class="form-select">
                                    @for ($m = 1; $m <= 12; $m++)
                                        <option value="{{ $m }}" {{ $m == $month ? 'selected' : '' }}>
                                            {{ \Carbon\Carbon::create(null, $m, 1)->format('F') }}
                                        </option>
                                    @endfor
                                </select>
                                <select name="year" class="form-select">
                                    @for ($y = now()->year; $y >= now()->year - 5; $y--)
                                        <option value="{{ $y }}" {{ $y == $year ? 'selected' : '' }}>{{ $y }}</option>
                                    @endfor
                                </select>
                                <button type="submit" class="btn btn-primary btn-sm">
                                    <i class="bi bi-filter me-1"></i>Apply
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="chart-body">
                    <canvas id="departmentChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Content Row -->
        <div class="content-grid">
            <!-- Upcoming Meetings -->
            <div class="meetings-card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center flex-wrap">
                        <div>
                            <h5>Upcoming Meetings</h5>
                            <p>Your next scheduled meetings</p>
                        </div>
                        <a href="#" class="btn btn-primary btn-sm">
                            <i class="bi bi-plus-circle me-1"></i>New Meeting
                        </a>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Meeting Title</th>
                                <th class="text-center">Department</th>
                                <th class="text-center">Date & Time</th>
                                <th class="text-center">Participants</th>
                                <th class="text-end">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ([
                                ['title'=>'Project Kickoff', 'dept'=>'IT', 'date'=>'2025-10-10', 'time'=>'10:00 AM', 'participants'=>5, 'status'=>'Scheduled'],
                                ['title'=>'Design Review', 'dept'=>'Design', 'date'=>'2025-10-11', 'time'=>'02:00 PM', 'participants'=>3, 'status'=>'Pending'],
                                ['title'=>'Client Meeting', 'dept'=>'Sales', 'date'=>'2025-10-12', 'time'=>'11:00 AM', 'participants'=>4, 'status'=>'Scheduled'],
                                ['title'=>'Weekly Standup', 'dept'=>'IT', 'date'=>'2025-10-13', 'time'=>'09:00 AM', 'participants'=>6, 'status'=>'Completed'],
                                ['title'=>'Budget Review', 'dept'=>'Finance', 'date'=>'2025-10-14', 'time'=>'03:00 PM', 'participants'=>2, 'status'=>'Scheduled'],
                            ] as $meeting)
                                <tr>
                                    <td>
                                        <div class="meeting-title">
                                            <div class="meeting-icon">
                                                <i class="bi bi-calendar-event"></i>
                                            </div>
                                            <div class="meeting-info">
                                                <h6>{{ $meeting['title'] }}</h6>
                                                <small>Meeting room 3A</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <span class="department-badge">{{ $meeting['dept'] }}</span>
                                    </td>
                                    <td class="text-center">
                                        <div class="fw-medium">{{ \Carbon\Carbon::parse($meeting['date'])->format('M j') }}</div>
                                        <small class="text-muted">{{ $meeting['time'] }}</small>
                                    </td>
                                    <td class="text-center">
                                        <span class="participants-badge">
                                            <i class="bi bi-people me-1"></i>{{ $meeting['participants'] }}
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <span class="status-badge status-{{ strtolower($meeting['status']) }}">
                                            {{ $meeting['status'] }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="card-footer text-center">
                    <a href="#" class="view-all-link">
                        View All Meetings <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>

            <!-- Sidebar Content -->
            <div>
                <!-- Quick Actions -->
                <div class="sidebar-card">
                    <div class="card-header">
                        <h5>Quick Actions</h5>
                    </div>
                    <div class="card-body">
                        <div class="quick-actions-grid">
                            @foreach ([
                                ['icon' => 'bi-plus-circle', 'label' => 'New Meeting', 'color' => 'primary'],
                                ['icon' => 'bi-calendar-week', 'label' => 'Schedule', 'color' => 'success'],
                                ['icon' => 'bi-people', 'label' => 'Participants', 'color' => 'info'],
                                ['icon' => 'bi-graph-up', 'label' => 'Reports', 'color' => 'warning'],
                            ] as $action)
                                <a href="#" class="quick-action-btn">
                                    <div class="action-icon">
                                        <i class="bi {{ $action['icon'] }}"></i>
                                    </div>
                                    <p class="action-text">{{ $action['label'] }}</p>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Recent Activity -->
                <div class="sidebar-card">
                    <div class="card-header">
                        <h5>Recent Activity</h5>
                    </div>
                    <div class="card-body">
                        <div class="activity-timeline">
                            @foreach ([
                                ['time' => '2 min ago', 'activity' => 'New meeting scheduled', 'user' => 'You'],
                                ['time' => '1 hour ago', 'activity' => 'Meeting completed', 'user' => 'John Doe'],
                                ['time' => '3 hours ago', 'activity' => 'Participant added', 'user' => 'Sarah Wilson'],
                                ['time' => '5 hours ago', 'activity' => 'Meeting rescheduled', 'user' => 'Mike Johnson'],
                            ] as $activity)
                                <div class="activity-item">
                                    <div class="timeline-marker"></div>
                                    <div class="activity-content">
                                        <h6>{{ $activity['activity'] }}</h6>
                                        <div class="activity-meta">
                                            <small>by {{ $activity['user'] }}</small>
                                            <small class="activity-time">{{ $activity['time'] }}</small>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const dayLabels = {!! json_encode($days) !!};
            const meetingTypeDatasets = {!! json_encode($meetingTypeDatasets) !!};

            // Meeting Type Chart
            new Chart(document.getElementById('meetingTypeChart'), {
                type: 'bar',
                data: {
                    labels: dayLabels,
                    datasets: meetingTypeDatasets
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: { stepSize: 1 },
                            grid: { color: 'rgba(0,0,0,0.05)' }
                        },
                        x: {
                            grid: { display: false }
                        }
                    },
                    plugins: {
                        legend: {
                            position: 'top',
                            labels: {
                                usePointStyle: true,
                                padding: 20
                            }
                        }
                    }
                }
            });

            // Department Chart
            const deptLabels = {!! json_encode($monthlyDepartmentCounts->pluck('name')) !!};
            const deptData = {!! json_encode($monthlyDepartmentCounts->pluck('count')) !!};
            new Chart(document.getElementById('departmentChart'), {
                type: 'doughnut',
                data: {
                    labels: deptLabels,
                    datasets:[{
                        data: deptData,
                        backgroundColor: [
                            'rgba(226, 124, 34, 0.8)',
                            'rgba(108, 117, 125, 0.8)',
                            'rgba(40, 167, 69, 0.8)',
                            'rgba(0, 123, 255, 0.8)',
                            'rgba(111, 66, 193, 0.8)',
                            'rgba(253, 126, 20, 0.8)'
                        ],
                        borderWidth: 2,
                        borderColor: '#fff'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '65%',
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                usePointStyle: true,
                                padding: 15
                            }
                        }
                    }
                }
            });
        });
    </script>
</x-app-layout>
