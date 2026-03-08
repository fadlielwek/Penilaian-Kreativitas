<!DOCTYPE html>
<html>

<head>

    <title>Penilaian Siswa</title>

    <style>
        body {
            font-family: 'Segoe UI', Arial;
            background: #f5efe6;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .container {
            width: 100%;
            display: flex;
            justify-content: center;
        }

        .card {
            background: white;
            padding: 40px;
            width: 420px;
            border-radius: 12px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        h1 {
            color: #4b2e2e;
        }

        p {
            color: #6b5b4d;
        }

        .upload-box {
            margin-top: 25px;
            padding: 25px;
            background: #faf7f2;
            border: 1px solid #e5d5c5;
            border-radius: 10px;
        }

        input[type=file] {
            margin-top: 10px;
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

        .info-btn {
            margin-top: 10px;
            margin-right: 8px;
        }

        /* popup */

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
            z-index: 999;
        }

        .popup-box {
            background: white;
            padding: 30px;
            border-radius: 12px;
            width: 380px;
            text-align: center;
            box-shadow: 0 12px 35px rgba(0, 0, 0, 0.2);
        }

        .popup-box h3 {
            margin-top: 0;
            color: #4b2e2e;
        }

        .popup-box p {
            font-size: 14px;
            line-height: 1.6;
        }

        .close-btn {
            margin-top: 20px;
        }

        .foto {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            margin-top: 10px;
            border: 3px solid #e5d5c5;
        }
    </style>

</head>

<body>

    <div class="container">

        <div class="card">

            <h1>Sistem Penilaian Jawaban Siswa</h1>

            <p>Upload file CSV berisi jawaban siswa untuk mulai melakukan penilaian.</p>

            <form action="proses_csv.php" method="post" enctype="multipart/form-data">

                <div class="upload-box">

                    <h3>Upload File CSV</h3>

                    <input type="file" name="filecsv" required>

                    <br><br>

                    <button type="submit">Import Data</button>

                </div>

            </form>

            <br>

            <button class="info-btn" onclick="bukaPenggunaan()">📖 Penggunaan Aplikasi</button>
            <button class="info-btn" onclick="bukaInfo()">👤 Info Pembuat</button>

        </div>

    </div>


    <!-- POPUP PENGGUNAAN -->

    <div id="popupPenggunaan" class="popup-bg" onclick="tutupPopup(event,'popupPenggunaan')">

        <div class="popup-box" onclick="event.stopPropagation()">

            <h3>Cara Menggunakan Aplikasi</h3>

            <p>

                1. Siapkan file <b>CSV</b> berisi jawaban siswa.<br><br>

                2. Upload file melalui tombol <b>Import Data</b>.<br><br>

                3. Sistem akan menampilkan daftar siswa dan jawaban mereka.<br><br>

                4. Beri nilai pada setiap soal.<br><br>

                5. Tandai siswa yang sudah selesai dikoreksi.<br><br>

                6. Klik <b>Simpan Semua Nilai</b> untuk melihat rekap nilai siswa.

            </p>

            <button class="close-btn" onclick="tutupManual('popupPenggunaan')">Tutup</button>

        </div>

    </div>


    <!-- POPUP INFO PEMBUAT -->

    <div id="popupInfo" class="popup-bg" onclick="tutupPopup(event,'popupInfo')">

        <div class="popup-box" onclick="event.stopPropagation()">

            <h3>Info Pembuat</h3>

            <img src="foto.JPEG" class="foto">

            <p>

                Aplikasi ini dibuat oleh<br>
                <b>Ana Afifatur Rakhmah</b><br><br>

                Untuk membantu guru melakukan<br>
                penilaian jawaban siswa secara cepat<br>
                menggunakan file CSV.

            </p>

            <button class="close-btn" onclick="tutupManual('popupInfo')">Tutup</button>

        </div>

    </div>


    <script>
        function bukaPenggunaan() {
            document.getElementById("popupPenggunaan").style.display = "flex"
        }

        function bukaInfo() {
            document.getElementById("popupInfo").style.display = "flex"
        }

        function tutupPopup(e, id) {
            if (e.target.id === id) {
                document.getElementById(id).style.display = "none"
            }
        }

        function tutupManual(id) {
            document.getElementById(id).style.display = "none"
        }
    </script>

</body>

</html>