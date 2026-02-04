<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Naiza Gas - Sales Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        :root {
            --primary-blue: #1e40af;
            --secondary-blue: #3b82f6;
            --success-green: #10b981;
            --warning-orange: #f59e0b;
            --danger-red: #ef4444;
            --light-bg: #f8fafc;
            --card-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }

        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background-color: var(--light-bg);
            color: #334155;
        }

        /* Sidebar */
        .sidebar {
            background: linear-gradient(180deg, var(--primary-blue) 0%, #1e3a8a 100%);
            color: white;
            min-height: 100vh;
            width: 250px;
            position: fixed;
            left: 0;
            top: 0;
            box-shadow: 4px 0 6px rgba(0, 0, 0, 0.1);
        }

        .sidebar-brand {
            padding: 1.5rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .sidebar-brand h2 {
            font-weight: 700;
            margin: 0;
        }

        .sidebar-nav .nav-item {
            padding: 0.5rem 1.5rem;
        }

        .sidebar-nav .nav-link {
            color: rgba(255, 255, 255, 0.8);
            padding: 0.75rem 1rem;
            border-radius: 8px;
            transition: all 0.3s;
            display: flex;
            align-items: center;
        }

        .sidebar-nav .nav-link:hover,
        .sidebar-nav .nav-link.active {
            background: rgba(255, 255, 255, 0.15);
            color: white;
            transform: translateX(5px);
        }

        .sidebar-nav .nav-link i {
            width: 24px;
            font-size: 1.2rem;
        }

        /* Main Content */
        .main-content {
            margin-left: 250px;
            padding: 2rem;
        }

        /* Header */
        .dashboard-header {
            background: white;
            padding: 1.5rem;
            border-radius: 12px;
            box-shadow: var(--card-shadow);
            margin-bottom: 2rem;
        }

        /* Stats Cards */
        .stat-card {
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: var(--card-shadow);
            transition: transform 0.3s;
            height: 100%;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-icon {
            width: 56px;
            height: 56px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 1rem;
        }

        .stat-value {
            font-size: 2rem;
            font-weight: 700;
            margin: 0.5rem 0;
        }

        .stat-label {
            color: #64748b;
            font-size: 0.9rem;
        }

        /* Sales Cards */
        .sales-card {
            background: white;
            border-radius: 12px;
            padding: 2rem;
            box-shadow: var(--card-shadow);
            border: 2px solid transparent;
            transition: all 0.3s;
        }

        .sales-card:hover {
            border-color: var(--secondary-blue);
        }

        .cylinder-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
        }

        .price-tag {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--primary-blue);
            margin: 1rem 0;
        }

        .stock-badge {
            font-size: 0.8rem;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
        }

        /* Quantity Controls */
        .quantity-controls {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 1rem;
            margin: 1.5rem 0;
        }

        .quantity-btn {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: 2px solid var(--primary-blue);
            background: white;
            color: var(--primary-blue);
            font-size: 1.2rem;
            font-weight: bold;
            transition: all 0.3s;
        }

        .quantity-btn:hover {
            background: var(--primary-blue);
            color: white;
            transform: scale(1.1);
        }

        .quantity-display {
            font-size: 1.8rem;
            font-weight: 700;
            min-width: 60px;
            text-align: center;
        }

        /* Tables */
        .data-table {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: var(--card-shadow);
        }

        .table-header {
            background: var(--light-bg);
            padding: 1.5rem;
            border-bottom: 1px solid #e2e8f0;
        }

        .table th {
            font-weight: 600;
            color: #475569;
            border-top: none;
            padding: 1rem 1.5rem;
        }

        .table td {
            padding: 1rem 1.5rem;
            vertical-align: middle;
        }

        /* Buttons */
        .btn-primary {
            background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
            border: none;
            padding: 0.75rem 2rem;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
        }

        /* Status Indicators */
        .status-dot {
            display: inline-block;
            width: 8px;
            height: 8px;
            border-radius: 50%;
            margin-right: 6px;
        }

        .status-good {
            background-color: var(--success-green);
        }

        .status-warning {
            background-color: var(--warning-orange);
        }

        .status-danger {
            background-color: var(--danger-red);
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 3rem 1rem;
            color: #64748b;
        }

        .empty-state i {
            font-size: 3rem;
            margin-bottom: 1rem;
            opacity: 0.5;
        }

        /* Loading Placeholders */
        .loading-placeholder {
            background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
            background-size: 200% 100%;
            animation: loading 1.5s infinite;
            border-radius: 4px;
            min-height: 1em;
        }

        @keyframes loading {
            0% {
                background-position: 200% 0;
            }

            100% {
                background-position: -200% 0;
            }
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
                min-height: auto;
            }

            .main-content {
                margin-left: 0;
                padding: 1rem;
            }
        }
    </style>
