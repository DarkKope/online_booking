<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2 class="text-dark mb-1">
                    <i class="fas fa-calendar-check text-danger"></i> Currently Booked Rooms
                </h2>
                <p class="text-muted">View all rooms that are currently reserved</p>
            </div>
            <div>
                <a href="/dashboard" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to Dashboard
                </a>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header bg-danger text-white">
        <h5><i class="fas fa-calendar-check"></i> Currently Booked Rooms (<?= $totalBooked ?> booked)</h5>
    </div>
    <div class="card-body">
        <?php if(session()->getFlashdata('message')): ?>
            <div class="alert alert-success"><?= session()->getFlashdata('message') ?></div>
        <?php endif; ?>
        
        <?php if(!empty($bookedRooms)): ?>
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>Room</th>
                            <th>Booked By</th>
                            <th>Email</th>
                            <th>Check In</th>
                            <th>Check Out</th>
                            <th>Guests</th>
                            <th>Total Price</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($bookedRooms as $booking): ?>
                        <tr>
                            <td><strong><?= $booking['room_name'] ?></strong></small></td>
                            <td><?= $booking['booked_by_name'] ?></small></small></td>
                            <td><?= $booking['booked_by_email'] ?></small></small></td>
                            <td><?= date('M d, Y', strtotime($booking['check_in'])) ?></small></small></td>
                            <td><?= date('M d, Y', strtotime($booking['check_out'])) ?></small></small></small></small></small></small></small></small></small></small></small></td>
                            <td><?= $booking['guests'] ?> persons</small></small></small></small></small></small></small></small></small></small></small></td>
                            <td>₱<?= number_format($booking['total_price']) ?></small></small></small></small></small></small></small></small></small></small></small></td>
                            <td>
                                <a href="/booked/details/<?= $booking['id'] ?>" class="btn btn-info btn-sm">
                                    <i class="fas fa-eye"></i> View
                                </a>
                            </small></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="text-center py-5">
                <i class="fas fa-calendar-times fa-4x text-muted mb-3"></i>
                <h5>No rooms currently booked</h5>
                <p class="text-muted">All rooms are available for reservation.</p>
                <a href="/rooms" class="btn btn-primary mt-2">
                    <i class="fas fa-hotel"></i> Browse Rooms
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>