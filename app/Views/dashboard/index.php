<div class="container mt-4">
    <!-- Welcome Message -->
    <div class="row mb-4">
        <div class="col-12 text-center">
            <h2 class="welcome-title">Welcome, <?= session()->get('name') ?>!</h2>
            <p class="welcome-subtitle">Manage your resort bookings easily</p>
            <?php if(session()->get('role') == 'admin'): ?>
                <span class="badge bg-warning text-dark">Administrator</span>
            <?php endif; ?>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-4 mb-3">
            <div class="card text-center" onclick="location.href='/rooms'" style="cursor: pointer;">
                <div class="card-body">
                    <i class="fas fa-hotel fa-2x mb-2 text-primary"></i>
                    <h2 class="mb-0 stat-number"><?= $totalRooms ?? 0 ?></h2>
                    <p class="stat-label">Total Rooms</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card text-center" onclick="location.href='/rooms'" style="cursor: pointer;">
                <div class="card-body">
                    <i class="fas fa-check-circle fa-2x mb-2 text-success"></i>
                    <h2 class="mb-0 stat-number"><?= $availableRooms ?? 0 ?></h2>
                    <p class="stat-label">Available Rooms</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card text-center" onclick="location.href='/bookings'" style="cursor: pointer;">
                <div class="card-body">
                    <i class="fas fa-calendar-check fa-2x mb-2 text-warning"></i>
                    <h2 class="mb-0 stat-number"><?= $totalBookings ?? 0 ?></h2>
                    <p class="stat-label">Total Bookings</p>
                    <!-- "0 unique rooms" REMOVED - no longer shows -->
                </div>
            </div>
        </div>
    </div>

    <!-- Admin Panel (only for admin) -->
    <?php if(session()->get('role') == 'admin'): ?>
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-warning">
                    <h5 class="mb-0 admin-panel-title">Admin Panel</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-2">
                            <a href="/admin/rooms/create" class="btn btn-primary w-100">
                                <i class="fas fa-plus"></i> Add Room
                            </a>
                        </div>
                        <div class="col-md-6 mb-2">
                            <a href="/admin/rooms" class="btn btn-info w-100 text-white">
                                <i class="fas fa-edit"></i> Manage Rooms
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<style>
    .welcome-title {
        font-size: 2rem;
        font-weight: 600;
        color: #000 !important;
        margin-bottom: 10px;
    }
    
    .welcome-subtitle {
        color: #333 !important;
        font-size: 1rem;
    }
    
    .stat-number {
        font-size: 2rem;
        font-weight: 700;
        color: #000 !important;
    }
    
    .stat-label {
        color: #555 !important;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    
    .admin-panel-title {
        color: #000 !important;
        font-weight: 600;
    }
    
    .card {
        border: none;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        transition: transform 0.2s;
        background: white;
    }
    
    .card:hover {
        transform: translateY(-3px);
    }
    
    .btn-primary {
        background: #3498db;
        border: none;
    }
    
    .btn-primary:hover {
        background: #2980b9;
    }
    
    .btn-info {
        background: #17a2b8;
        border: none;
    }
    
    .btn-info:hover {
        background: #138496;
    }
    
    .badge {
        padding: 5px 12px;
    }
</style>