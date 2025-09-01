<table border="1">
    <tr>
        <th>NO</th>
        <th>NAMA</th>
    </tr>
    <?php
    $i = 1;
    while ($i <= 800) {
        echo "
        <tr>
            <td>".$i."</td>
            <td>FAREL ".$i."</td>
        </tr>";
        $i++;
    }
    ?>
</table>