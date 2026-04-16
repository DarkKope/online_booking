<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-info text-white">
                <h4><?= $room['name'] ?? $room['room_name'] ?? 'Room Details' ?></h4>
            </div>
            <div class="card-body">
                <p><strong>Type:</strong> <?= $room['type'] ?? $room['room_type'] ?? 'N/A' ?></p>
                <p><strong>Price:</strong> ₱<?= number_format($room['price'] ?? 0) ?>/night</p>
                <p><strong>Capacity:</strong> <?= $room['capacity'] ?? 0 ?> persons</p>
                <p><strong>Status:</strong> 
                    <span class="badge <?= ($room['status'] ?? 'available') == 'available' ? 'bg-success' : 'bg-danger' ?>">
                        <?= strtoupper($room['status'] ?? 'available') ?>
                    </span>
                </p>
                
                <?php if(($room['status'] ?? 'available') == 'available'): ?>
                    <button class="btn btn-success w-100" onclick="location.href='/bookings/create/<?= $room['id'] ?>'">
                        Book Now
                    </button>
                <?php endif; ?>
                
                <a href="/dashboard" class="btn btn-secondary w-100 mt-2">Back to Dashboard</a>
            </div>
        </div>
    </div>
</div>