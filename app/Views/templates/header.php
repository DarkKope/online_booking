<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Winnie's Resort - <?= $title ?? 'Home' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        /* CRITICAL: Make footer stick to bottom */
        html, body {
            height: 100%;
            margin: 0;
            padding: 0;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        
        /* Main content grows to push footer down */
        .main-content {
            flex: 1 0 auto;
        }
        
        /* Footer stays at bottom */
        .footer {
            flex-shrink: 0;
            background: #1a1a2e;
            color: #888;
            text-align: center;
            padding: 20px 0;
            width: 100%;
        }
        
        .footer p {
            margin: 0;
            font-size: 0.75rem;
        }
        
        .social-icons {
            margin-bottom: 10px;
        }
        
        .social-icon {
            display: inline-block;
            width: 36px;
            height: 36px;
            background: #2d2d4a;
            border-radius: 50%;
            line-height: 36px;
            text-align: center;
            color: #aaa;
            margin: 0 6px;
            transition: all 0.3s;
            font-size: 0.9rem;
            text-decoration: none;
        }
        
        .social-icon:hover {
            background: #3498db;
            color: white;
            transform: translateY(-2px);
        }
        
        /* Navbar */
        .navbar {
            background: rgba(255,255,255,0.95);
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            padding: 15px 0;
        }
        
        .navbar-brand {
            font-size: 1.3rem;
            font-weight: bold;
            color: #2c3e50 !important;
        }
        
        .navbar-brand i {
            color: #3498db;
            margin-right: 8px;
        }
        
        .nav-link {
            color: #555 !important;
            font-weight: 500;
        }
        
        .nav-link:hover {
            color: #3498db !important;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            background: white;
        }
        
        .alert {
            border-radius: 8px;
            margin-bottom: 20px;
        }
        
        .alert-success {
            background: #d4edda;
            color: #155724;
        }
        
        .alert-danger {
            background: #f8d7da;
            color: #721c24;
        }
        
        .welcome-title {
            font-size: 1.8rem;
            font-weight: 600;
            color: #000 !important;
        }
        
        .welcome-subtitle {
            color: #333 !important;
        }
        
        .stat-number {
            font-size: 2rem;
            font-weight: 700;
            color: #000 !important;
        }
        
        .stat-label {
            color: #555 !important;
            font-size: 0.8rem;
        }
        
        .badge {
            padding: 5px 12px;
        }
        
        .btn-primary {
            background: #3498db;
            border: none;
        }
        
        .btn-primary:hover {
            background: #2980b9;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="/dashboard">
                <i class="fas fa-umbrella-beach"></i> Winnie's Resort
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <?php if(session()->get('isLoggedIn')): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="/dashboard">Dashboard</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/rooms">Rooms</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/bookings">Total Bookings</a>
                        </li>
                        <?php if(session()->get('role') == 'admin'): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="/admin">Admin Panel</a>
                        </li>
                        <?php endif; ?>
                        <li class="nav-item">
                            <a class="nav-link" href="/logout">Logout</a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="/login">Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/register">Register</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
    
    <div class="main-content">
        <div class="container">
            <?php if(session()->getFlashdata('message')): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle"></i> <?= session()->getFlashdata('message') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            
            <?php if(session()->getFlashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle"></i> <?= session()->getFlashdata('error') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>