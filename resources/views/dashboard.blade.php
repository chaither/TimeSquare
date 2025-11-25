<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <div class="dashboard-layout">
        <div class="sidebar">
            <div class="logo">
                <!-- Placeholder for logo -->
                <img src="/img/time-square-logo.png" alt="City Time Square Logo">
            </div>
            <nav>
                <ul>
                    <li><a href="#" class="active"><i class="fas fa-chart-line"></i> Dashboard</a></li>
                    <li><a href="#"><i class="fas fa-building"></i> Unit Management</a></li>
                    <li><a href="#"><i class="fas fa-file-invoice"></i> Billings</a></li>
                    <li><a href="#"><i class="fas fa-chart-pie"></i> Reports</a></li>
                    <li><a href="#"><i class="fas fa-users"></i> User Management</a></li>
                </ul>
            </nav>
        </div>
        <div class="main-content">
            <div class="header">
                <h1>DASHBOARD</h1>
                <div class="user-profile">
                    <div class="icon-group">
                        <i class="fas fa-bell"></i>
                        <i class="fas fa-cog"></i>
                    </div>
                    <!-- Placeholder for user profile image -->
                    <img src="/img/user-avatar.png" alt="User Avatar">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" style="background: none; border: none; color: #666; cursor: pointer; margin-left: 15px;"><i class="fas fa-sign-out-alt"></i></button>
                    </form>
                </div>
            </div>

            <div class="kpi-cards">
                <div class="kpi-card">
                    <div class="label">OCCUPANCY</div>
                    <div class="value">92%</div>
                </div>
                <div class="kpi-card">
                    <div class="label">MONTHLY REVENUE</div>
                    <div class="value">92%</div>
                    <div class="sub-value">/P1.2M</div>
                </div>
                <div class="kpi-card">
                    <div class="label">UNITS AVAILABLE</div>
                    <div class="value">15</div>
                    <div class="sub-value">/ 15</div>
                </div>
            </div>

            <div class="dashboard-sections">
                <div class="recent-notifications">
                    <h3>RECENT NOTIFICATIONS</h3>
                    <ul>
                        <li>CONTRACT RENEWAL - UNIT 305</li>
                        <li>OVERDUE PAYMENT - UNIT 101</li>
                        <li>NEW RESERVATIONS - WAREHOUSE D2</li>
                    </ul>
                </div>
                <div class="revenue-trends">
                    <h3>REVENUE TRENDS</h3>
                    <!-- Placeholder for chart -->
                    <img src="/img/revenue-trends.png" alt="Revenue Trends Chart" style="max-width: 100%; height: auto;">
                </div>
            </div>

            <div class="lease-expiration-tracker">
                <h3>LEASE EXPIRATION TRACKER</h3>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Tenant name</th>
                            <th>Unit</th>
                            <th>Expiration Date</th>
                            <th>Status</th>
                            <th>SGT</th>
                            <th>Aging</th>
                            <th>Contract</th>
                            <th>Notes</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>TOKTOGAOINK</td>
                            <td>1F B-201</td>
                            <td>Jan 30, 2025</td>
                            <td><span class="status-expiring">Expiring</span></td>
                            <td>—</td>
                            <td>M01</td>
                            <td>M01</td>
                            <td><button>Send Renewal Offer</button></td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td>Limehills Technology Inc.</td>
                            <td>1F B-202</td>
                            <td>Dec 5, 2023</td>
                            <td><span class="status-expired">Expired</span></td>
                            <td>M01</td>
                            <td>M03</td>
                            <td>M03</td>
                            <td><button>Schedule Meeting</button></td>
                        </tr>
                        <tr>
                            <td>3</td>
                            <td>BDRL LAW OFFICES</td>
                            <td>1F B-203</td>
                            <td>Oct 10, 2024</td>
                            <td><span class="status-expired">Expired</span></td>
                            <td>M01</td>
                            <td>M03</td>
                            <td>M03</td>
                            <td><button>Prepare Turnover</button></td>
                        </tr>
                        <tr>
                            <td>4</td>
                            <td>DR. Humba</td>
                            <td>1F B-204</td>
                            <td>Nov 30, 2025</td>
                            <td><span class="status-active">Active</span></td>
                            <td>—</td>
                            <td>—</td>
                            <td>None</td>
                            <td></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <footer>
                <p>© Leasing Management System • All Rights Reserved. • Powered By <a href="#">Limehills</a></p>
            </footer>
        </div>
    </div>
</body>
</html>
