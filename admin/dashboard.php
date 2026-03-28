

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
        }

        
        .sidebar {
            min-height: 100vh;
            background: #212529; 
            box-shadow: 2px 0 5px rgba(0,0,0,0.1);
        }

        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.75);
            padding: 1rem 1.5rem;
            border-radius: 0.375rem;
            margin-bottom: 5px;
            transition: all 0.3s ease;
        }

        .sidebar .nav-link:hover {
            color: #fff;
            background-color: rgba(255, 255, 255, 0.1);
        }

        .sidebar .nav-link.active {
            color: #fff;
            background-color: #0d6efd; 
            font-weight: 600;
        }

        .sidebar .nav-link i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
        }
        
        .brand-logo {
            color: #fff;
            font-weight: 700;
            font-size: 1.5rem;
            text-decoration: none;
            padding: 1.5rem;
            display: block;
            text-align: center;
        }

        
        .stat-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            transition: transform 0.3s ease;
        }
        .stat-card:hover {
            transform: translateY(-5px);
        }
        .stat-icon {
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            font-size: 1.5rem;
        }

        /* تنسيق منطقة المحتوى الرئيسية */
        .main-content {
            padding: 2rem;
        }

        /* تعديلات للتجاوب مع الموبايل */
        @media (max-width: 991.98px) {
            .sidebar {
                position: fixed;
                top: 56px; /* ارتفاع النافبار */
                left: 0;
                width: 240px;
                height: calc(100vh - 56px);
                z-index: 1000;
                transform: translateX(-100%); /* إخفاء القائمة افتراضياً */
                transition: transform 0.3s ease-in-out;
            }
            .sidebar.show {
                transform: translateX(0); /* إظهار القائمة عند الحاجة */
            }
            .main-content {
                padding-top: 4rem;
            }
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top shadow-sm">
        <div class="container-fluid px-4">
            <button class="btn btn-outline-light d-lg-none me-3" type="button" id="sidebarToggle">
                <i class="fas fa-bars"></i>
            </button>
            
            <a class="navbar-brand fw-bold" href="#">Admin Panel</a>
            
            <div class="d-flex align-items-center ms-auto">
                <div class="dropdown">
                    <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" id="dropdownUser1" data-bs-toggle="dropdown" aria-expanded="false">
                        <img src="https://ui-avatars.com/api/?name=&background=0d6efd&color=fff" alt="admin" width="32" height="32" class="rounded-circle me-2">
                        <span class="d-none d-sm-inline"></span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="dropdownUser1">
                        <li><a class="dropdown-item" href="#">Profile</a></li>
                        <li><a class="dropdown-item" href="#">Settings</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="logout.php">Sign out</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <nav id="sidebarMenu" class="col-lg-2 d-lg-block sidebar collapse bg-dark">
                <div class="position-sticky pt-3 mt-5">
                    <ul class="nav flex-column px-2">
                        <li class="nav-item">
                            <a class="nav-link active" aria-current="page" href="#">
                                <i class="fas fa-tachometer-alt"></i>
                                Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">
                                <i class="fas fa-box-open"></i>
                                Products
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">
                                <i class="fas fa-tags"></i>
                                Categories
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">
                                <i class="fas fa-users"></i>
                                Users Management
                            </a>
                        </li>
                        <li class="nav-item mt-3">
                            <h6 class="sidebar-heading d-flex justify-content-between align-items-center px-3 mt-4 mb-1 text-muted text-uppercase fs-7">
                              <span>System</span>
                            </h6>
                             <a class="nav-link" href="#">
                                <i class="fas fa-user-shield"></i>
                                Roles & Permissions
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">
                                <i class="fas fa-cogs"></i>
                                Settings
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>

            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 main-content">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-4 border-bottom mt-4">
                    <h1 class="h3">Dashboard Overview</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <button type="button" class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-download me-1"></i> Generate Report
                        </button>
                    </div>
                </div>

                <div class="row g-4 mb-5">
                    <div class="col-md-6 col-xl-3">
                        <div class="card stat-card bg-white h-100">
                            <div class="card-body p-4 d-flex align-items-center">
                                <div class="stat-icon bg-primary bg-opacity-10 text-primary me-3">
                                    <i class="fas fa-box"></i>
                                </div>
                                <div>
                                    <h6 class="text-muted mb-1">Total Products</h6>
                                    <h3 class="fw-bold mb-0">1,250</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-xl-3">
                        <div class="card stat-card bg-white h-100">
                            <div class="card-body p-4 d-flex align-items-center">
                                <div class="stat-icon bg-success bg-opacity-10 text-success me-3">
                                    <i class="fas fa-users"></i>
                                </div>
                                <div>
                                    <h6 class="text-muted mb-1">Total Users</h6>
                                    <h3 class="fw-bold mb-0">530</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-xl-3">
                        <div class="card stat-card bg-white h-100">
                            <div class="card-body p-4 d-flex align-items-center">
                                <div class="stat-icon bg-warning bg-opacity-10 text-warning me-3">
                                    <i class="fas fa-dollar-sign"></i>
                                </div>
                                <div>
                                    <h6 class="text-muted mb-1">Total Sales</h6>
                                    <h3 class="fw-bold mb-0">$8,400</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                     <div class="col-md-6 col-xl-3">
                        <div class="card stat-card bg-white h-100">
                            <div class="card-body p-4 d-flex align-items-center">
                                <div class="stat-icon bg-danger bg-opacity-10 text-danger me-3">
                                    <i class="fas fa-exclamation-triangle"></i>
                                </div>
                                <div>
                                    <h6 class="text-muted mb-1">Pending Alerts</h6>
                                    <h3 class="fw-bold mb-0">4</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12">
                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                                <h5 class="mb-0 fw-bold">Recent Products Added</h5>
                                <a href="#" class="btn btn-sm btn-primary">View All</a>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-hover align-middle mb-0">
                                        <thead class="bg-light">
                                            <tr>
                                                <th scope="col" class="ps-4">ID</th>
                                                <th scope="col">Product Name</th>
                                                <th scope="col">Category</th>
                                                <th scope="col">Price</th>
                                                <th scope="col">Status</th>
                                                <th scope="col" class="text-end pe-4">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td class="ps-4">#P-001</td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <img src="https://dummyimage.com/40x40/dee2e6/6c757d.jpg" class="rounded me-2" alt="...">
                                                        <strong>Wireless Headphones</strong>
                                                    </div>
                                                </td>
                                                <td>Electronics</td>
                                                <td>$99.99</td>
                                                <td><span class="badge bg-success bg-opacity-75">Active</span></td>
                                                <td class="text-end pe-4">
                                                    <a href="#" class="btn btn-sm btn-outline-secondary"><i class="fas fa-edit"></i></a>
                                                    <a href="#" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></a>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="ps-4">#P-002</td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                         <img src="https://dummyimage.com/40x40/dee2e6/6c757d.jpg" class="rounded me-2" alt="...">
                                                        <strong>Office Chair</strong>
                                                    </div>
                                                </td>
                                                <td>Furniture</td>
                                                <td>$149.50</td>
                                                <td><span class="badge bg-warning text-dark bg-opacity-75">Draft</span></td>
                                                 <td class="text-end pe-4">
                                                    <a href="#" class="btn btn-sm btn-outline-secondary"><i class="fas fa-edit"></i></a>
                                                    <a href="#" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></a>
                                                </td>
                                            </tr>
                                             <tr>
                                                <td class="ps-4">#P-003</td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                         <img src="https://dummyimage.com/40x40/dee2e6/6c757d.jpg" class="rounded me-2" alt="...">
                                                        <strong>Smart Watch X</strong>
                                                    </div>
                                                </td>
                                                <td>Electronics</td>
                                                <td>$250.00</td>
                                                <td><span class="badge bg-success bg-opacity-75">Active</span></td>
                                                 <td class="text-end pe-4">
                                                    <a href="#" class="btn btn-sm btn-outline-secondary"><i class="fas fa-edit"></i></a>
                                                    <a href="#" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></a>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        document.getElementById('sidebarToggle').addEventListener('click', function() {
            document.getElementById('sidebarMenu').classList.toggle('show');
        });
    </script>
</body>
</html>