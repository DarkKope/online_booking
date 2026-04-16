<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-warning">
                <h4>Edit Room</h4>
            </div>
            <div class="card-body">
                <form action="/admin/rooms/update/<?= $room['id'] ?>" method="post">
                    <div class="mb-3">
                        <label>Room Name</label>
                        <input type="text" name="name" class="form-control" value="<?= $room['name'] ?>" required>
                    </div>
                    <div class="mb-3">
                        <label>Room Type</label>
                        <select name="type" class="form-control" required>
                            <option value="Cottage" <?= $room['type'] == 'Cottage' ? 'selected' : '' ?>>Cottage</option>
                            <option value="Deluxe" <?= $room['type'] == 'Deluxe' ? 'selected' : '' ?>>Deluxe</option>
                            <option value="Standard" <?= $room['type'] == 'Standard' ? 'selected' : '' ?>>Standard</option>
                            <option value="Suite" <?= $room['type'] == 'Suite' ? 'selected' : '' ?>>Suite</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Price per Night</label>
                        <input type="number" name="price" class="form-control" value="<?= $room['price'] ?>" required>
                    </div>
                    <div class="mb-3">
                        <label>Capacity</label>
                        <input type="number" name="capacity" class="form-control" value="<?= $room['capacity'] ?>" required>
                    </div>
                    <button type="submit" class="btn btn-warning">Update Room</button>
                    <a href="/rooms" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</div>