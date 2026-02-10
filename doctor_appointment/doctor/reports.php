<?php
session_start();
if (!isset($_SESSION['doctor_id'])) {
    header("Location: login.php");
    exit();
}

include '../includes/config.php';

$doctor_id = $_SESSION['doctor_id'];
$doctor_name = $_SESSION['doctor_name'];

// Sample data for reports
$total_appointments = 125;
$monthly_appointments = 24;
$today_appointments = 5;
$monthly_revenue = 45000;
$satisfaction_rate = 94;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports - Doctor Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f7fa;
            padding-top: 20px;
        }
        .header-bar {
            background: linear-gradient(135deg, #11998e, #38ef7d);
            color: white;
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .back-btn {
            background: rgba(255,255,255,0.2);
            color: white;
            border: 1px solid rgba(255,255,255,0.3);
            padding: 8px 15px;
            border-radius: 6px;
            text-decoration: none;
            transition: all 0.3s;
        }
        .back-btn:hover {
            background: rgba(255,255,255,0.3);
            color: white;
        }
        .report-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            margin-bottom: 25px;
            border-left: 5px solid;
            transition: transform 0.3s;
            height: 100%;
        }
        .report-card:hover {
            transform: translateY(-5px);
        }
        .report-card.total { border-left-color: #4CAF50; }
        .report-card.monthly { border-left-color: #2196F3; }
        .report-card.today { border-left-color: #FF9800; }
        .report-card.revenue { border-left-color: #9C27B0; }
        .report-card.satisfaction { border-left-color: #00BCD4; }
        .report-card.patients { border-left-color: #FF5722; }
        
        .stat-icon {
            font-size: 40px;
            opacity: 0.8;
            margin-bottom: 15px;
        }
        .stat-number {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 5px;
        }
        .stat-title {
            color: #666;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 5px;
        }
        .stat-subtitle {
            color: #999;
            font-size: 12px;
        }
        
        .chart-container {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            margin-bottom: 25px;
        }
        
        .report-table {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        }
        .report-table th {
            background: #11998e;
            color: white;
            border: none;
            padding: 15px;
        }
        
        .badge-report {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .btn-report {
            background: linear-gradient(135deg, #11998e, #38ef7d);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s;
        }
        .btn-report:hover {
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(17, 153, 142, 0.3);
        }
        
        .report-section {
            margin-bottom: 40px;
        }
        
        .section-title {
            color: #11998e;
            font-weight: 600;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #e0f7fa;
        }
        
        .progress-report {
            height: 10px;
            border-radius: 5px;
        }
    </style>
</head>
<body>

<div class="container">
    <!-- Header with Back Button -->
    <div class="header-bar">
        <div>
            <h4 class="mb-0"><i class="fas fa-chart-line me-2"></i> Reports & Analytics</h4>
            <p class="mb-0">Monitor your practice performance</p>
        </div>
        <div>
            <a href="dashboard.php" class="back-btn me-2">
                <i class="fas fa-arrow-left me-1"></i> Back to Dashboard
            </a>
            <a href="logout.php" class="back-btn">
                <i class="fas fa-sign-out-alt me-1"></i> Logout
            </a>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="report-section">
        <h5 class="section-title"><i class="fas fa-chart-bar me-2"></i> Key Statistics</h5>
        <div class="row">
            <div class="col-md-4 col-sm-6 mb-4">
                <div class="report-card total">
                    <div class="stat-icon text-success">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                    <div class="stat-number text-success"><?php echo $total_appointments; ?></div>
                    <div class="stat-title">Total Appointments</div>
                    <div class="stat-subtitle">All time appointments</div>
                </div>
            </div>
            
            <div class="col-md-4 col-sm-6 mb-4">
                <div class="report-card monthly">
                    <div class="stat-icon text-primary">
                        <i class="fas fa-chart-bar"></i>
                    </div>
                    <div class="stat-number text-primary"><?php echo $monthly_appointments; ?></div>
                    <div class="stat-title">This Month</div>
                    <div class="stat-subtitle"><?php echo date('F Y'); ?></div>
                </div>
            </div>
            
            <div class="col-md-4 col-sm-6 mb-4">
                <div class="report-card today">
                    <div class="stat-icon text-warning">
                        <i class="fas fa-calendar-day"></i>
                    </div>
                    <div class="stat-number text-warning"><?php echo $today_appointments; ?></div>
                    <div class="stat-title">Today</div>
                    <div class="stat-subtitle"><?php echo date('F d, Y'); ?></div>
                </div>
            </div>
            
            <div class="col-md-4 col-sm-6 mb-4">
                <div class="report-card revenue">
                    <div class="stat-icon" style="color: #9C27B0;">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                    <div class="stat-number" style="color: #9C27B0;">₹<?php echo number_format($monthly_revenue); ?></div>
                    <div class="stat-title">Monthly Revenue</div>
                    <div class="stat-subtitle">Estimated earnings</div>
                </div>
            </div>
            
            <div class="col-md-4 col-sm-6 mb-4">
                <div class="report-card satisfaction">
                    <div class="stat-icon" style="color: #00BCD4;">
                        <i class="fas fa-star"></i>
                    </div>
                    <div class="stat-number" style="color: #00BCD4;"><?php echo $satisfaction_rate; ?>%</div>
                    <div class="stat-title">Satisfaction Rate</div>
                    <div class="stat-subtitle">Based on patient feedback</div>
                </div>
            </div>
            
            <div class="col-md-4 col-sm-6 mb-4">
                <div class="report-card patients">
                    <div class="stat-icon" style="color: #FF5722;">
                        <i class="fas fa-user-injured"></i>
                    </div>
                    <div class="stat-number" style="color: #FF5722;">215</div>
                    <div class="stat-title">Total Patients</div>
                    <div class="stat-subtitle">All time patients</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Monthly Report -->
    <div class="report-section">
        <h5 class="section-title"><i class="fas fa-calendar-alt me-2"></i> Monthly Performance</h5>
        <div class="chart-container">
            <div class="row">
                <div class="col-md-8">
                    <h6>Appointments Trend (Last 6 Months)</h6>
                    <div style="height: 300px; background: #f8f9fa; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                        <div class="text-center">
                            <i class="fas fa-chart-line fa-3x text-muted mb-3"></i>
                            <p class="text-muted">Chart visualization would appear here</p>
                            <p class="text-muted small">In a real system, this would show appointment trends</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <h6>Quick Stats</h6>
                    <div class="mb-4">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Appointments Target</span>
                            <span>85%</span>
                        </div>
                        <div class="progress progress-report">
                            <div class="progress-bar bg-success" style="width: 85%"></div>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Revenue Target</span>
                            <span>92%</span>
                        </div>
                        <div class="progress progress-report">
                            <div class="progress-bar bg-primary" style="width: 92%"></div>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Patient Satisfaction</span>
                            <span>94%</span>
                        </div>
                        <div class="progress progress-report">
                            <div class="progress-bar bg-warning" style="width: 94%"></div>
                        </div>
                    </div>
                    
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Tip:</strong> Keep appointment slots optimized for better revenue
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Appointments -->
    <div class="report-section">
        <h5 class="section-title"><i class="fas fa-list-alt me-2"></i> Recent Appointments</h5>
        <div class="report-table">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Patient</th>
                            <th>Time</th>
                            <th>Status</th>
                            <th>Fees</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><?php echo date('Y-m-d'); ?></td>
                            <td>Ali Ahmed</td>
                            <td>10:30 AM</td>
                            <td><span class="badge-report bg-success">Completed</span></td>
                            <td>₹1500</td>
                            <td><button class="btn btn-sm btn-outline-primary">View</button></td>
                        </tr>
                        <tr>
                            <td><?php echo date('Y-m-d'); ?></td>
                            <td>Sara Khan</td>
                            <td>11:45 AM</td>
                            <td><span class="badge-report bg-warning">In Progress</span></td>
                            <td>₹2000</td>
                            <td><button class="btn btn-sm btn-outline-info">Continue</button></td>
                        </tr>
                        <tr>
                            <td><?php echo date('Y-m-d', strtotime('-1 day')); ?></td>
                            <td>Bilal Raza</td>
                            <td>02:15 PM</td>
                            <td><span class="badge-report bg-success">Completed</span></td>
                            <td>₹1800</td>
                            <td><button class="btn btn-sm btn-outline-primary">View</button></td>
                        </tr>
                        <tr>
                            <td><?php echo date('Y-m-d', strtotime('-2 days')); ?></td>
                            <td>Fatima Noor</td>
                            <td>09:00 AM</td>
                            <td><span class="badge-report bg-success">Completed</span></td>
                            <td>₹2200</td>
                            <td><button class="btn btn-sm btn-outline-primary">View</button></td>
                        </tr>
                        <tr>
                            <td><?php echo date('Y-m-d', strtotime('-3 days')); ?></td>
                            <td>Usman Malik</td>
                            <td>03:30 PM</td>
                            <td><span class="badge-report bg-secondary">Cancelled</span></td>
                            <td>₹0</td>
                            <td><button class="btn btn-sm btn-outline-secondary">Details</button></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Export Options -->
    <div class="report-section">
        <h5 class="section-title"><i class="fas fa-download me-2"></i> Export Reports</h5>
        <div class="chart-container">
            <div class="row">
                <div class="col-md-4 text-center">
                    <div class="mb-3">
                        <i class="fas fa-file-pdf fa-3x text-danger mb-3"></i>
                        <h6>PDF Report</h6>
                        <p class="text-muted small">Download detailed report in PDF format</p>
                        <button class="btn btn-danger btn-report" onclick="exportPDF()">
                            <i class="fas fa-download me-2"></i> Download PDF
                        </button>
                    </div>
                </div>
                
                <div class="col-md-4 text-center">
                    <div class="mb-3">
                        <i class="fas fa-file-excel fa-3x text-success mb-3"></i>
                        <h6>Excel Sheet</h6>
                        <p class="text-muted small">Export data to Excel spreadsheet</p>
                        <button class="btn btn-success btn-report" onclick="exportExcel()">
                            <i class="fas fa-download me-2"></i> Download Excel
                        </button>
                    </div>
                </div>
                
                <div class="col-md-4 text-center">
                    <div class="mb-3">
                        <i class="fas fa-print fa-3x text-info mb-3"></i>
                        <h6>Print Report</h6>
                        <p class="text-muted small">Print hard copy of report</p>
                        <button class="btn btn-info btn-report" onclick="printReport()">
                            <i class="fas fa-print me-2"></i> Print Now
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Summary -->
    <div class="report-section">
        <div class="chart-container">
            <h5 class="section-title mb-4"><i class="fas fa-file-alt me-2"></i> Performance Summary</h5>
            <div class="row">
                <div class="col-md-6">
                    <div class="card border-0 bg-light mb-3">
                        <div class="card-body">
                            <h6><i class="fas fa-trophy text-warning me-2"></i> This Month's Achievement</h6>
                            <p class="mb-2">You've achieved 92% of your monthly target with <?php echo $monthly_appointments; ?> appointments.</p>
                            <small class="text-success">↑ 15% better than last month</small>
                        </div>
                    </div>
                    
                    <div class="card border-0 bg-light mb-3">
                        <div class="card-body">
                            <h6><i class="fas fa-clock text-info me-2"></i> Average Consultation Time</h6>
                            <p class="mb-2">Your average consultation time is 22 minutes per patient.</p>
                            <small class="text-success">Optimal time for quality care</small>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="card border-0 bg-light mb-3">
                        <div class="card-body">
                            <h6><i class="fas fa-user-plus text-success me-2"></i> New Patients</h6>
                            <p class="mb-2">You've gained 18 new patients this month.</p>
                            <small class="text-success">↑ 8% growth from last month</small>
                        </div>
                    </div>
                    
                    <div class="card border-0 bg-light mb-3">
                        <div class="card-body">
                            <h6><i class="fas fa-calendar-check text-primary me-2"></i> Follow-up Rate</h6>
                            <p class="mb-2">78% of patients returned for follow-up appointments.</p>
                            <small class="text-warning">↑ 5% increase needed</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Back to Dashboard -->
    <div class="text-center mt-4 mb-5">
        <a href="dashboard.php" class="btn btn-secondary btn-lg">
            <i class="fas fa-arrow-left me-2"></i> Back to Dashboard
        </a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Export functions
    function exportPDF() {
        alert('PDF report download started...\nThis would generate a detailed PDF report in a real system.');
    }

    function exportExcel() {
        alert('Excel sheet download started...\nThis would export data to Excel in a real system.');
    }

    function printReport() {
        window.print();
    }
    
    // Set current date in header
    document.addEventListener('DOMContentLoaded', function() {
        // Add current date to page if needed
        const dateElements = document.querySelectorAll('.current-date');
        dateElements.forEach(el => {
            el.textContent = new Date().toLocaleDateString('en-US', { 
                weekday: 'long', 
                year: 'numeric', 
                month: 'long', 
                day: 'numeric' 
            });
        });
    });
</script>
</body>
</html>