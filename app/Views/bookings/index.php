<div class="row mb-4">
    <div class="col-12">
        <h2 class="text-white">Total Bookings</h2>
        <p class="text-white">View all booking records</p>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <?php if(empty($bookings)): ?>
            <div class="text-center py-5">
                <i class="fas fa-calendar-times fa-4x text-muted mb-3"></i>
                <h5>No bookings found</h5>
                <a href="/rooms" class="btn btn-primary mt-3">Browse Rooms</a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>Room</th>
                            <th>Guest Name</th>
                            <th>Email</th>
                            <th>Check In</th>
                            <th>Check Out</th>
                            <th>Guests</th>
                            <th>Total Price</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($bookings as $booking): ?>
                        <tr>
                            <td><strong><?= $booking['room_name'] ?? 'Room' ?></strong></td>
                            <td><?= $booking['guest_name'] ?? $booking['booked_by_name'] ?? 'N/A' ?></td>
                            <td><?= $booking['guest_email'] ?? $booking['booked_by_email'] ?? 'N/A' ?></td>
                            <td><?= date('M d, Y', strtotime($booking['check_in'])) ?></td>
                            <td><?= date('M d, Y', strtotime($booking['check_out'])) ?></td>
                            <td><?= $booking['guests'] ?> person(s)</td>
                            <td>₱<?= number_format($booking['total_price']) ?></td>
                            <td><span class="badge bg-success">CONFIRMED</span></td>
                            <td>
                                <?php if($booking['check_in'] >= date('Y-m-d')): ?>
                                <button onclick="if(confirm('Cancel this booking?')) window.location.href='/bookings/cancel/<?= $booking['id'] ?>'" 
                                        class="btn btn-danger btn-sm">
                                    Cancel
                                </button>
                                <?php else: ?>
                                    <span class="text-muted">Completed</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <!-- Total Bookings Count -->
            <div class="mt-3 text-end">
                <strong>Total Bookings: <?= count($bookings) ?></strong>
            </div>
        <?php endif; ?>
    </div>
</div>