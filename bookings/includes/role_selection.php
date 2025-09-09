<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Select Your Role - San Rafael Cave</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="../../css/style.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .role-selection-container {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            padding: 3rem;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
            max-width: 600px;
            width: 100%;
        }
        .role-card {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            margin: 1rem 0;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            cursor: pointer;
            border: 2px solid transparent;
            height: 180px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }
        .role-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
            border-color: #667eea;
        }
        .role-icon {
            font-size: 2.5rem;
            margin-bottom: 0.8rem;
            color: #667eea;
        }
        .role-title {
            font-size: 1.3rem;
            font-weight: bold;
            color: #333;
            margin-bottom: 0;
        }
        .back-link {
            position: absolute;
            top: 20px;
            left: 20px;
            color: white;
            text-decoration: none;
            font-size: 1.1rem;
            transition: all 0.3s ease;
        }
        .back-link:hover {
            color: #f8f9fa;
            transform: translateX(-5px);
        }
    </style>
</head>
<body>
    <a href="../../index.php" class="back-link">
        <i class="fas fa-arrow-left me-2"></i>Back to Home
    </a>
    
    <div class="role-selection-container text-center">
        <h1 class="mb-4" style="color: #333; font-weight: bold;">Choose Your Role</h1>
        <p class="mb-5" style="color: #666;">Please select how you would like to access the system</p>
        
        <div class="row">
            <div class="col-md-4">
                <div class="role-card" onclick="selectRole('admin')">
                    <div class="role-icon">
                        <i class="fas fa-user-shield"></i>
                    </div>
                    <div class="role-title">Admin</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="role-card" onclick="selectRole('tour_guide')">
                    <div class="role-icon">
                        <i class="fas fa-map-marked-alt"></i>
                    </div>
                    <div class="role-title">Tour Guide</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="role-card" onclick="selectRole('customer')">
                    <div class="role-icon">
                        <i class="fas fa-user"></i>
                    </div>
                    <div class="role-title">Customer</div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function selectRole(role) {
            if (role === 'admin') {
                window.location.href = '../../admin/login.php';
            } else if (role === 'tour_guide') {
                window.location.href = '../../tour_guide/login.php';
            } else if (role === 'customer') {
                window.location.href = 'login.php';
            }
        }
    </script>
</body>
</html>