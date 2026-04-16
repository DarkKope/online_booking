<div class="row mb-4">
    <div class="col-12">
        <h2>Booking Logs</h2>
        <p>View all booking activities and history</p>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <?php if(session()->getFlashdata('message')): ?>
            <div class="alert alert-success"><?= session()->getFlashdata('message') ?></div>
        <?php endif; ?>
        
        <?php if(empty($logs)): ?>
            <div class="text-center py-5">
                <i class="fas fa-history fa-4x text-muted mb-3"></i>
                <h5>No logs found yet.</h5>
                <p class="text-muted">Logs will appear when users make bookings or cancel reservations.</p>
                <div class="alert alert-info mt-3">
                    <strong>How to create logs:</strong><br>
                    1. Login as a customer<br>
                    2. Book a room<br>
                    3. Check this page again
                </div>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>User</th>
                            <th>Action</th>
                            <th>Details</th>
                            <th>Date & Time</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($logs as $log): ?>
                        <tr>
                            <td><?= $log['id'] ?></td>
                            <td><strong><?= $log['user_name'] ?? 'System' ?></strong></td>
                            <td>
                                <span class="badge <?= $log['action'] == 'created' ? 'bg-success' : 'bg-danger' ?>">
                                    <?= ucfirst($log['action']) ?>
                                </span>
                            </td>
                            <td><?= $log['details'] ?></td>
                            <td><?= date('M d, Y h:i A', strtotime($log['created_at'])) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>