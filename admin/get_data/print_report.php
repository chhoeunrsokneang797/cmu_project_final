<?php
include '../include/cn.php';

$dateFilter = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');

$sql = "SELECT * FROM history_orders WHERE DATE(ArchivedDate) = '$dateFilter' ORDER BY ArchivedDate ASC";
$result = mysqli_query($myCon, $sql);
$total = mysqli_num_rows($result);
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Daily Report</title>
    <link rel="icon" type="image/png" href="../images/logo-ang.png">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Bayon&family=Open+Sans:ital,wght@0,300..800;1,300..800&display=swap');

        * {
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
            font-family: "Bayon", sans-serif;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            margin: 10px;
        }

        .header {
            display: flex;
            justify-content: center;
            text-align: center;
            
        }
        .header-1{
            display: flex;
            justify-content: space-between;
        }
        img{
            display: flex;            
            width: 10rem;
            height: 5rem;            
        }

        .header h2 {
            font-size: 18px;
        }

        .header p {
            font-size: 11px;
            color: #666;
            margin: 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 5px 3px;
            text-align: center;
        }

        th {
            background: #eee;
        }

        .badge-accept {
            background: #10b981;
            color: #fff;
            padding: 2px 6px;
        }

        .badge-reject {
            background: #ef4444;
            color: #fff;
            padding: 2px 6px;
        }

        .signature {
            display: flex;
            justify-content: space-between;
            margin-top: 30px;
            padding: 0 20px;
        }

        .signature div {
            width: 40%;
            text-align: center;
        }

        .signature .line {
            border-top: 1px solid #000;
            margin-top: 30px;
        }
    </style>
</head>

<body>

    <img src="../images/logo-ang.png" alt="">
    <div class="header">
        <h1> ANGKOR SIEM REAP RESTAURANT </h1>
    </div>

    <h2> ថ្ងៃទី : <?= date('d/m/Y', strtotime($dateFilter)); ?> </h2>

    <div class="header-1">
        <h2> សរុបការកម្មង់ : ចំនួន <?= $total; ?> </h2>
        <h1> 
            Invoice
            <hr>            
        </h1>
        <h2> អាសយដ្ឋាន : ភ្នំពេញ, កម្ពុជា </h2>
    </div>
    
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>ឈ្មោះអតិថិជន</th>
                <th>លេខទូរស័ព្ទអតិថិជន</th>
                <th>ថ្ងៃ</th>
                <th>ម៉ោង</th>
                <th>ចំនួនមនុស្ស</th>
                <th>តុ</th>
                <th>ស្ថានភាព</th>
            </tr>
        </thead>
        <tbody>
            <?php $i = 1;
            while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr class="font-kantumruy">
                    <td><?= $i++; ?></td>
                    <td><?= $row['customer_name']; ?></td>
                    <td><?= $row['customer_phone']; ?></td>
                    <td><?= $row['date']; ?></td>
                    <td><?= $row['time']; ?></td>
                    <td><?= $row['persons']; ?></td>
                    <td><?= $row['tableType']; ?></td>
                    <td>
                        <?php if ($row['OrderStatus'] == 'Accept') { ?>
                            <span class="badge-accept">✔</span>
                        <?php } else { ?>
                            <span class="badge-reject">✘</span>
                        <?php } ?>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>

</body>

</html>