<?php

$file = $_FILES['filecsv']['tmp_name'];
$data = array_map('str_getcsv', file($file));

$header = $data[0];
unset($data[0]);

?>

<!DOCTYPE html>
<html>

<head>

    <title>Penilaian Siswa</title>

    <style>
        body {
            font-family: 'Segoe UI', Arial;
            background: #f5efe6;
            color: #3b2f2f;
        }

        .container {
            width: 95%;
            margin: auto;
        }

        h1 {
            color: #4b2e2e;
        }

        .layout {
            display: flex;
            gap: 20px;
        }

        .sidebar {
            width: 25%;
            background: #ffffff;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
            height: 80vh;
            overflow: auto;
        }

        .detail {
            width: 75%;
            background: #ffffff;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
            height: 80vh;
            overflow: auto;
        }

        .nama {
            padding: 12px;
            border-bottom: 1px solid #eee;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            border-radius: 6px;
            transition: 0.2s;
        }

        .nama:hover {
            background: #f3e5d7;
        }

        .selesai {
            background: #e6d3b3;
            font-weight: bold;
        }

        .status {
            color: #5c3b1e;
            font-weight: bold;
        }

        .soal {
            margin-bottom: 15px;
            padding: 12px;
            background: #faf7f2;
            border: 1px solid #e5d5c5;
            border-radius: 8px;
        }

        .jawaban {
            margin: 6px 0;
            color: #5c4a3d;
        }

        select {
            padding: 5px;
            border-radius: 6px;
            border: 1px solid #c8b6a6;
        }

        .selesaiBox {
            margin-top: 25px;
            padding: 15px;
            border-top: 2px solid #e5d5c5;
        }

        button {
            background: #6b4226;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
        }

        button:hover {
            background: #4e2e17;
        }

        .popup-bg {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.45);
            justify-content: center;
            align-items: center;
            animation: fadeBg 0.25s ease;
            z-index: 999;
        }

        .popup-box {
            background: white;
            padding: 28px;
            border-radius: 12px;
            width: 340px;
            text-align: center;
            box-shadow: 0 12px 35px rgba(0, 0, 0, 0.2);
            animation: zoomIn 0.25s ease;
        }

        .popup-icon {
            font-size: 40px;
            margin-bottom: 10px;
        }

        .popup-box h3 {
            margin: 5px 0 10px 0;
            color: #4b2e2e;
        }

        .popup-box p {
            color: #5c4a3d;
            font-size: 14px;
        }

        .popup-btn {
            margin-top: 22px;
            display: flex;
            justify-content: center;
            gap: 12px;
        }

        .popup-btn button {
            background: #6b4226;
            color: white;
            border: none;
            padding: 9px 18px;
            border-radius: 7px;
            cursor: pointer;
            font-size: 14px;
            transition: 0.2s;
        }

        .popup-btn button:hover {
            background: #4e2e17;
            transform: translateY(-1px);
        }

        .batal {
            background: #b9b0a8 !important;
        }

        .batal:hover {
            background: #9d948c !important;
        }

        /* animasi */

        @keyframes fadeBg {
            from {
                opacity: 0
            }

            to {
                opacity: 1
            }
        }

        @keyframes zoomIn {
            from {
                opacity: 0;
                transform: scale(0.85);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }
    </style>

</head>

<body>

    <div class="container">

        <h1>Penilaian Jawaban Siswa</h1>

        <form action="nilai.php" method="post">

            <div class="layout">

                <div class="sidebar">

                    <h3>Daftar Siswa</h3>

                    <?php

                    $index = 0;

                    foreach ($data as $row) {

                        echo "
<div class='nama' id='nama$index' onclick='showSiswa($index)'>
<span>" . $row[0] . "</span>
<span class='status' id='status$index'></span>
</div>
";

                        $index++;
                    }

                    ?>

                </div>

                <div class="detail">

                    <h3>Detail Jawaban Siswa</h3>

                    <?php

                    $i = 0;

                    foreach ($data as $row) {

                        echo "<div class='siswa-detail' id='siswa$i' style='display:none;'>";

                        echo "<h2>" . $row[0] . "</h2>";

                        echo "<input type='hidden' name='nama[]' value='" . $row[0] . "'>";

                        for ($j = 1; $j <= 20; $j++) {

                            echo "<div class='soal'>";

                            echo "<b>Soal $j</b>";

                            echo "<div class='jawaban'>" . $row[$j] . "</div>";

                            echo "
<select name='score[$i][]'>
<option value='0'>-</option>
<option value='1'>1</option>
<option value='2'>2</option>
<option value='3'>3</option>
<option value='4'>4</option>
</select>
";

                            echo "</div>";
                        }

                        echo "

<div class='selesaiBox'>

<label>
<input type='checkbox' onchange='toggleSelesai($i,this)'>
 Tandai Siswa Sudah Selesai Dikoreksi
</label>

</div>

";

                        echo "</div>";

                        $i++;
                    }

                    ?>

                </div>

            </div>

            <br>

            <button type="button" onclick="bukaPopup()">Simpan Semua Nilai</button>

        </form>

        <div id="popupKonfirmasi" class="popup-bg" onclick="tutupPopup(event)">

            <div class="popup-box" onclick="event.stopPropagation()">

                <div class="popup-icon">⚠</div>

                <h3>Konfirmasi Simpan</h3>

                <p>
                    Data tidak dapat diubah setelah disimpan.<br>
                    Yakin ingin menyimpan nilai?
                </p>

                <div class="popup-btn">

                    <button onclick="kirimForm()">Ya, Simpan</button>

                    <button class="batal" onclick="tutupPopup()">Batal</button>

                </div>

            </div>

        </div>
    </div>

    <script>
        let siswaAktif = null

        function showSiswa(id) {

            document.querySelectorAll(".siswa-detail").forEach(el => {
                el.style.display = "none"
            })

            document.getElementById("siswa" + id).style.display = "block"

            siswaAktif = id

        }

        function toggleSelesai(id, checkbox) {

            let nama = document.getElementById("nama" + id)
            let status = document.getElementById("status" + id)

            if (checkbox.checked) {

                nama.classList.add("selesai")
                status.innerHTML = "✔"

            } else {

                nama.classList.remove("selesai")
                status.innerHTML = ""

            }

        }

        function bukaPopup() {
            document.getElementById("popupKonfirmasi").style.display = "flex"
        }

        function kirimForm() {
            document.querySelector("form").submit()
        }

        function tutupPopup(e) {
            if (!e || e.target.id === "popupKonfirmasi") {
                document.getElementById("popupKonfirmasi").style.display = "none"
            }

        }
    </script>

</body>

</html>