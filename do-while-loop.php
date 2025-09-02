<!DOCTYPE html>
<html>
<head>
    <title>Do While Loop Table</title>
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

        do {
            echo "<tr>";
            echo "<td>" . ($i + 1) . "</td>";
            echo "<td>" . $nama[$i] . "</td>";
            echo "</tr>";
            $i++;
        } while ($i < count($nama));
        ?>

    </table>
</body>
</html>
