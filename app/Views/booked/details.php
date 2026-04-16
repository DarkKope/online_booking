<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="text-dark">
                <i class="fas fa-info-circle text-info"></i> Booking Details
            </h2>
            <a href="/booked" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to Booked Rooms
            </a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5>Room Information</h5>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <tr><th>Room Name</th><td><?= $booking['room_name'] ?></td></tr>
                    <tr><th>Room Type</th><td><?= $booking['type'] ?></td></tr>
                    <tr><th>Price per Night</th><td>₱<?= number_format($booking['price']) ?></td></tr>
                    <tr><th>Capacity</th><td><?= $booking['capacity'] ?> persons</td></tr>
                </table>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-success text-white">
                <h5>Booking Information</h5>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <tr><th>Booked By</th><td><?= $booking['booked_by_name'] ?></td></tr>
                    <tr><th>Email</th><td><?= $booking['booked_by_email'] ?></td></tr>
                    <tr><th>Check In</th><td><?= date('F d, Y', strtotime($booking['check_in'])) ?></td></tr>
                    <tr><th>Check Out</th><td><?= date('F d, Y', strtotime($booking['check_out'])) ?></td></tr>
                    <tr><th>Guests</th><td><?= $booking['guests'] ?> persons</td></tr>
                    <tr><th>Total Price</th><td class="fw-bold text-success">₱<?= number_format($booking['total_price']) ?></td></tr>
                </table>
            </div>
        </div>
    </div>
</div>