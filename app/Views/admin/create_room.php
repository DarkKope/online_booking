<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h4><i class="fas fa-plus-circle"></i> Add New Room</h4>
            </div>
            <div class="card-body">
                <?php if(session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
                <?php endif; ?>
                
                <form action="/admin/rooms/store" method="post">
                    <div class="mb-3">
                        <label class="form-label">Room Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" required placeholder="e.g., Beach Cottage">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Room Type <span class="text-danger">*</span></label>
                        <select name="type" class="form-control" required>
                            <option value="">Select Type</option>
                            <option value="Cottage">Cottage</option>
                            <option value="Deluxe">Deluxe</option>
                            <option value="Standard">Standard</option>
                            <option value="Suite">Suite</option>
                            <option value="Villa">Villa</option>
                            <option value="Family">Family Room</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Price per Night (₱) <span class="text-danger">*</span></label>
                        <input type="number" name="price" class="form-control" required placeholder="e.g., 2500">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Capacity (Persons) <span class="text-danger">*</span></label>
                        <input type="number" name="capacity" class="form-control" required placeholder="e.g., 4">
                    </div>
                    
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Save Room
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