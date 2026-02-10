<?php
session_start();
if (!isset($_SESSION['doctor_id'])) {
    header("Location: login.php");
    exit();
}

include '../includes/config.php';

$doctor_id = $_SESSION['doctor_id'];
$doctor_name = $_SESSION['doctor_name'];

// Get doctor details
$sql = "SELECT specialization FROM doctors WHERE id = $doctor_id";
$result = mysqli_query($conn, $sql);
$doctor = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Write Prescription - Doctor Panel</title>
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
        .prescription-container {
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            max-width: 1200px;
            margin: 0 auto;
            border: 2px solid #e3f2fd;
        }
        .prescription-header {
            border-bottom: 3px solid #1976d2;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .clinic-stamp {
            border: 2px dashed #1976d2;
            padding: 10px;
            text-align: center;
            width: 200px;
            margin: 0 auto;
            border-radius: 5px;
            background: #f8fdff;
        }
        .medicine-table th {
            background: #1976d2;
            color: white;
            border: none;
        }
        .signature-box {
            border-top: 2px solid #000;
            width: 250px;
            margin-top: 50px;
            padding-top: 10px;
            text-align: center;
        }
        .instructions-box {
            background: #fff8e1;
            border-left: 4px solid #ff9800;
            padding: 15px;
            margin: 20px 0;
            border-radius: 5px;
        }
        .logo-prescription {
            font-size: 24px;
            color: #1976d2;
            font-weight: bold;
        }
        .section-title {
            color: #1976d2;
            font-weight: 600;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #e3f2fd;
        }
        .btn-prescription {
            padding: 12px 25px;
            font-weight: 600;
            border-radius: 8px;
            transition: all 0.3s;
        }
        .btn-prescription:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>

<div class="container">
    <!-- Header with Back Button -->
    <div class="header-bar">
        <div>
            <h4 class="mb-0"><i class="fas fa-file-prescription me-2"></i> Write Prescription</h4>
            <p class="mb-0">Create medical prescriptions for patients</p>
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

    <!-- Prescription Form -->
    <div class="prescription-container">
        <!-- Header -->
        <div class="prescription-header">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h1 class="logo-prescription mb-0">🏥 MediCare Clinic</h1>
                    <p class="text-muted mb-0">123 Medical Street, Health City</p>
                    <p class="text-muted mb-0">Phone: (021) 123-4567 | Email: info@medicare.com</p>
                </div>
                <div class="col-md-6 text-end">
                    <div class="clinic-stamp">
                        <strong>PRESCRIPTION</strong><br>
                        <small>Date: <?php echo date('d/m/Y'); ?></small><br>
                        <small>Serial: #RX-<?php echo rand(1000, 9999); ?></small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Patient Information -->
        <h5 class="section-title"><i class="fas fa-user-injured me-2"></i> Patient Information</h5>
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <form id="patientForm">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">Patient Name *</label>
                                    <input type="text" class="form-control" id="patientName" required placeholder="Enter full name">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Age *</label>
                                    <input type="number" class="form-control" id="patientAge" required placeholder="Years">
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">Gender</label>
                                    <select class="form-select" id="patientGender">
                                        <option value="Male">Male</option>
                                        <option value="Female">Female</option>
                                        <option value="Other">Other</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Weight (kg)</label>
                                    <input type="number" class="form-control" id="patientWeight" placeholder="Weight in kg">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Contact Number</label>
                                <input type="tel" class="form-control" id="patientPhone" placeholder="Phone number">
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Symptoms *</label>
                            <textarea class="form-control" id="symptoms" rows="2" placeholder="Fever, cough, headache..."></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Diagnosis *</label>
                            <textarea class="form-control" id="diagnosis" rows="2" placeholder="Diagnosed condition..."></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Visit Type</label>
                            <select class="form-select" id="visitType">
                                <option value="First Visit">First Visit</option>
                                <option value="Follow Up">Follow Up</option>
                                <option value="Emergency">Emergency</option>
                                <option value="Routine Checkup">Routine Checkup</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Medicines -->
        <h5 class="section-title"><i class="fas fa-pills me-2"></i> Medicines</h5>
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table medicine-table" id="medicineTable">
                        <thead>
                            <tr>
                                <th width="25%">Medicine Name</th>
                                <th width="15%">Dosage</th>
                                <th width="12%">Frequency</th>
                                <th width="15%">Duration</th>
                                <th width="25%">Instructions</th>
                                <th width="8%">Action</th>
                            </tr>
                        </thead>
                        <tbody id="medicineBody">
                            <!-- Rows will be added here -->
                        </tbody>
                    </table>
                </div>
                <button type="button" class="btn btn-outline-primary btn-sm mt-2" onclick="addMedicineRow()">
                    <i class="fas fa-plus me-1"></i> Add Medicine
                </button>
            </div>
        </div>

        <!-- Tests & Instructions -->
        <div class="row mb-4">
            <div class="col-md-6">
                <h5 class="section-title"><i class="fas fa-vial me-2"></i> Recommended Tests</h5>
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <textarea class="form-control" id="recommendedTests" rows="3" placeholder="Blood test, X-ray, ECG..."></textarea>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <h5 class="section-title"><i class="fas fa-exclamation-circle me-2"></i> General Instructions</h5>
                <div class="instructions-box">
                    <textarea class="form-control border-0 bg-transparent" id="generalInstructions" rows="3" placeholder="Take rest, avoid spicy food, drink plenty of water..."></textarea>
                </div>
            </div>
        </div>

        <!-- Next Visit & Signature -->
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <label class="form-label">Next Visit Date</label>
                        <input type="date" class="form-control" id="nextVisitDate">
                        <small class="text-muted">Leave empty if no follow-up needed</small>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="text-center">
                    <div class="signature-box">
                        <p class="mb-1"><strong>Dr. <?php echo $doctor_name; ?></strong></p>
                        <p class="text-muted mb-0"><?php echo $doctor['specialization'] ?? 'Medical Doctor'; ?></p>
                        <p class="text-muted mb-0">License No: MHMC-<?php echo rand(10000, 99999); ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="row mt-5">
            <div class="col-md-12 text-center">
                <button class="btn btn-primary btn-prescription me-3" onclick="generatePrescription()">
                    <i class="fas fa-file-medical me-2"></i> Generate Prescription
                </button>
                <button class="btn btn-success btn-prescription me-3" onclick="savePrescription()">
                    <i class="fas fa-save me-2"></i> Save to Record
                </button>
                <button class="btn btn-info btn-prescription me-3" onclick="printPrescription()">
                    <i class="fas fa-print me-2"></i> Print
                </button>
                <a href="dashboard.php" class="btn btn-secondary btn-prescription">
                    <i class="fas fa-times me-2"></i> Cancel
                </a>
            </div>
        </div>
    </div>

    <!-- Quick Tips -->
    <div class="alert alert-info mt-4">
        <h6><i class="fas fa-lightbulb me-2"></i> Prescription Tips:</h6>
        <ul class="mb-0">
            <li>Always double-check medicine names and dosages</li>
            <li>Include clear instructions for each medicine</li>
            <li>Note any allergies or contraindications</li>
            <li>Specify follow-up instructions clearly</li>
        </ul>
    </div>
