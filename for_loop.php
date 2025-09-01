<table border='1'>
    <tr>
        <th>NO</th>
        <th>NAMA</th>
    </tr>
    <?php
    for ($x = 0; $x <= 500; $x++) {
        echo "
        <tr>
            <td>".$x."</td>
            <td>rega gaol ".$x."</td>
        </tr>";
    }
    ?>
</table>