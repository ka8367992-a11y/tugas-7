<!DOCTYPE html>
<html>
<head>
    <title>While Loop Table</title>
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
        $i = 0;

        while ($i < count($nama)) {
            echo "<tr>";
            echo "<td>" . ($i + 1) . "</td>";
            echo "<td>" . $nama[$i] . "</td>";
            echo "</tr>";
            $i++;
        }
        ?>

    </table>
</body>
</html>
