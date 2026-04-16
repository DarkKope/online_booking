<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Winnie's Resort</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f7fb;
        }
        
        /* Simple Header */
        .admin-header {
            background: white;
            padding: 20px 0;
            border-bottom: 1px solid #e0e0e0;
            margin-bottom: 30px;
        }
        
        .admin-header h2 {
            font-size: 24px;
            font-weight: 600;
            color: #2c3e50;
            margin: 0;
        }
        
        .admin-header p {
            color: #7f8c8d;
            margin: 5px 0 0;
            font-size: 14px;
        }
        
        /* Stats Cards */
        .stat-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            text-align: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            transition: all 0.3s ease;
            margin-bottom: 20px;
        }
        
        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        
        .stat-icon {
            font-size: 2rem;
            margin-bottom: 10px;
        }
        
        .stat-number {
            font-size: 2rem;
            font-weight: 700;
            color: #2c3e50;
        }
        
        .stat-label {
            color: #7f8c8d;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        /* Table */
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            overflow: hidden;
        }
        
        .card-header {
            background: white;
            border-bottom: 1px solid #e0e0e0;
            padding: 15px 20px;
            font-weight: 600;
        }
        
        .table {
            margin-bottom: 0;
        }
        
        .table th {
            background: #f8f9fa;
            border-bottom: 2px solid #e0e0e0;
            color: #2c3e50;
            font-weight: 600;
        }
        
        .badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-weight: 500;
        }
        
        .badge-admin {
            background: #f39c12;
            color: white;
        }
        
        .badge-customer {
            background: #95a5a6;
            color: white;
        }
        
        .btn-sm {
            padding: 5px 12px;
            border-radius: 6px;
        }
        
        /* Empty state */
        .empty-state {
            text-align: center;
            padding: 40px;
            color: #95a5a6;
        }
        
        .empty-state i {
            font-size: 3rem;
            margin-bottom: 15px;
            opacity: 0.5;
        }
    </style>
</head>
<body>
    <div class="admin-header">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2><i class="fas fa-chalkboard-user me-2" style="color: #3498db;"></i> Admin Dashboard</h2>
                    <p>Manage your resort efficiently</p>
                </div>
                <div>
                    <a href="/dashboard" class="btn btn-outline-secondary btn-sm">
                        <i class="fas fa-arrow-left"></i> Back to Dashboard
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <!-- Statistics Cards -->
        <div class="row">
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-hotel" style="color: #3498db;"></i>
                    </div>
                    <div class="stat-number"><?= $totalRooms ?? 0 ?></div>
                    <div class="stat-label">Total Rooms</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-check-circle" style="color: #2ecc71;"></i>
                    </div>
                    <div class="stat-number"><?= $availableRooms ?? 0 ?></div>
                    <div class="stat-label">Available Rooms</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-calendar-check" style="color: #e74c3c;"></i>
                    </div>
                    <div class="stat-number"><?= $totalBookings ?? 0 ?></div>
                    <div class="stat-label">Total Bookings</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-users" style="color: #9b59b6;"></i>
                    </div>
                    <div class="stat-number"><?= $totalUsers ?? 0 ?></div>
                    <div class="stat-label">Total Users</div>
                </div>
            </div>
        </div>

        <!-- Users Table Only - Room Management and Reports REMOVED -->
        <div class="card">
            <div class="card-header">
                <i class="fas fa-users me-2" style="color: #3498db;"></i> Registered Users
                <span class="badge bg-secondary ms-2"><?= $totalUsers ?? 0 ?> total</span>
            </div>
            <div class="card-body p-0">
                <?php if(empty($users)): ?>
                    <div class="empty-state">
                        <i class="fas fa-user-slash"></i>
                        <h5>No users found</h5>
                        <p class="text-muted">Users will appear here once they register</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($users as $user): ?>
                                <tr>
                                    <td><?= $user['id'] ?></td>
                                    <td>
                                        <i class="fas fa-user-circle me-2" style="color: #3498db;"></i>
                                        <?= $user['name'] ?>
                                    </td>
                                    <td><?= $user['email'] ?></small></small></small></small></small></small></small></small></small></small></small></small></small></small></small></small></small></small></small></small></small></small></small></small></small></small></small></small></small></small></small></small></small></small></small></small></small></small></small></small></small></small></small></small></small></small></small></small></small></small></small></td>
                                    <td>
                                        <span class="badge <?= $user['role'] == 'admin' ? 'badge-admin' : 'badge-customer' ?>">
                                            <?= ucfirst($user['role']) ?>
                                        </span>
                                     </small></td>
                                    <td>
                                        <?php if($user['id'] != session()->get('id')): ?>
                                            <a href="/admin/users/delete/<?= $user['id'] ?>" 
                                               class="btn btn-danger btn-sm" 
                                               onclick="return confirm('Delete this user?')">
                                                <i class="fas fa-trash-alt"></i> Delete
                                            </a>
                                        <?php else: ?>
                                            <span class="text-muted">
                                                <i class="fas fa-check-circle"></i> Current User
                                            </span>
                                        <?php endif; ?>
                                     </small></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </small></small></small></small></small></small></small></small></small></small></small></small></small></small></small></small></small></small></small></small></small></small></small></small></small></small></small></small></small></small></small></small></small></small></small></small></small></small></small></small></small></small></small></small></small></small></small></small></small></small></small>>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- ROOM MANAGEMENT AND REPORTS & ANALYTICS SECTIONS REMOVED -->
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>