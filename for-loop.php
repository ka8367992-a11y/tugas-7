<!DOCTYPE html>
<html>
<head>
    <title>For Loop Table</title>
</head>
<body>
    <h2>Daftar Nama</h2>
    <table border="1" cellpadding="10">
        <tr>
            <th>No</th>
            <th>Nama</th>
        </tr>

        <?php
        $nama = ["Anam", "Ifan", "Ali"];
        $jumlah = count($nama);

        for ($i = 0; $i < $jumlah; $i++) {
            echo "<tr>";
            echo "<td>" . ($i + 1) . "</td>";
            echo "<td>" . $nama[$i] . "</td>";
            echo "</tr>";
        }
        ?>

    </table>
</body>
</html>
