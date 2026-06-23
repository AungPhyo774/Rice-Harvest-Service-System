<?php
require_once "db.php";
$con = Database::getConnection();

if (isset($_POST['query'])) {
    $search = $con->real_escape_string($_POST['query']);
    $sql = "SELECT * FROM driver WHERE status=1 
            AND (name LIKE '%$search%' 
            OR email LIKE '%$search%' 
            OR phone LIKE '%$search%' 
            OR address LIKE '%$search%' 
            OR password LIKE '%$search%')";

    $result = $con->query($sql);
    
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "
                <tr>
                    <td>$row[name]</td>
                    <td>$row[email]</td>
                    <td>$row[phone]</td>
                    <td>$row[address]</td>
                    <td>$row[password]</td>
                    <td>
                        <a class='btn btn-primary btn-sm' href='/project/edit_driver.php?id=$row[email]'>Edit</a>
                        <a class='btn btn-danger btn-sm' href='/project/delete_driver.php?id=$row[email]'>Delete</a>
                    </td>
                </tr>
            ";
        }
    } else {
        echo "<tr><td colspan='6' class='text-center'>No results found</td></tr>";
    }
}
?>
