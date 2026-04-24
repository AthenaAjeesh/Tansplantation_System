<?php
include 'backend/db.php';

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get counts
$donorCount = $conn->query("SELECT COUNT(*) AS count FROM Donor")->fetch_assoc()['count'];
$patientCount = $conn->query("SELECT COUNT(*) AS count FROM Recipient")->fetch_assoc()['count'];
$matchCount = $conn->query("SELECT COUNT(*) AS count FROM matchtable")->fetch_assoc()['count'];
$availableCount = $conn->query("SELECT COUNT(*) AS count FROM Donor WHERE status='Available'")->fetch_assoc()['count'];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Organ Transplant System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --br: #1A0A00;
            --dr: #5C2300;
            --mr: #8B4513;
            --lr: #C4956A;
            --cr: #D4B896;
            --lc: #EDD9C0;
            --bg: #F5EDE3;
            --text: #1A0A00;
            --text2: #5C2300;
            --border: #C4956A;
        }

        * { box-sizing: border-box; }

        body {
            min-height: 100vh;
            background: var(--bg);
            font-family: 'Segoe UI', system-ui, sans-serif;
            color: var(--text);
            padding: 2rem;
        }

        .container {
            background: #fff;
            border-radius: 4px;
            border: 1px solid var(--border);
            border-top: 4px solid var(--mr);
            padding: 2.5rem;
            margin: 1.5rem auto;
            max-width: 1400px;
        }

        h1 {
            color: var(--br);
            font-weight: 600;
            text-align: center;
            margin-bottom: 2rem;
            font-size: clamp(1.4rem, 4vw, 2rem);
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        /* Stat Cards */
        .card {
            background: #fff !important;
            border: 1px solid var(--border) !important;
            border-radius: 2px !important;
            border-top: 3px solid var(--mr) !important;
            transition: box-shadow 0.2s;
        }
        .card:hover {
            box-shadow: 0 4px 20px rgba(139,69,19,0.15) !important;
            transform: none;
        }
        .card-body h5 {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--text2);
            margin-bottom: 6px;
        }
        .card-body h2 {
            font-size: 2rem;
            font-weight: 600;
            color: var(--br);
        }
        .card-body i {
            color: var(--mr) !important;
        }
        /* remove bootstrap gradient overrides on stat cards */
        .bg-gradient { background: none !important; }
        .bg-primary, .bg-success, .bg-warning, .bg-info { background: #fff !important; }
        .text-white { color: var(--br) !important; }

        /* Nav Tabs */
        .nav-tabs {
            border-bottom: 2px solid var(--border);
            gap: 0;
            justify-content: flex-start;
            margin-bottom: 0 !important;
        }
        .nav-tabs .nav-link {
            border: none;
            border-radius: 0;
            padding: 12px 22px;
            color: var(--text2);
            font-weight: 500;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            background: none;
            border-bottom: 3px solid transparent;
            margin-bottom: -2px;
            transition: all 0.15s;
        }
        .nav-tabs .nav-link:hover { color: var(--mr); }
        .nav-tabs .nav-link.active {
            background: none !important;
            color: var(--br) !important;
            border-bottom: 3px solid var(--mr) !important;
            box-shadow: none;
        }

        /* Tab content panel */
        .tab-content {
            background: #fff;
            border: 1px solid var(--border);
            border-top: none;
            padding: 2rem;
        }

        /* Buttons */
        .btn {
            border-radius: 2px;
            font-weight: 600;
            padding: 10px 24px;
            border: none;
            transition: all 0.15s;
            letter-spacing: 0.8px;
            font-size: 11px;
            text-transform: uppercase;
        }
        .btn-primary {
            background: var(--mr) !important;
            border-color: var(--mr) !important;
            color: #fff !important;
        }
        .btn-primary:hover {
            background: var(--dr) !important;
            transform: none;
            box-shadow: none;
        }
        .btn-success {
            background: var(--lr) !important;
            color: var(--br) !important;
            border-color: var(--lr) !important;
        }
        .btn-success:hover {
            background: var(--mr) !important;
            color: #fff !important;
        }
        .btn-warning {
            background: var(--br) !important;
            border-color: var(--br) !important;
            color: var(--lc) !important;
        }
        .btn-warning:hover {
            background: var(--dr) !important;
        }
        .btn-secondary {
            background: var(--cr) !important;
            border-color: var(--cr) !important;
            color: var(--br) !important;
        }
        .btn-info {
            background: none !important;
            border: 1px solid var(--border) !important;
            color: var(--text2) !important;
        }
        .btn-info:hover {
            border-color: var(--mr) !important;
            color: var(--mr) !important;
        }
        .btn-danger {
            background: none !important;
            border: 1px solid #c0392b !important;
            color: #c0392b !important;
        }
        .btn-danger:hover {
            background: #c0392b !important;
            color: #fff !important;
        }

        /* Forms */
        .form-control, .form-select {
            border-radius: 2px !important;
            border: 1px solid var(--border) !important;
            background: #FDFAF7 !important;
            color: var(--text) !important;
            font-size: 14px;
            padding: 10px 14px;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--mr) !important;
            background: #fff !important;
            box-shadow: none !important;
        }
        .form-control::placeholder { color: var(--cr); }

        /* Inner cards (donor/patient forms) */
        .card.p-4 {
            border-top: 3px solid var(--mr) !important;
        }
        .card-title {
            font-size: 12px !important;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            color: var(--text2) !important;
            font-weight: 600;
        }
        .card-title i { color: var(--mr) !important; }

        /* Tables */
        .table { font-size: 13px; border-collapse: collapse; }
        .table-dark {
            background: var(--br) !important;
        }
        .table-dark th {
            background: var(--br) !important;
            color: var(--lc) !important;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 500;
            padding: 11px 14px;
            border: none !important;
        }
        .table td { padding: 10px 14px; border-bottom: 1px solid var(--lc) !important; color: var(--text); }
        .table-hover tbody tr:hover td { background: var(--bg) !important; }
        .table-striped tbody tr:nth-of-type(odd) td { background: #FDFAF7; }

        /* Badges */
        .badge.bg-primary { background: var(--dr) !important; color: var(--lc) !important; border-radius: 2px; font-weight: 600; letter-spacing: 0.5px; }
        .badge.bg-success { background: var(--lc) !important; color: var(--dr) !important; border: 1px solid var(--cr); border-radius: 2px; }
        .badge.bg-danger  { background: var(--br) !important; color: var(--lc) !important; border-radius: 2px; }
        .badge.bg-low     { background: var(--cr) !important; color: var(--br) !important; border-radius: 2px; }
        .badge.bg-medium  { background: var(--mr) !important; color: #fff !important; border-radius: 2px; }
        .badge.bg-high    { background: var(--br) !important; color: var(--lc) !important; border-radius: 2px; }

        /* Match cards */
        #matchesList .card {
            border-left: 4px solid var(--mr) !important;
            border-top: 1px solid var(--border) !important;
            background: #FDFAF7 !important;
            border-radius: 2px !important;
            margin-bottom: 10px;
        }

        /* Section lead text */
        .lead { font-size: 13px; color: var(--text2); text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 1.5rem; }

        @media (max-width: 768px) {
            body { padding: 1rem; }
            .container { padding: 1.5rem; }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1><i class="fas fa-hospital me-3" style="color:var(--mr)"></i>Transplant Dashboard</h1>

        <!-- Stats -->
        <div class="row mb-4" id="stats">
            <div class="col-md-3 mb-3"><div class="card text-white bg-gradient bg-primary"><div class="card-body text-center"><i class="fas fa-users fa-2x mb-2"></i><h5>Donors</h5><h2 id="totalDonors"><?php echo $donorCount; ?></h2></div></div></div>
            <div class="col-md-3 mb-3"><div class="card text-white bg-gradient bg-success"><div class="card-body text-center"><i class="fas fa-user-injured fa-2x mb-2"></i><h5>Patients</h5><h2 id="totalPatients"><?php echo $patientCount; ?></h2></div></div></div>
            <div class="col-md-3 mb-3"><div class="card text-white bg-gradient bg-warning"><div class="card-body text-center"><i class="fas fa-search fa-2x mb-2"></i><h5>Matches</h5><h2 id="totalMatches"><?php echo $matchCount; ?></h2></div></div></div>
            <div class="col-md-3 mb-3"><div class="card text-white bg-gradient bg-info"><div class="card-body text-center"><i class="fas fa-hand-holding-heart fa-2x mb-2"></i><h5>Available</h5><h2 id="availableOrgans"><?php echo $availableCount; ?></h2></div></div></div>
        </div>

        <!-- Tabs -->
        <ul class="nav nav-tabs mb-4" id="tabs">
            <li class="nav-item"><a class="nav-link active" href="#dashboard" data-bs-toggle="tab">Dashboard</a></li>
            <li class="nav-item"><a class="nav-link" href="#addDonor" data-bs-toggle="tab">+ Donor</a></li>
            <li class="nav-item"><a class="nav-link" href="#addPatient" data-bs-toggle="tab">+ Patient</a></li>
            <li class="nav-item"><a class="nav-link" href="#matches" data-bs-toggle="tab">Matches</a></li>
            <li class="nav-item"><a class="nav-link" href="#data" data-bs-toggle="tab">View Data</a></li>
        </ul>

        <div class="tab-content">
            <!-- Dashboard Tab -->
            <div class="tab-pane fade show active" id="dashboard">
                <p class="lead">Click tabs to add data. Matches auto-compute!</p>
                <input type="file" id="restoreFile" class="d-none" onchange="restoreData(event)">
            </div>

            <!-- Add Donor -->
            <div class="tab-pane fade" id="addDonor">
                <div class="card p-4 mb-4 shadow-sm border-0" style="background: #FDFAF7;">
                    <h5 class="card-title text-center mb-4"><i class="fas fa-user-plus me-2"></i>Add New Donor</h5>
                    <form id="donorForm" action="backend/add_donor.php" method="POST" class="row g-3">
                        <div class="col-md-6"><input type="text" class="form-control" id="dName" name="name" placeholder="Name" required></div>
                        <div class="col-md-3"><input type="number" class="form-control" id="dAge" name="age" placeholder="Age" min="18" required></div>
                        <div class="col-md-3"><select class="form-select" id="dBlood" name="blood_group">
                            <option>O+</option><option>A+</option><option>B+</option><option>AB+</option><option>O-</option><option>A-</option><option>B-</option><option>AB-</option>
                        </select></div>
                        <div class="col-12"><input type="text" class="form-control" id="dOrgan" name="organ" placeholder="Organ (e.g. Kidney)" required></div>
                        <button type="submit" class="btn btn-primary w-100">Add Donor</button>
                    </form>
                </div>
            </div>

            <!-- Add Patient -->
            <div class="tab-pane fade" id="addPatient">
                <div class="card p-4 mb-4 shadow-sm border-0" style="background: #FDFAF7;">
                    <h5 class="card-title text-center mb-4"><i class="fas fa-user-injured me-2"></i>Add Patient</h5>
                    <form id="patientForm" action="backend/add_recipient.php" method="POST" class="row g-3">
                        <div class="col-md-6"><input type="text" class="form-control" id="pName" name="name" placeholder="Name" required></div>
                        <div class="col-md-3"><input type="number" class="form-control" id="pAge" name="age" placeholder="Age" required></div>
                        <div class="col-md-3"><select class="form-select" id="pBlood" name="blood_group">
                            <option>O+</option><option>A+</option><option>B+</option><option>AB+</option><option>O-</option><option>A-</option><option>B-</option><option>AB-</option>
                        </select></div>
                        <div class="col-md-6"><input type="text" class="form-control" id="pOrgan" name="required_organ" placeholder="Required Organ" required></div>
                        <div class="col-md-6"><select class="form-select" id="pUrgency" name="urgency">
                            <option>Low</option><option>Medium</option><option>High</option>
                        </select></div>
                        <button type="submit" class="btn btn-success w-100">Add Patient</button>
                    </form>
                </div>
            </div>

            <!-- Matches -->
            <div class="tab-pane fade" id="matches">
                <div class="card p-4 shadow-sm border-0" style="background: #FDFAF7;">
                    <h5 class="card-title mb-3"><i class="fas fa-search me-2"></i>Find Matches</h5>
                    <div id="matchesList" class="mt-3"></div>
                    <form action="/transplant/backend/match.php" method="POST">
                      <button type="submit" class="btn btn-warning mt-3 w-100">Compute All Matches</button>
                    </form>
                </div>
            </div>

            <!-- View Data -->
            <div class="tab-pane fade" id="data">
                <div class="card p-4 shadow-sm">
                    <h5 class="card-title mb-3"><i class="fas fa-list me-2"></i>View All Data</h5>
                    <ul class="nav nav-tabs mb-3">
                        <li><a class="nav-link active" href="#donors" data-bs-toggle="tab">Donors</a></li>
                        <li><a class="nav-link" href="#patients" data-bs-toggle="tab">Patients</a></li>
                    </ul>
                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="donors"><div id="donorsList"></div></div>
                        <div class="tab-pane fade" id="patients"><div id="patientsList"></div></div>
                    </div>
                </div>
            </div>
        </div>
    </div>    

<script>
function showDonors() {
    fetch('/transplant/backend/get_donors.php')
    .then(res => res.json())
    .then(data => {
        let html = '<div class="table-responsive"><table class="table table-striped table-hover"><thead class="table-dark"><tr><th>ID</th><th>Name</th><th>Age</th><th>Blood Group</th><th>Organ</th></tr></thead><tbody>';

        if (data.length === 0) {
            html += '<tr><td colspan="5" class="text-center">No donors found</td></tr>';
        } else {
            data.forEach(d => {
                html += `<tr>
                    <td>${d.donor_id}</td>
                    <td>${d.name}</td>
                    <td>${d.age}</td>
                    <td>${d.blood_group}</td>
                    <td>${d.organ}</td>
                </tr>`;
            });
        }

        html += '</tbody></table></div>';
        document.getElementById('donorsList').innerHTML = html;
    });
}

function showPatients() {
    fetch('/transplant/backend/get_patients.php')
    .then(res => res.json())
    .then(data => {
        let html = '<div class="table-responsive"><table class="table table-striped table-hover"><thead class="table-dark"><tr><th>ID</th><th>Name</th><th>Age</th><th>Blood Group</th><th>Organ</th><th>Urgency</th></tr></thead><tbody>';

        if (data.length === 0) {
            html += '<tr><td colspan="6" class="text-center">No patients found</td></tr>';
        } else {
            data.forEach(p => {
                html += `<tr>
                    <td>${p.recipient_id}</td>
                    <td>${p.name}</td>
                    <td>${p.age}</td>
                    <td>${p.blood_group}</td>
                    <td>${p.required_organ}</td>
                    <td>${p.urgency}</td>
                </tr>`;
            });
        }

        html += '</tbody></table></div>';
        document.getElementById('patientsList').innerHTML = html;
    });
}

function showMatches() {
    fetch('/transplant/backend/get_matches.php')
    .then(res => res.json())
    .then(data => {
        let html = '';

        if (data.length === 0) {
            html = '<p class="text-center">No matches found</p>';
        } else {
            data.forEach(m => {
                html += `
                <div class="card">
                    <div class="card-body">
                        <strong>${m.donor_name}</strong> → 
                        <strong>${m.patient_name}</strong><br>
                        Organ: ${m.organ} | Urgency: ${m.urgency}
                    </div>
                </div>`;
            });
        }

        document.getElementById('matchesList').innerHTML = html;
    });
}

</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
function loadDashboard() {
    fetch('/transplant/backend/dashboard.php')
    .then(res => res.json())
    .then(data => {
        document.getElementById('totalDonors').textContent = data.donors;
        document.getElementById('totalPatients').textContent = data.patients;
        document.getElementById('availableOrgans').textContent = data.available;
        document.getElementById('totalMatches').textContent = data.matches;
    })
    .catch(err => console.error(err));
}

loadDashboard();
</script>

<script>
document.querySelector('a[href="#data"]').addEventListener('shown.bs.tab', () => {
    showDonors();
    showPatients();
});

document.querySelector('a[href="#matches"]').addEventListener('shown.bs.tab', () => {
    showMatches();
});
</script>

<script>
const params = new URLSearchParams(window.location.search);

if (params.get("success") === "donor") {
    alert("Donor added successfully!");
}

if (params.get("success") === "patient") {
    alert("Patient added successfully!");
}

if (params.get("success") === "match") {
    alert("Matches computed successfully!");
}
</script>
</body>
</html>