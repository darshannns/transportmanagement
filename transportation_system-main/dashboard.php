<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: pages/login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>RoadPulse - Transport Management System</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css"> <!-- Assuming style.css handles global styles -->
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg,rgb(54, 76, 175) 0%,rgb(47, 70, 168) 100%);
            min-height: 100vh;
            overflow-x: hidden;
        }
         .background {
            position: fixed;
            top: 0; left: 0;
            width: 100%;
            height: 100%;
            background-image: url('../bengalururoads.jpg'); /* Adjust path */
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            z-index: -2;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Header Styles */
        .header {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            padding: 1rem 0;
            position: sticky;
            top: 0;
            z-index: 1000;
            animation: slideDown 0.8s ease-out;
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 15px;
            color: white;
            text-decoration: none;
            transition: transform 0.3s ease;
        }

        .logo:hover {
            transform: scale(1.05);
        }

        .logo-icon {
            background: linear-gradient(45deg, #ff6b6b, #feca57);
            padding: 12px;
            border-radius: 15px;
            font-size: 24px;
            box-shadow: 0 8px 32px rgba(255, 107, 107, 0.3);
        }

        .logo-text {
            font-size: 28px;
            font-weight: 700;
            background: linear-gradient(45deg, #fff, #f8f9fa);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .nav-actions {
            display: flex;
            gap: 15px;
        }

        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
        }

        .btn-primary {
            background: linear-gradient(45deg, #ff6b6b, #feca57);
            color: white;
            box-shadow: 0 4px 15px rgba(255, 107, 107, 0.4);
        }

        .btn-secondary {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
        }

        /* Main Content */
        .main-content {
            padding: 60px 0;
        }

        .hero-section {
            text-align: center;
            margin-bottom: 80px;
            animation: fadeInUp 1s ease-out;
        }

        .hero-title {
            font-size: 48px;
            font-weight: 700;
            color: white;
            margin-bottom: 20px;
            background: linear-gradient(45deg, #fff, #f8f9fa);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .hero-subtitle {
            font-size: 20px;
            color: rgba(255, 255, 255, 0.8);
            margin-bottom: 40px;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
            line-height: 1.6;
        }

        /* Items Grid */
        .items-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-bottom: 60px;
        }

        .item-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 20px;
            padding: 30px;
            text-align: center;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            cursor: pointer;
            position: relative;
            overflow: hidden;
            animation: fadeInUp 0.8s ease-out;
        }

        .item-card:nth-child(1) { animation-delay: 0.1s; }
        .item-card:nth-child(2) { animation-delay: 0.2s; }
        .item-card:nth-child(3) { animation-delay: 0.3s; }
        .item-card:nth-child(4) { animation-delay: 0.4s; }
        .item-card:nth-child(5) { animation-delay: 0.5s; }
        .item-card:nth-child(6) { animation-delay: 0.6s; }
        .item-card:nth-child(7) { animation-delay: 0.7s; }

        .item-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.1), transparent);
            transition: left 0.5s ease;
        }

        .item-card:hover::before {
            left: 100%;
        }

        .item-card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
            background: rgba(255, 255, 255, 0.15);
        }

        .item-icon {
            font-size: 48px;
            margin-bottom: 20px;
            background: linear-gradient(45deg, #ff6b6b, #feca57, #48dbfb, #ff9ff3);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            transition: transform 0.3s ease;
        }

        .item-card:hover .item-icon {
            transform: scale(1.2) rotate(5deg);
        }

        .item-title {
            font-size: 24px;
            font-weight: 600;
            color: white;
            margin-bottom: 15px;
        }

        .item-description {
            color: rgba(255, 255, 255, 0.7);
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .item-stats {
            display: flex;
            justify-content: space-around;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        .stat {
            text-align: center;
        }

        .stat-number {
            font-size: 20px;
            font-weight: 700;
            color: #feca57;
        }

        .stat-label {
            font-size: 12px;
            color: rgba(255, 255, 255, 0.6);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* Image Upload Section */
        .upload-section {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border: 2px dashed rgba(255, 255, 255, 0.3);
            border-radius: 20px;
            padding: 40px;
            text-align: center;
            margin-bottom: 40px;
            transition: all 0.3s ease;
        }

        .upload-section:hover {
            border-color: #feca57;
            background: rgba(254, 202, 87, 0.1);
        }

        .upload-icon {
            font-size: 48px;
            color: #feca57;
            margin-bottom: 20px;
        }

        .upload-text {
            color: white;
            font-size: 18px;
            margin-bottom: 20px;
        }

        .file-input {
            display: none;
        }

        .upload-btn {
            background: linear-gradient(45deg, #feca57, #ff6b6b);
            color: white;
            padding: 15px 30px;
            border: none;
            border-radius: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .upload-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(254, 202, 87, 0.4);
        }

        /* Animations */
        @keyframes slideDown {
            from {
                transform: translateY(-100%);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        @keyframes fadeInUp {
            from {
                transform: translateY(50px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        @keyframes pulse {
            0%, 100% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.05);
            }
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .hero-title {
                font-size: 36px;
            }
            
            .hero-subtitle {
                font-size: 18px;
            }
            
            .items-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }
            
            .item-card {
                padding: 25px;
            }
            
            .nav-actions {
                flex-direction: column;
                gap: 10px;
            }
        }

        /* Loading Animation */
        .loading {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            border-top-color: #fff;
            animation: spin 1s ease-in-out infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }
    </style>
    <style>
        /* Only add if not in style.css */
        .nav-card {
            background: rgba(255, 255, 255, 0.15);
            color: white;
            padding: 15px 25px;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 600;
            border: 1px solid rgba(255,255,255,0.3);
        }

        .nav-card:hover {
            background: rgba(255,255,255,0.3);
        }
    </style>
</head>
<body>
    <div class="background"></div>
<?php
$items = ['Drivers', 'Routes', 'Vehicles', 'Shipments', 'Customers', 'Incidents', 'Mechanics', 'Manager'];

$itemIcons = [
    'Drivers' => 'fas fa-user-tie',
    'Routes' => 'fas fa-route',
    'Vehicles' => 'fas fa-truck',
    'Shipments' => 'fas fa-box',
    'Customers' => 'fas fa-users',
    'Incidents' => 'fas fa-exclamation-triangle',
    'Mechanics' => 'fas fa-wrench',
    'Manager' => 'fas fa-user-shield'
];

$itemDescriptions = [
    'Drivers' => 'Manage driver profiles, licenses, and performance tracking',
    'Routes' => 'Plan and optimize delivery routes for maximum efficiency',
    'Vehicles' => 'Track vehicle status, maintenance, and fleet management',
    'Shipments' => 'Monitor shipment status and delivery progress',
    'Customers' => 'Manage customer relationships and service history',
    'Incidents' => 'Report and track safety incidents and resolutions',
    'Mechanics' => 'Schedule maintenance and track repair history',
    'Manager' => 'Manage depot heads and operations across regions'
];

$itemStats = [
    'Drivers' => ['Active' => '156', 'Available' => '89'],
    'Routes' => ['Active' => '23', 'Optimized' => '18'],
    'Vehicles' => ['Fleet' => '89', 'Active' => '76'],
    'Shipments' => ['Pending' => '234', 'Delivered' => '1.2k'],
    'Customers' => ['Total' => '567', 'Active' => '445'],
    'Incidents' => ['Open' => '3', 'Resolved' => '45'],
    'Mechanics' => ['Available' => '12', 'Busy' => '8'],
    'Manager' => ['Total' => '12']
];
?>
<div class="background"></div>

<header class="header">
    <div class="container">
        <div class="header-content">
            <a href="index.php" class="logo">
                <div class="logo-icon">
                    <i class="fas fa-road"></i>
                </div>
                <div class="logo-text">RoadPulse</div>
            </a>
            <div class="nav-actions">
                <a href="php/analytics.php" class="btn btn-secondary">
                    <i class="fas fa-chart-bar"></i> Analytics
                </a>
                <a href="pages/logout.php" class="btn btn-secondary">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
                <a href="#" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Add New
                </a>
            </div>
        </div>
    </div>
</header>

<main class="main-content">
    <div class="container">
        <div class="hero-section">
            <h1 class="hero-title">Transport Management System</h1>
            <p class="hero-subtitle">
                Streamline your logistics operations with our comprehensive transport management platform.
                Monitor, manage, and optimize every aspect of your fleet operations.
            </p>
        </div>

        <!-- Navigation Buttons -->
        <div class="btn-container" style="display: flex; flex-wrap: wrap; justify-content: center; gap: 20px; margin-bottom: 40px;">
            <?php foreach ($items as $i => $name): ?>
            <div class="nav-card" onclick="location.href='pages/<?php echo strtolower($name); ?>.php'"
                 data-aos="fade-up" data-aos-delay="<?php echo $i*100; ?>">
                <span><?php echo $name; ?></span>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Cards -->
        <div class="items-grid">
            <?php foreach ($items as $index => $item): ?>
            <div class="item-card" onclick="navigateToPage('<?php echo strtolower($item); ?>')">
                <div class="item-icon">
                    <i class="<?php echo $itemIcons[$item]; ?>"></i>
                </div>
                <h3 class="item-title"><?php echo $item; ?></h3>
                <p class="item-description"><?php echo $itemDescriptions[$item]; ?></p>
                <div class="item-stats">
                    <?php foreach ($itemStats[$item] as $label => $value): ?>
                    <div class="stat">
                        <div class="stat-number"><?php echo $value; ?></div>
                        <div class="stat-label"><?php echo $label; ?></div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</main>

<script>
    function navigateToPage(item) {
        event.target.style.opacity = '0.7';
        event.target.innerHTML += '<div class="loading" style="margin-top: 20px;"></div>';
        setTimeout(() => {
            window.location.href = `pages/${item}.php`;
        }, 500);
    }
</script>
</body>
</html>
