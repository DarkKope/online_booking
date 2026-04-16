<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-success text-white">
                <h4><i class="fas fa-calendar-plus"></i> Book: <?= $room['name'] ?? $room['room_name'] ?? 'Room' ?></h4>
            </div>
            <div class="card-body">
                <div class="alert alert-info">
                    <strong>Room Details:</strong><br>
                    <strong>Price:</strong> ₱<?= number_format($room['price'] ?? 0) ?> per night<br>
                    <strong>Max Capacity:</strong> <?= $room['capacity'] ?? 0 ?> persons
                </div>
                
                <!-- Show existing bookings -->
                <?php if(!empty($existingBookings)): ?>
                <div class="alert alert-warning">
                    <strong><i class="fas fa-calendar-times"></i> Already Booked Dates:</strong><br>
                    <?php foreach($existingBookings as $booking): ?>
                        📅 <?= date('M d, Y', strtotime($booking['check_in'])) ?> - <?= date('M d, Y', strtotime($booking['check_out'])) ?><br>
                    <?php endforeach; ?>
                    <small>Please choose different dates.</small>
                </div>
                <?php endif; ?>
                
                <div id="availabilityMessage"></div>
                
                <form action="/bookings/store" method="post" id="bookingForm">
                    <input type="hidden" name="room_id" value="<?= $room['id'] ?>">
                    
                    <div class="mb-3">
                        <label class="form-label">Check-in Date</label>
                        <input type="date" name="check_in" id="check_in" class="form-control" min="<?= date('Y-m-d') ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Check-out Date</label>
                        <input type="date" name="check_out" id="check_out" class="form-control" min="<?= date('Y-m-d', strtotime('+1 day')) ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Number of Guests</label>
                        <input type="number" name="guests" id="guests" class="form-control" min="1" max="<?= $room['capacity'] ?? 0 ?>" required>
                        <small class="text-muted">Maximum <?= $room['capacity'] ?? 0 ?> persons</small>
                    </div>
                    
                    <div id="priceDisplay" class="alert alert-success" style="display: none;">
                        <strong>Total Price:</strong> ₱<span id="totalPrice">0</span>
                    </div>
                    
                    <button type="submit" class="btn btn-success w-100" id="bookBtn" disabled>
                        <i class="fas fa-check-circle"></i> Confirm Booking
                    </button>
                    <a href="/rooms" class="btn btn-secondary w-100 mt-2">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    const checkIn = document.getElementById('check_in');
    const checkOut = document.getElementById('check_out');
    const guests = document.getElementById('guests');
    const bookBtn = document.getElementById('bookBtn');
    const priceDisplay = document.getElementById('priceDisplay');
    const totalPriceSpan = document.getElementById('totalPrice');
    const availabilityMessage = document.getElementById('availabilityMessage');
    const roomPrice = <?= $room['price'] ?? 0 ?>;
    const roomCapacity = <?= $room['capacity'] ?? 0 ?>;
    const roomId = <?= $room['id'] ?? 0 ?>;
    
    // Set min dates
    const today = new Date().toISOString().split('T')[0];
    checkIn.min = today;
    
    checkIn.addEventListener('change', function() {
        const selectedDate = new Date(checkIn.value);
        const nextDay = new Date(selectedDate);
        nextDay.setDate(selectedDate.getDate() + 1);
        checkOut.min = nextDay.toISOString().split('T')[0];
        if (checkOut.value && checkOut.value <= checkIn.value) {
            checkOut.value = '';
        }
        checkAvailability();
    });
    
    checkOut.addEventListener('change', checkAvailability);
    
    function calculatePrice() {
        if (checkIn.value && checkOut.value) {
            const start = new Date(checkIn.value);
            const end = new Date(checkOut.value);
            const days = Math.ceil((end - start) / (1000 * 60 * 60 * 24));
            
            if (days > 0) {
                const total = roomPrice * days;
                totalPriceSpan.textContent = total.toLocaleString();
                priceDisplay.style.display = 'block';
                return days;
            }
        }
        priceDisplay.style.display = 'none';
        return 0;
    }
    
    function checkAvailability() {
        if (!checkIn.value || !checkOut.value) {
            availabilityMessage.innerHTML = '';
            bookBtn.disabled = true;
            return;
        }
        
        fetch('/bookings/checkAvailability', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `room_id=${roomId}&check_in=${checkIn.value}&check_out=${checkOut.value}`
        })
        .then(response => response.json())
        .then(data => {
            if (data.available) {
                availabilityMessage.innerHTML = '<div class="alert alert-success">✅ ' + data.message + '</div>';
                bookBtn.disabled = false;
                calculatePrice();
            } else {
                availabilityMessage.innerHTML = '<div class="alert alert-danger">❌ ' + data.message + '</div>';
                bookBtn.disabled = true;
                priceDisplay.style.display = 'none';
            }
        })
        .catch(error => {
            console.error('Error:', error);
            bookBtn.disabled = false;
        });
    }
    
    function validateGuests() {
        if (parseInt(guests.value) > roomCapacity) {
            guests.classList.add('is-invalid');
            bookBtn.disabled = true;
        } else {
            guests.classList.remove('is-invalid');
            if (checkIn.value && checkOut.value) {
                checkAvailability();
            }
        }
    }
    
    guests.addEventListener('input', validateGuests);
</script>