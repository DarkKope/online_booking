<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h4>Add New Room</h4>
            </div>
            <div class="card-body">
                <form action="/admin/rooms/store" method="post">
                    <div class="mb-3">
                        <label>Room Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Room Type</label>
                        <select name="type" class="form-control" required>
                            <option value="Cottage">Cottage</option>
                            <option value="Deluxe">Deluxe</option>
                            <option value="Standard">Standard</option>
                            <option value="Suite">Suite</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Price per Night</label>
                        <input type="number" name="price" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Capacity</label>
                        <input type="number" name="capacity" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Save Room</button>
                    <a href="/rooms" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</div>