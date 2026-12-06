<?php
// Shared by the order pages: status values stored in orders.status (label in lists, step 1-4 in the tracker),
// and the order list rows used by Order History and the Profile dashboard.
$orderStatuses = [
    'process'   => ['label' => 'Processing', 'step' => 2],
    'onway'     => ['label' => 'on the way', 'step' => 3],
    'completed' => ['label' => 'Completed',  'step' => 4],
];
function order_status($status) {
    global $orderStatuses;
    return $orderStatuses[$status] ?? ['label' => ucfirst($status), 'step' => 2];
}

// Orders of one user grouped by checkout (order_code), newest first.
function fetch_order_list($con, $user_id, $limit, $offset = 0) {
    return mysqli_stmt_get_result(db_exec(
        $con,
        "SELECT order_code, MIN(created_at) AS created_at, SUM(subtotal) AS total, COUNT(*) AS products, MIN(status) AS status FROM orders WHERE user_id = ? GROUP BY order_code ORDER BY MIN(created_at) DESC, MAX(id) DESC LIMIT ? OFFSET ?",
        'iii',
        [$user_id, $limit, $offset]
    ));
}

function render_order_rows($orders) {
    foreach ($orders as $o) { ?>
            <tr>
              <td data-label="Order ID">#<?= htmlspecialchars($o['order_code']) ?></td>
              <td data-label="Date"><?= htmlspecialchars(date('j M, Y', strtotime($o['created_at']))) ?></td>
              <td data-label="Total">Rp<?= number_format($o['total'], 0, ',', '.') ?> (<?= (int)$o['products'] ?> <?= (int)$o['products'] === 1 ? 'Product' : 'Products' ?>)</td>
              <td data-label="Status"><?= htmlspecialchars(order_status($o['status'])['label']) ?></td>
              <td class="order-action"><a href="order-details.php?code=<?= urlencode($o['order_code']) ?>">View Details</a></td>
            </tr>
<?php }
}
