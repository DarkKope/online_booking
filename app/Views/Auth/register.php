<div class="row justify-content-center mt-5">
    <div class="col-md-5">
        <div class="card">
            <div class="card-header bg-primary text-white text-center">
                <h4><i class="fas fa-user-plus"></i> Register for Winnie's Resort</h4>
            </div>
            <div class="card-body">
                <?php if(session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
                <?php endif; ?>
                
                <?php if(session()->getFlashdata('message')): ?>
                    <div class="alert alert-success"><?= session()->getFlashdata('message') ?></div>
                <?php endif; ?>
                
                <form action="/register" method="post">
                    <div class="mb-3">
                        <label for="name" class="form-label">Full Name</label>
                        <input type="text" class="form-control" id="name" name="name" required placeholder="Enter your full name">
                    </div>
                    
                    <div class="mb-3">
                        <label for="email" class="form-label">Email Address</label>
                        <input type="email" class="form-control" id="email" name="email" required placeholder="Enter your email">
                        <small class="text-muted">We'll never share your email with anyone else.</small>
                    </div>
                    
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password" required placeholder="Create a password" minlength="4">
                    </div>
                    
                    <div class="mb-3">
                        <label for="confirm_password" class="form-label">Confirm Password</label>
                        <input type="password" class="form-control" id="confirm_password" name="confirm_password" required placeholder="Confirm your password">
                        <small id="password_error" class="text-danger" style="display: none;">Passwords do not match!</small>
                    </div>
                    
                    <button type="submit" class="btn btn-primary w-100" id="registerBtn">
                        <i class="fas fa-user-plus"></i> Register
                    </button>
                </form>
                
                <div class="text-center mt-3">
                    <p>Already have an account? <a href="/login">Login here</a></p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Password confirmation validation
    document.getElementById('confirm_password').addEventListener('keyup', function() {
        var password = document.getElementById('password').value;
        var confirm = this.value;
        var errorSpan = document.getElementById('password_error');
        var registerBtn = document.getElementById('registerBtn');
        
        if (password != confirm) {
            errorSpan.style.display = 'inline';
            registerBtn.disabled = true;
        } else {
            errorSpan.style.display = 'none';
            registerBtn.disabled = false;
        }
    });
    
    document.getElementById('password').addEventListener('keyup', function() {
        var password = this.value;
        var confirm = document.getElementById('confirm_password').value;
        var errorSpan = document.getElementById('password_error');
        var registerBtn = document.getElementById('registerBtn');
        
        if (confirm != '' && password != confirm) {
            errorSpan.style.display = 'inline';
            registerBtn.disabled = true;
        } else if (confirm != '' && password == confirm) {
            errorSpan.style.display = 'none';
            registerBtn.disabled = false;
        }
    });
</script>