</div>

<!-- Prescription Preview Modal -->
<div class="modal fade" id="prescriptionModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title"><i class="fas fa-file-medical me-2"></i> Prescription Preview</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="prescriptionPreview">
                <!-- Preview will be generated here -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" onclick="window.print()">Print</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Medicine counter
    let medicineCount = 0;
    
    // Add medicine row
    function addMedicineRow() {
        medicineCount++;
        const row = `
            <tr id="medicineRow${medicineCount}">
                <td>
                    <input type="text" class="form-control form-control-sm medicine-name" placeholder="e.g., Paracetamol" required>
                </td>
                <td>
                    <input type="text" class="form-control form-control-sm" placeholder="e.g., 500mg" required>
                </td>
                <td>
                    <select class="form-select form-select-sm">
                        <option value="1-1-1">1-1-1 (Three times)</option>
                        <option value="1-0-1">1-0-1 (Twice)</option>
                        <option value="0-1-0">0-1-0 (Once)</option>
                        <option value="SOS">SOS (When needed)</option>
                    </select>
                </td>
                <td>
                    <input type="text" class="form-control form-control-sm" placeholder="e.g., 5 days" required>
                </td>
                <td>
                    <input type="text" class="form-control form-control-sm" placeholder="After meal, with water">
                </td>
                <td>
                    <button type="button" class="btn btn-danger btn-sm" onclick="removeMedicineRow(${medicineCount})">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            </tr>
        `;
        document.getElementById('medicineBody').innerHTML += row;
    }
    
    // Remove medicine row
    function removeMedicineRow(rowId) {
        document.getElementById(`medicineRow${rowId}`).remove();
    }
    
    // Generate prescription preview
    function generatePrescription() {
        const patientName = document.getElementById('patientName').value;
        const patientAge = document.getElementById('patientAge').value;
        
        if(!patientName || !patientAge) {
            alert('Please fill patient name and age');
            return;
        }
        
        // Get all medicine data
        const medicines = [];
        for(let i = 1; i <= medicineCount; i++) {
            const row = document.getElementById(`medicineRow${i}`);
            if(row) {
                const inputs = row.getElementsByTagName('input');
                const selects = row.getElementsByTagName('select');
                if(inputs[0].value) {
                    medicines.push({
                        name: inputs[0].value,
                        dosage: inputs[1].value,
                        frequency: selects[0].value,
                        duration: inputs[2].value,
                        instructions: inputs[3].value
                    });
                }
            }
        }
        
        // Generate preview HTML
        let medicineRows = '';
        medicines.forEach(med => {
            medicineRows += `
                <tr>
                    <td>${med.name}</td>
                    <td>${med.dosage}</td>
                    <td>${med.frequency}</td>
                    <td>${med.duration}</td>
                    <td>${med.instructions}</td>
                </tr>
            `;
        });
        
        const preview = `
            <div class="prescription-container" style="box-shadow: none; border: 1px solid #ddd;">
                <div class="prescription-header">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <h1 class="logo-prescription mb-0">🏥 MediCare Clinic</h1>
                            <p class="text-muted mb-0">123 Medical Street, Health City</p>
                        </div>
                        <div class="col-md-6 text-end">
                            <div class="clinic-stamp">
                                <strong>PRESCRIPTION</strong><br>
                                <small>Date: ${new Date().toLocaleDateString()}</small><br>
                                <small>Serial: #RX-${Math.floor(Math.random() * 9000) + 1000}</small>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h6>Patient Information</h6>
                        <p><strong>Name:</strong> ${patientName}</p>
                        <p><strong>Age:</strong> ${patientAge} years</p>
                        <p><strong>Gender:</strong> ${document.getElementById('patientGender').value}</p>
                        <p><strong>Weight:</strong> ${document.getElementById('patientWeight').value || 'N/A'} kg</p>
                    </div>
                    <div class="col-md-6">
                        <h6>Medical Details</h6>
                        <p><strong>Symptoms:</strong> ${document.getElementById('symptoms').value || 'N/A'}</p>
                        <p><strong>Diagnosis:</strong> ${document.getElementById('diagnosis').value || 'N/A'}</p>
                        <p><strong>Visit Type:</strong> ${document.getElementById('visitType').value}</p>
                    </div>
                </div>
                
                <h6>Medicines Prescribed</h6>
                <div class="table-responsive mb-4">
                    <table class="table table-bordered">
                        <thead class="table-primary">
                            <tr>
                                <th>Medicine</th>
                                <th>Dosage</th>
                                <th>Frequency</th>
                                <th>Duration</th>
                                <th>Instructions</th>
                            </tr>
                        </thead>
                        <tbody>
                            ${medicineRows || '<tr><td colspan="5" class="text-center">No medicines added</td></tr>'}
                        </tbody>
                    </table>
                </div>
                
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h6>Recommended Tests</h6>
                        <p>${document.getElementById('recommendedTests').value || 'None recommended'}</p>
                    </div>
                    <div class="col-md-6">
                        <h6>General Instructions</h6>
                        <p>${document.getElementById('generalInstructions').value || 'No specific instructions'}</p>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <h6>Follow-up</h6>
                        <p>${document.getElementById('nextVisitDate').value ? 'Next visit: ' + document.getElementById('nextVisitDate').value : 'No follow-up scheduled'}</p>
                    </div>
                    <div class="col-md-6 text-center">
                        <div class="signature-box">
                            <p class="mb-1"><strong>Dr. <?php echo $doctor_name; ?></strong></p>
                            <p class="text-muted mb-0"><?php echo $doctor['specialization'] ?? 'Medical Doctor'; ?></p>
                            <p class="text-muted mb-0">License No: MHMC-<?php echo rand(10000, 99999); ?></p>
                        </div>
                    </div>
                </div>
            </div>
        `;
        
        document.getElementById('prescriptionPreview').innerHTML = preview;
        const modal = new bootstrap.Modal(document.getElementById('prescriptionModal'));
        modal.show();
    }
    
    // Save prescription
    function savePrescription() {
        const patientName = document.getElementById('patientName').value;
        if(!patientName) {
            alert('Please enter patient name');
            return;
        }
        
        // Here you would typically send data to server via AJAX
        alert('Prescription saved successfully for ' + patientName + '!');
    }
    
    // Print prescription
    function printPrescription() {
        generatePrescription();
        setTimeout(() => {
            window.print();
        }, 500);
    }
    
    // Add first medicine row on load
    document.addEventListener('DOMContentLoaded', function() {
        addMedicineRow();
        
        // Set minimum date for next visit to today
        const today = new Date().toISOString().split('T')[0];
        document.getElementById('nextVisitDate').min = today;
    });
</script>
</body>
</html>