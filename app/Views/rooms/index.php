<div class="row mb-4">
    <div class="col-12">
        <h2 class="text-white">All Rooms & Cottages</h2>
        <p class="text-white">Browse all our accommodations</p>
    </div>
</div>

<div class="row">
    <?php if(isset($rooms) && !empty($rooms)): ?>
        <?php foreach($rooms as $room): ?>
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <h4 class="card-title"><?= $room['name'] ?? $room['room_name'] ?? 'Room Name' ?></h4>
                    
                    <?php if(($room['status'] ?? 'available') == 'available'): ?>
                        <span class="badge bg-success mb-3">AVAILABLE</span>
                    <?php else: ?>
                        <span class="badge bg-danger mb-3">BOOKED</span>
                        <?php if(!empty($room['check_in']) && !empty($room['check_out'])): ?>
                            <small class="d-block text-muted">
                                📅 <?= date('M d', strtotime($room['check_in'])) ?> - <?= date('M d', strtotime($room['check_out'])) ?>
                            </small>
                        <?php endif; ?>
                    <?php endif; ?>
                    
                    <p class="card-text">
                        <strong><i class="fas fa-tag"></i> Type:</strong> <?= $room['type'] ?? $room['room_type'] ?? 'N/A' ?><br>
                        <strong><i class="fas fa-money-bill"></i> Price:</strong> <span class="price-tag">₱<?= number_format($room['price'] ?? 0) ?></span>/night<br>
                        <strong><i class="fas fa-users"></i> Capacity:</strong> <?= $room['capacity'] ?? 0 ?> persons
                    </p>
                    
                    <div class="d-grid gap-2">
                        <button class="btn btn-info" onclick="window.location.href='/rooms/view/<?= $room['id'] ?>'">
                            <i class="fas fa-eye"></i> View Details
                        </button>
                        
                        <?php if(($room['status'] ?? 'available') == 'available'): ?>
                            <button class="btn btn-success" onclick="window.location.href='/bookings/create/<?= $room['id'] ?>'">
                                <i class="fas fa-calendar-check"></i> Book Now
                            </button>
                        <?php else: ?>
                            <button class="btn btn-secondary" disabled>
                                <i class="fas fa-times-circle"></i> Not Available
                            </button>
                        <?php endif; ?>
                        
                        <?php if(session()->get('role') == 'admin'): ?>
                            <div class="btn-group mt-2">
                                <button class="btn btn-warning btn-sm" onclick="window.location.href='/admin/rooms/edit/<?= $room['id'] ?>'">
                                    <i class="fas fa-edit"></i> Edit
                                </button>
                                <button class="btn btn-danger btn-sm" onclick="if(confirm('Delete this room?')) window.location.href='/admin/rooms/delete/<?= $room['id'] ?>'">
                                    <i class="fas fa-trash"></i> Delete
                                </button>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="col-12">
            <div class="alert alert-info text-center">
                <i class="fas fa-info-circle"></i> No rooms available yet.
                <?php if(session()->get('role') == 'admin'): ?>
                    <br><a href="/admin/rooms/create" class="btn btn-primary mt-3">Add Your First Room</a>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
</div>

<div class="text-center mt-4">
    <a href="/dashboard" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Back to Dashboard
    </a>
</div>