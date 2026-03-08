<?php

$data = $_POST['score'];
$nama = $_POST['nama'];

?>

<!DOCTYPE html>
<html>

<head>

    <title>Rekap Nilai</title>

    <style>
        body {
            font-family: 'Segoe UI', Arial;
            background: #f5efe6;
            margin: 0;
            padding: 40px;
        }

        .container {
            width: 100%;
            display: flex;
            justify-content: center;
        }

        .card {
            background: white;
            padding: 35px;
            width: 700px;
            border-radius: 12px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        }

        h1 {
            color: #4b2e2e;
            margin-bottom: 20px;
        }

        .print-btn {
            background: #6b4226;
            color: white;
            border: none;
            padding: 10px 18px;
            border-radius: 8px;
            cursor: pointer;
            margin-bottom: 20px;
        }

        .print-btn:hover {
            background: #4e2e17;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th {
            background: #6b4226;
            color: white;
            padding: 10px;
        }

        td {
            padding: 10px;
            border-bottom: 1px solid #e5d5c5;
            text-align: center;
        }

        tr:nth-child(even) {
            background: #faf7f2;
        }

        @media print {

            .print-btn {
                display: none;
            }

            body {
                background: white;
            }

        }
    </style>

</head>

<body>

    <div class="container">

        <div class="card">

            <h1>Rekap Nilai Siswa</h1>

            <button class="print-btn" onclick="window.print()">Simpan PDF</button>

            <table>

                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Total Skor</th>
                    <th>Nilai</th>
                </tr>

                <?php

                $no = 1;

                foreach ($data as $index => $nilai) {

                    $total = array_sum($nilai);

                    $nilai_akhir = ($total / 80) * 100;

                    echo "<tr>";
                    echo "<td>$no</td>";
                    echo "<td>" . $nama[$index] . "</td>";
                    echo "<td>$total</td>";
                    echo "<td>" . round($nilai_akhir) . "</td>";
                    echo "</tr>";

                    $no++;
                }

                ?>

            </table>

        </div>

    </div>

</body>

</html>