</head>

<body>
    <!-- Sidebar -->
    <nav class="sidebar">
        <div class="sidebar-brand">
            <h2><i class="bi bi-fire me-2"></i>NAIZA GAS</h2>
        </div>

        <div class="px-3 my-4">
            <div class="d-flex align-items-center bg-white bg-opacity-10 p-3 rounded-3">
                <div class="rounded-circle bg-white bg-opacity-20 d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                    <span class="fw-bold text-white">V</span>
                </div>
                <div>
                    <p class="mb-0 fw-medium text-white">Victor Opiyo</p>
                    <small class="text-white opacity-75">Manager</small>
                </div>
            </div>
        </div>

        <ul class="nav flex-column sidebar-nav">
            <li class="nav-item">
                <a href="#" class="nav-link active">
                    <i class="bi bi-speedometer2 me-3"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link">
                    <i class="bi bi-cart-plus me-3"></i>
                    <span>New Sale</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link">
                    <i class="bi bi-box-seam me-3"></i>
                    <span>Inventory</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link">
                    <i class="bi bi-receipt me-3"></i>
                    <span>Receipts</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link">
                    <i class="bi bi-graph-up me-3"></i>
                    <span>Reports</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link">
                    <i class="bi bi-gear me-3"></i>
                    <span>Settings</span>
                </a>
            </li>
        </ul>
    </nav>

    <!-- Main Content -->
    <main class="main-content">
        <!-- Header -->
        <div class="dashboard-header">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h3 mb-1">Dashboard Overview</h1>
                    <p class="text-muted mb-0" id="currentDate">
                        <!-- Date will be inserted by JavaScript -->
                    </p>
                </div>
                <div class="d-flex gap-2">
                    <button class="btn btn-outline-primary">
                        <i class="bi bi-printer me-2"></i>Print Report
                    </button>
                    <button class="btn btn-primary">
                        <i class="bi bi-plus-circle me-2"></i>New Sale
                    </button>
                </div>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="row g-4 mb-4">
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                        <i class="bi bi-currency-dollar"></i>
                    </div>
                    <div class="stat-value" id="totalStockValue">
                        <!-- Will be populated by backend -->
                    </div>
                    <div class="stat-label">Total Stock Value</div>
                    <div class="mt-2">
                        <span class="badge bg-success d-none" id="stockTrend">
                            <!-- Stock trend will be shown here -->
                        </span>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-icon bg-success bg-opacity-10 text-success">
                        <i class="bi bi-cylinder"></i>
                    </div>
                    <div class="stat-value" id="sixKgStock">
                        <!-- 6kg stock count -->
                    </div>
                    <div class="stat-label">6kg Cylinders in Stock</div>
                    <div class="mt-2">
                        <span class="stock-badge" id="sixKgStatus">
                            <!-- Status will be set by backend -->
                        </span>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                        <i class="bi bi-cylinder"></i>
                    </div>
                    <div class="stat-value" id="thirteenKgStock">
                        <!-- 13kg stock count -->
                    </div>
                    <div class="stat-label">13kg Cylinders in Stock</div>
                    <div class="mt-2">
                        <span class="stock-badge" id="thirteenKgStatus">
                            <!-- Status will be set by backend -->
                        </span>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-icon bg-info bg-opacity-10 text-info">
                        <i class="bi bi-cash-stack"></i>
                    </div>
                    <div class="stat-value" id="cashBalance">
                        <!-- Cash balance -->
                    </div>
                    <div class="stat-label">Cash Balance</div>
                    <div class="mt-2">
                        <span class="badge" id="balanceStatus">
                            <!-- Balance status -->
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sales Interface -->
        <div class="row g-4 mb-4">
            <div class="col-lg-6">
                <div class="sales-card">
                    <div class="text-center">
                        <div class="cylinder-icon text-primary">
                            <i class="bi bi-cylinder"></i>
                        </div>
                        <h3 class="fw-bold mb-2">6kg Gas Cylinder</h3>
                        <div class="price-tag" id="price6kg">
                            <!-- Price will be set by backend -->
                        </div>

                        <div class="d-flex justify-content-center align-items-center mb-3">
                            <span class="me-2">Available Stock:</span>
                            <strong class="text-primary" id="available6kg">
                                <!-- Available stock count -->
                            </strong>
                            <span class="stock-badge ms-2" id="stockBadge6kg">
                                <!-- Stock badge -->
                            </span>
                        </div>

                        <div class="quantity-controls">
                            <button class="quantity-btn minus-btn" data-type="6kg">
                                <i class="bi bi-dash-lg"></i>
                            </button>
                            <div class="quantity-display" id="qty-6kg">0</div>
                            <button class="quantity-btn plus-btn" data-type="6kg">
                                <i class="bi bi-plus-lg"></i>
                            </button>
                        </div>

                        <p class="text-muted mb-4">Quantity to sell</p>

                        <div class="d-grid">
                            <button class="btn btn-primary btn-lg sell-btn" data-type="6kg">
                                <i class="bi bi-cart-check me-2"></i>
                                Sell 6kg Cylinder
                            </button>
                        </div>

                        <div class="mt-3 text-center">
                            <p class="mb-0">
                                <small class="text-muted">Total Amount:</small>
                                <strong class="text-primary fs-5 ms-2" id="total-6kg">KES 0</strong>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="sales-card">
                    <div class="text-center">
                        <div class="cylinder-icon text-warning">
                            <i class="bi bi-cylinder"></i>
                        </div>
                        <h3 class="fw-bold mb-2">13kg Gas Cylinder</h3>
                        <div class="price-tag" id="price13kg">
                            <!-- Price will be set by backend -->
                        </div>

                        <div class="d-flex justify-content-center align-items-center mb-3">
                            <span class="me-2">Available Stock:</span>
                            <strong class="text-warning" id="available13kg">
                                <!-- Available stock count -->
                            </strong>
                            <span class="stock-badge ms-2" id="stockBadge13kg">
                                <!-- Stock badge -->
                            </span>
                        </div>

                        <div class="quantity-controls">
                            <button class="quantity-btn minus-btn" data-type="13kg">
                                <i class="bi bi-dash-lg"></i>
                            </button>
                            <div class="quantity-display" id="qty-13kg">0</div>
                            <button class="quantity-btn plus-btn" data-type="13kg">
                                <i class="bi bi-plus-lg"></i>
                            </button>
                        </div>

                        <p class="text-muted mb-4">Quantity to sell</p>

                        <div class="d-grid">
                            <button class="btn btn-warning btn-lg sell-btn" data-type="13kg">
                                <i class="bi bi-cart-check me-2"></i>
                                Sell 13kg Cylinder
                            </button>
                        </div>

                        <div class="mt-3 text-center">
                            <p class="mb-0">
                                <small class="text-muted">Total Amount:</small>
                                <strong class="text-warning fs-5 ms-2" id="total-13kg">KES 0</strong>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stock & Transactions -->
        <div class="row g-4">
            <!-- Current Stock -->
            <div class="col-lg-4">
                <div class="data-table">
                    <div class="table-header">
                        <h5 class="mb-0">
                            <i class="bi bi-box-seam text-primary me-2"></i>
                            Current Stock
                        </h5>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Cylinder Type</th>
                                    <th>Quantity</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody id="stockTableBody">
                                <!-- Stock data will be inserted here by backend -->
                                <tr id="emptyStockState">
                                    <td colspan="3" class="empty-state">
                                        <i class="bi bi-box"></i>
                                        <p class="mb-0">No stock data available</p>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="p-3 border-top">
                        <button class="btn btn-outline-primary w-100">
                            <i class="bi bi-plus-circle me-2"></i>Add New Stock
                        </button>
                    </div>
                </div>
            </div>

            <!-- Recent Transactions -->
            <div class="col-lg-8">
                <div class="data-table">
                    <div class="table-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="bi bi-clock-history text-primary me-2"></i>
                            Recent Transactions
                        </h5>
                        <button class="btn btn-sm btn-outline-primary">
                            View All
                        </button>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Date & Time</th>
                                    <th>Type</th>
                                    <th>Cylinder</th>
                                    <th>Qty</th>
                                    <th>Amount</th>
                                    <th>Balance</th>
                                </tr>
                            </thead>
                            <tbody id="transactionsTableBody">
                                <!-- Transaction data will be inserted here by backend -->
                                <tr id="emptyTransactionState">
                                    <td colspan="6" class="empty-state">
                                        <i class="bi bi-receipt"></i>
                                        <p class="mb-0">No transactions yet</p>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Balance Summary -->
                <div class="row mt-4">
                    <div class="col-md-6">
                        <div class="stat-card">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="stat-label">Today's Sales</div>
                                    <div class="stat-value" id="todaySales">
                                        <!-- Today's sales total -->
                                    </div>
                                </div>
                                <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                                    <i class="bi bi-cart-check"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="stat-card">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="stat-label">Available Balance</div>
                                    <div class="stat-value" id="availableBalance">
                                        <!-- Available balance -->
                                    </div>
                                </div>
                                <div class="stat-icon bg-success bg-opacity-10 text-success">
                                    <i class="bi bi-wallet2"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <footer class="mt-4 pt-3 border-top text-center text-muted">
            <p class="mb-1">© 2024 Naiza Gas Management System</p>
            <small class="text-muted">Frontend Interface - Connect with your backend API</small>
        </footer>
    </main>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Frontend Script -->
    <script>
        // API Configuration
        const API_CONFIG = {
            BASE_URL: 'http://localhost:3000/api', // Change this to your backend URL
            ENDPOINTS: {
                DASHBOARD: '/dashboard',
                STOCK: '/stock',
                SALES: '/sales',
                TRANSACTIONS: '/transactions'
            }
        };

        // State
        let currentState = {
            sixKg: {
                quantity: 0,
                price: 0,
                stock: 0
            },
            thirteenKg: {
                quantity: 0,
                price: 0,
                stock: 0
            }
        };

        // Update current date
        function updateCurrentDate() {
            const now = new Date();
            const options = {
                weekday: 'long',
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            };
            document.getElementById('currentDate').innerHTML =
                `<i class="bi bi-calendar me-2"></i>${now.toLocaleDateString('en-US', options)}`;
        }

        // Format currency
        function formatCurrency(amount) {
            return `KES ${amount.toLocaleString('en-KE')}`;
        }

        // Quantity controls
        document.querySelectorAll('.quantity-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const type = this.dataset.type;
                const display = document.getElementById(`qty-${type}`);
                let quantity = parseInt(display.textContent);

                if (this.classList.contains('plus-btn')) {
                    const maxStock = type === '6kg' ? currentState.sixKg.stock : currentState.thirteenKg.stock;
                    if (quantity < maxStock) {
                        quantity++;
                    }
                } else {
                    quantity = Math.max(0, quantity - 1);
                }

                display.textContent = quantity;

                // Update total amount
                const price = type === '6kg' ? currentState.sixKg.price : currentState.thirteenKg.price;
                const totalElement = document.getElementById(`total-${type}`);
                if (totalElement) {
                    totalElement.textContent = formatCurrency(quantity * price);
                }

                // Update state
                if (type === '6kg') {
                    currentState.sixKg.quantity = quantity;
                } else {
                    currentState.thirteenKg.quantity = quantity;
                }
            });
        });

        // Sell buttons - will connect to backend
        document.querySelectorAll('.sell-btn').forEach(btn => {
            btn.addEventListener('click', async function() {
                const type = this.dataset.type;
                const quantity = parseInt(document.getElementById(`qty-${type}`).textContent);

                if (quantity > 0) {
                    try {
                        // This is where you'll connect to your backend
                        const saleData = {
                            type: type === '6kg' ? 'sixKg' : 'thirteenKg',
                            quantity: quantity,
                            price: type === '6kg' ? currentState.sixKg.price : currentState.thirteenKg.price
                        };

                        console.log('Sale data to send to backend:', saleData);

                        // TODO: Uncomment and implement when backend is ready
                        /*
                        const response = await fetch(`${API_CONFIG.BASE_URL}${API_CONFIG.ENDPOINTS.SALES}`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json'
                            },
                            body: JSON.stringify(saleData)
                        });
                        
                        if (response.ok) {
                            const result = await response.json();
                            alert(`Sale successful! Receipt: ${result.receiptNumber}`);
                            resetQuantity(type);
                            fetchDashboardData(); // Refresh data
                        } else {
                            throw new Error('Sale failed');
                        }
                        */

                        // For now, show a demo alert
                        alert(`Sale processed!\n\n${quantity} × ${type} cylinder(s)\n\nConnect this to your backend API to:\n1. Update stock levels\n2. Record transaction\n3. Update balance\n4. Generate receipt`);

                        resetQuantity(type);

                    } catch (error) {
                        console.error('Error processing sale:', error);
                        alert('Error processing sale. Please try again.');
                    }
                } else {
                    alert('Please select at least 1 cylinder');
                }
            });
        });

        // Reset quantity
        function resetQuantity(type) {
            const display = document.getElementById(`qty-${type}`);
            const totalElement = document.getElementById(`total-${type}`);

            display.textContent = '0';
            totalElement.textContent = 'KES 0';

            if (type === '6kg') {
                currentState.sixKg.quantity = 0;
            } else {
                currentState.thirteenKg.quantity = 0;
            }
        }

        // Mock data loader (replace with actual API calls)
        async function loadDashboardData() {
            // TODO: Replace with actual API call
            /*
            try {
                const response = await fetch(`${API_CONFIG.BASE_URL}${API_CONFIG.ENDPOINTS.DASHBOARD}`);
                const data = await response.json();
                updateUI(data);
            } catch (error) {
                console.error('Error loading dashboard data:', error);
                showLoadingState();
            }
            */

            // For demo purposes, simulate loading
            showLoadingState();

            setTimeout(() => {
                // Mock data - replace with actual API response
                const mockData = {
                    totalStockValue: 0,
                    sixKg: {
                        stock: 0,
                        price: 0,
                        status: 'loading'
                    },
                    thirteenKg: {
                        stock: 0,
                        price: 0,
                        status: 'loading'
                    },
                    cashBalance: 0,
                    todaySales: 0,
                    transactions: []
                };

                updateUI(mockData);
            }, 1000);
        }

        // Update UI with data
        function updateUI(data) {
            // Update stats
            document.getElementById('totalStockValue').textContent = formatCurrency(data.totalStockValue);
            document.getElementById('sixKgStock').textContent = data.sixKg.stock;
            document.getElementById('thirteenKgStock').textContent = data.thirteenKg.stock;
            document.getElementById('cashBalance').textContent = formatCurrency(data.cashBalance);
            document.getElementById('todaySales').textContent = formatCurrency(data.todaySales);
            document.getElementById('availableBalance').textContent = formatCurrency(data.cashBalance);

            // Update sales interface
            document.getElementById('price6kg').textContent = formatCurrency(data.sixKg.price);
            document.getElementById('available6kg').textContent = data.sixKg.stock;
            document.getElementById('price13kg').textContent = formatCurrency(data.thirteenKg.price);
            document.getElementById('available13kg').textContent = data.thirteenKg.stock;

            // Update state
            currentState.sixKg.price = data.sixKg.price;
            currentState.sixKg.stock = data.sixKg.stock;
            currentState.thirteenKg.price = data.thirteenKg.price;
            currentState.thirteenKg.stock = data.thirteenKg.stock;

            // Update status badges
            updateStatusBadges(data);

            // Update transactions
            updateTransactionsTable(data.transactions);

            // Update stock table
            updateStockTable(data);
        }

        // Update status badges
        function updateStatusBadges(data) {
            // 6kg status
            const sixKgStatus = document.getElementById('sixKgStatus');
            const sixKgBadge = document.getElementById('stockBadge6kg');
            updateStatusElement(sixKgStatus, data.sixKg.status, data.sixKg.stock);
            updateStatusElement(sixKgBadge, data.sixKg.status, data.sixKg.stock);

            // 13kg status
            const thirteenKgStatus = document.getElementById('thirteenKgStatus');
            const thirteenKgBadge = document.getElementById('stockBadge13kg');
            updateStatusElement(thirteenKgStatus, data.thirteenKg.status, data.thirteenKg.stock);
            updateStatusElement(thirteenKgBadge, data.thirteenKg.status, data.thirteenKg.stock);

            // Balance status
            const balanceStatus = document.getElementById('balanceStatus');
            if (data.cashBalance > 10000) {
                balanceStatus.className = 'badge bg-success';
                balanceStatus.textContent = 'Good';
            } else if (data.cashBalance > 5000) {
                balanceStatus.className = 'badge bg-warning';
                balanceStatus.textContent = 'Low';
            } else {
                balanceStatus.className = 'badge bg-danger';
                balanceStatus.textContent = 'Critical';
            }
        }

        // Update status element
        function updateStatusElement(element, status, stock) {
            if (!element) return;

            let className, text, dotClass;

            if (stock > 20) {
                className = 'bg-success';
                text = 'Good Stock';
                dotClass = 'status-good';
            } else if (stock > 10) {
                className = 'bg-warning';
                text = 'Low Stock';
                dotClass = 'status-warning';
            } else {
                className = 'bg-danger';
                text = 'Critical';
                dotClass = 'status-danger';
            }

            element.className = `stock-badge ${className}`;
            element.innerHTML = `<span class="status-dot ${dotClass}"></span>${text}`;
        }

        // Update transactions table
        function updateTransactionsTable(transactions) {
            const tbody = document.getElementById('transactionsTableBody');
            const emptyState = document.getElementById('emptyTransactionState');

            if (transactions && transactions.length > 0) {
                emptyState.style.display = 'none';

                let html = '';
                transactions.forEach(transaction => {
                    const badgeClass = transaction.type === 'SALE' ? 'bg-success' : 'bg-info';
                    const badgeIcon = transaction.type === 'SALE' ? 'bi-cart-check' : 'bi-box-seam';
                    const balanceClass = transaction.balanceChange >= 0 ? 'text-success' : 'text-danger';

                    html += `
                        <tr>
                            <td>
                                <div>${transaction.date}</div>
                                <small class="text-muted">${transaction.receiptNumber}</small>
                            </td>
                            <td>
                                <span class="badge ${badgeClass}">
                                    <i class="bi ${badgeIcon} me-1"></i>${transaction.type}
                                </span>
                            </td>
                            <td>${transaction.cylinderType}</td>
                            <td>${transaction.quantity}</td>
                            <td class="fw-bold">${formatCurrency(transaction.amount)}</td>
                            <td class="${balanceClass}">${formatCurrency(transaction.newBalance)}</td>
                        </tr>
                    `;
                });

                tbody.innerHTML = html;
            } else {
                emptyState.style.display = '';
            }
        }

        // Update stock table
        function updateStockTable(data) {
            const tbody = document.getElementById('stockTableBody');
            const emptyState = document.getElementById('emptyStockState');

            if (data.sixKg.stock > 0 || data.thirteenKg.stock > 0) {
                emptyState.style.display = 'none';

                let html = '';

                // 6kg row
                if (data.sixKg.stock > 0) {
                    const status = data.sixKg.stock > 20 ? 'Good Stock' : data.sixKg.stock > 10 ? 'Low Stock' : 'Critical';
                    const badgeClass = data.sixKg.stock > 20 ? 'bg-success' : data.sixKg.stock > 10 ? 'bg-warning' : 'bg-danger';

                    html += `
                        <tr>
                            <td>
                                <i class="bi bi-cylinder text-primary me-2"></i>
                                6kg Cylinder
                            </td>
                            <td class="fw-bold">${data.sixKg.stock}</td>
                            <td>
                                <span class="badge ${badgeClass}">${status}</span>
                            </td>
                        </tr>
                    `;
                }

                // 13kg row
                if (data.thirteenKg.stock > 0) {
                    const status = data.thirteenKg.stock > 10 ? 'Good Stock' : data.thirteenKg.stock > 5 ? 'Low Stock' : 'Critical';
                    const badgeClass = data.thirteenKg.stock > 10 ? 'bg-success' : data.thirteenKg.stock > 5 ? 'bg-warning' : 'bg-danger';

                    html += `
                        <tr>
                            <td>
                                <i class="bi bi-cylinder text-warning me-2"></i>
                                13kg Cylinder
                            </td>
                            <td class="fw-bold">${data.thirteenKg.stock}</td>
                            <td>
                                <span class="badge ${badgeClass}">${status}</span>
                            </td>
                        </tr>
                    `;
                }

                tbody.innerHTML = html;
            } else {
                emptyState.style.display = '';
            }
        }

        // Show loading state
        function showLoadingState() {
            // Add loading classes to stat values
            const statValues = document.querySelectorAll('.stat-value');
            statValues.forEach(el => {
                el.classList.add('loading-placeholder');
                el.textContent = '';
            });

            // Add loading to other elements
            const priceTags = document.querySelectorAll('.price-tag');
            priceTags.forEach(el => {
                el.classList.add('loading-placeholder');
                el.textContent = '';
            });
        }

        // Initialize
        document.addEventListener('DOMContentLoaded', function() {
            updateCurrentDate();
            loadDashboardData();

            // Add hover effects to cards
            document.querySelectorAll('.stat-card, .sales-card').forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.boxShadow = '0 8px 25px rgba(0, 0, 0, 0.15)';
                });

                card.addEventListener('mouseleave', function() {
                    this.style.boxShadow = 'var(--card-shadow)';
                });
            });
        });

        // Export functions for backend integration
        window.NaizaDashboard = {
            updateData: updateUI,
            resetQuantity: resetQuantity,
            formatCurrency: formatCurrency,
            API_CONFIG: API_CONFIG
        };
    </script>
</body>

</html>