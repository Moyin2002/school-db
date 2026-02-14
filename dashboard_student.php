<?php
session_start();
include("config/db.php"); // include your database connection

// Session protection
if(!isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit();
}

if($_SESSION['role'] != 'student'){
    header("Location: dashboard_rep.php");
    exit();
}

// Fetch timetable from database
$result = $conn->query("SELECT * FROM timetable ORDER BY FIELD(day,'Monday','Tuesday','Wednesday','Thursday','Friday'), time_slot ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- html2canvas + jsPDF for download -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

    <style>
        body {
            background-color: #f7f9fc;
            font-family: 'Segoe UI', sans-serif;
        }

        .dashboard-container {
            max-width: 900px;
            margin: 50px auto;
        }

        .card {
            border-radius: 12px;
            box-shadow: 0 6px 15px rgba(0,0,0,0.1);
        }

        table th, table td {
            vertical-align: middle !important;
            text-align: center;
        }

        .btn-download {
            margin-bottom: 15px;
        }
    </style>
</head>
<body>

<div class="dashboard-container">

    <div class="text-center mb-4">
        <h2>Welcome, <?php echo $_SESSION['full_name']; ?> 👋</h2>
        <p>Your Semester Timetable</p>
    </div>

    <div class="text-end mb-3">
        <button class="btn btn-success btn-download" onclick="downloadImage()">Download as Image</button>
        <button class="btn btn-primary btn-download" onclick="downloadPDF()">Download as PDF</button>
    </div>

    <div class="card p-4" id="timetable-card">
        <table class="table table-bordered table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Day</th>
                    <th>Time</th>
                    <th>Course Code</th>
                    <th>Course Title</th>
                    <th>Venue</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['day']; ?></td>
                        <td><?php echo $row['time_slot']; ?></td>
                        <td><?php echo $row['course_code']; ?></td>
                        <td><?php echo $row['course_title']; ?></td>
                        <td><?php echo $row['venue']; ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <div class="mt-4 text-center">
        <a href="logout.php" class="btn btn-outline-danger">Logout</a>
    </div>

</div>

<script>
function downloadImage(){
    html2canvas(document.querySelector("#timetable-card")).then(canvas => {
        let link = document.createElement("a");
        link.download = "timetable.png";
        link.href = canvas.toDataURL();
        link.click();
    });
}

function downloadPDF(){
    html2canvas(document.querySelector("#timetable-card")).then(canvas => {
        const imgData = canvas.toDataURL("image/png");
        const { jsPDF } = window.jspdf;
        const pdf = new jsPDF();
        pdf.addImage(imgData, 'PNG', 10, 10, 190, 0);
        pdf.save("timetable.pdf");
    });
}
</script>

</body>
</html>
