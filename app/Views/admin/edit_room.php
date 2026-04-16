<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-warning text-white">
                <h4><i class="fas fa-edit"></i> Edit Room</h4>
            </div>
            <div class="card-body">
                <?php if(session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
                <?php endif; ?>
                
                <form action="/admin/rooms/update/<?= $room['id'] ?>" method="post">
                    <div class="mb-3">
                        <label class="form-label">Room Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" value="<?= $room['name'] ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Room Type <span class="text-danger">*</span></label>
                        <select name="type" class="form-control" required>
                            <option value="Cottage" <?= $room['type'] == 'Cottage' ? 'selected' : '' ?>>Cottage</option>
                            <option value="Deluxe" <?= $room['type'] == 'Deluxe' ? 'selected' : '' ?>>Deluxe</option>
                            <option value="Standard" <?= $room['type'] == 'Standard' ? 'selected' : '' ?>>Standard</option>
                            <option value="Suite" <?= $room['type'] == 'Suite' ? 'selected' : '' ?>>Suite</option>
                            <option value="Villa" <?= $room['type'] == 'Villa' ? 'selected' : '' ?>>Villa</option>
                            <option value="Family" <?= $room['type'] == 'Family' ? 'selected' : '' ?>>Family Room</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Price per Night (₱) <span class="text-danger">*</span></label>
                        <input type="number" name="price" class="form-control" value="<?= $room['price'] ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Capacity (Persons) <span class="text-danger">*</span></label>
                        <input type="number" name="capacity" class="form-control" value="<?= $room['capacity'] ?>" required>
                    </div>
                    
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-warning">
                            <i class="fas fa-update"></i> Update Room
                        </button>
                        <a href="/admin/rooms" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>