<?php
require "db.php";
$con = Database::getConnection();

if (isset($_GET['search'])) {
    $searchQuery = $_GET['search'];
    $todays_date = date("Y-m-d");

    // Prepare SQL to search across multiple fields
    $sql = "SELECT * FROM farmer, farmer_request_accept 
            WHERE farmer.email = farmer_request_accept.email
            AND (
                farmer.farmer_name LIKE '%$searchQuery%' OR 
                farmer.email LIKE '%$searchQuery%' OR 
                farmer.phone_number LIKE '%$searchQuery%' OR 
                farmer_request_accept.location LIKE '%$searchQuery%' OR 
                farmer_request_accept.acre LIKE '%$searchQuery%' OR 
                farmer_request_accept.date LIKE '%$searchQuery%' OR 
                farmer_request_accept.amount LIKE '%$searchQuery%'
            )
            ORDER BY farmer_request_accept.date, farmer_request_accept.request_id";

    $result = $con->query($sql);

    $todays_rows = [];
    $future_rows = [];

    // Separate today's rows and future rows
    while ($row = $result->fetch_assoc()) {
        if ($row['date'] == $todays_date) {
            $todays_rows[] = $row;
        } else {
            $future_rows[] = $row;
        }
    }

    // Display today's records first if any
    if (!empty($todays_rows)) { 
        echo "<tr><td colspan='9' class='table-success text-center'><strong>Today</strong></td></tr>";
    }
    foreach ($todays_rows as $row) { ?>
        <tr>
            <td><?php echo $row['farmer_name']; ?></td>
            <td><?php echo $row['email']; ?></td>
            <td><?php echo $row['phone_number']; ?></td>
            <td><?php echo $row['location']; ?></td>
            <td><?php echo $row['acre']; ?></td>
            <td><?php echo $row['date']; ?></td>
            <td><?php echo $row['amount']; ?></td>
            <td>
                <?php if ($row['payment_status'] == 1) { ?>
                    <a href="#" onclick="confirmAction('?id=<?php echo $row['request_id']; ?>&action=cancel_pay', 'Are you sure you want to cancel the farmer\'s payment? The farmer hasn\'t paid you.')">
                        <span class="icon-large">✔️</span>
                    </a>
                <?php } else { ?>
                    <a href="#" onclick="confirmAction('?id=<?php echo $row['request_id']; ?>&action=pay', 'Has the farmer paid the cost?')">
                        <span class="need-pay">Need Pay</span>
                    </a>
                <?php } ?>
            </td>
            <td>
                <?php if ($row['reap_status'] == 1) { ?>
                    <a href="#" onclick="confirmAction('?id=<?php echo $row['request_id']; ?>&action=cancel_reap', 'Are you sure you haven\'t reaped this farmer\'s acres?')">
                        <span class="icon-large">🚜</span>
                    </a>
                <?php } else { ?>
                    <a href="#" onclick="confirmAction('?id=<?php echo $row['request_id']; ?>&action=reap', 'Have you reaped the acres this farmer requested?')">
                        <span class="need-reap">Need Reap</span>
                    </a>
                <?php } ?>
            </td>
        </tr>
    <?php } ?>

    <?php if (!empty($todays_rows) && !empty($future_rows)) { ?>
        <tr><td colspan="9"><hr></td></tr>
    <?php } ?>

    <?php foreach ($future_rows as $row) { ?>
        <tr>
            <td><?php echo $row['farmer_name']; ?></td>
            <td><?php echo $row['email']; ?></td>
            <td><?php echo $row['phone_number']; ?></td>
            <td><?php echo $row['location']; ?></td>
            <td><?php echo $row['acre']; ?></td>
            <td><?php echo $row['date']; ?></td>
            <td><?php echo $row['amount']; ?></td>
            <td>
                <?php if ($row['payment_status'] == 1) { ?>
                    <a href="#" onclick="confirmAction('?id=<?php echo $row['request_id']; ?>&action=cancel_pay', 'Are you sure you want to cancel the farmer\'s payment? The farmer hasn\'t paid you.')">
                        <span class="icon-large">✔️</span>
                    </a>
                <?php } else { ?>
                    <a href="#" onclick="confirmAction('?id=<?php echo $row['request_id']; ?>&action=pay', 'Has the farmer paid the cost?')">
                        <span class="need-pay">Need Pay</span>
                    </a>
                <?php } ?>
            </td>
            <td>
                <?php if ($row['reap_status'] == 1) { ?>
                    <a href="#" onclick="confirmAction('?id=<?php echo $row['request_id']; ?>&action=cancel_reap', 'Are you sure you haven\'t reaped this farmer\'s acres?')">
                        <span class="icon-large">🚜</span>
                    </a>
                <?php } else { ?>
                    <a href="#" onclick="confirmAction('?id=<?php echo $row['request_id']; ?>&action=reap', 'Have you reaped the acres this farmer requested?')">
                        <span class="need-reap">Need Reap</span>
                    </a>
                <?php } ?>
            </td>
        </tr>
    <?php } ?>
<?php } ?>
