<?php

$target = "data.csv";

if (move_uploaded_file($_FILES['filecsv']['tmp_name'], $target)) {
    header("Location: proses_csv.php");
}
