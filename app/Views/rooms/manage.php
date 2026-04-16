<div class="row mb-4">
    <div class="col-12">
        <h2 class="text-white">Manage Rooms</h2>
        <a href="/admin/rooms/create" class="btn btn-success mb-3">
            <i class="fas fa-plus-circle"></i> Add New Room
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Type</th>
                        <th>Price</th>
                        <th>Capacity</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($rooms as $room): ?>
                    <tr>
                        <td><?= $room['id'] ?></td>
                        <td><?= $room['name'] ?? $room['room_name'] ?></td>
                        <td><?= $room['type'] ?? $room['room_type'] ?></td>
                        <td>₱<?= number_format($room['price'] ?? 0) ?></td>
                        <td><?= $room['capacity'] ?? 0 ?></td>
                        <td>
                            <span class="badge <?= ($room['status'] ?? 'available') == 'available' ? 'bg-success' : 'bg-danger' ?>">
                                <?= $room['status'] ?? 'available' ?>
                            </span>
                        </td>
                        <td>
                            <button class="btn btn-warning btn-sm" onclick="location.href='/admin/rooms/edit/<?= $room['id'] ?>'">
                                Edit
                            </button>
                            <button class="btn btn-danger btn-sm" onclick="if(confirm('Delete?')) location.href='/admin/rooms/delete/<?= $room['id'] ?>'">
                                Delete
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>