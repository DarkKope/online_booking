<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Manage Rooms</h2>
    <a href="/admin/rooms/create" class="btn btn-primary">
        <i class="fas fa-plus-circle"></i> Add New Room
    </a>
</div>

<div class="card">
    <div class="card-body">
        <?php if(session()->getFlashdata('message')): ?>
            <div class="alert alert-success"><?= session()->getFlashdata('message') ?></div>
        <?php endif; ?>
        
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Room Name</th>
                        <th>Type</th>
                        <th>Price</th>
                        <th>Capacity</th>
                        <th>Status</th>
                        <th>Booked By</th>
                        <th>Booked Dates</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($rooms)): ?>
                        <?php foreach($rooms as $room): ?>
                        <tr>
                            <td><?= $room['id'] ?></td>
                            <td><?= $room['name'] ?></td>
                            <td><?= $room['type'] ?></td>
                            <td>₱<?= number_format($room['price']) ?></td>
                            <td><?= $room['capacity'] ?> persons</td>
                            <td>
                                <span class="badge <?= $room['status'] == 'available' ? 'bg-success' : 'bg-danger' ?>">
                                    <?= ucfirst($room['status']) ?>
                                </span>
                             </td>
                            <td>
                                <?php if(!empty($room['booked_by_name'])): ?>
                                    <strong><?= $room['booked_by_name'] ?></strong><br>
                                    <small><?= $room['booked_by_email'] ?></small>
                                <?php else: ?>
                                    <span class="text-muted">—</span>
                                <?php endif; ?>
                             </td>
                            <td>
                                <?php if(!empty($room['check_in']) && !empty($room['check_out'])): ?>
                                    📅 <?= date('M d', strtotime($room['check_in'])) ?> - <?= date('M d', strtotime($room['check_out'])) ?>
                                <?php else: ?>
                                    <span class="text-muted">—</span>
                                <?php endif; ?>
                             </td>
                            <td>
                                <a href="/admin/rooms/edit/<?= $room['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                                <a href="/admin/rooms/delete/<?= $room['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete?')">Delete</a>
                             </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>