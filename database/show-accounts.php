<?php
require 'connection.php';

try {
    $stmt = $conn->prepare("SELECT transaction_id, description, type, credit_amount, debit_amount, created_at, updated_at FROM accounts ORDER BY transaction_id DESC");
    $stmt->execute();
    $accounts = $stmt->fetchAll(PDO::FETCH_ASSOC);
    ?>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>TRANSACTION ID</th>
                <th>DESCRIPTION</th>
                <th>TYPE</th>
                <th>CREDIT AMOUNT</th>
                <th>DEBIT AMOUNT</th>
                <th>CREATED AT</th>
                <th>UPDATED AT</th>
                <th>ACTION</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($accounts) > 0): ?>
                <?php $index = 1; ?>
                <?php foreach ($accounts as $account): ?>
                    <tr id="row-<?= $account['transaction_id']; ?>">
                        <td><?= $index++; ?></td>
                        <td><?= htmlspecialchars($account['transaction_id']); ?></td>
                        <td><?= htmlspecialchars($account['description']); ?></td>
                        <td><?= htmlspecialchars($account['type']); ?></td>
                        <td><?= htmlspecialchars($account['credit_amount']); ?></td>
                        <td><?= htmlspecialchars($account['debit_amount']); ?></td>
                        <td><?= date('M d, Y @ h:i A', strtotime($account['created_at'])); ?></td>
                        <td><?= date('M d, Y @ h:i A', strtotime($account['updated_at'])); ?></td>
                        <td>
                            <button class="btn btn-warning editAccount" data-id="<?= $account['transaction_id']; ?>">
                                <i class="fa fa-pencil"></i> Edit
                            </button>
                            <button class="btn btn-danger deleteAccount" data-id="<?= $account['transaction_id']; ?>">
                                <i class="fa fa-trash"></i> Delete
                            </button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="9" class="text-center">No transactions found.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <p><strong><?= count($accounts); ?> TRANSACTIONS</strong></p>

<?php
} catch (PDOException $e) {
    echo "<p class='text-danger'>Error: " . htmlspecialchars($e->getMessage()) . "</p>";
}
?>

<!-- jQuery and BootstrapDialog -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap3-dialog/1.35.4/js/bootstrap-dialog.min.js"></script>

<script>
$(document).ready(function() {
    // Edit Account
    $(".editAccount").click(function() {
        var transactionId = $(this).data("id");

        $.ajax({
            url: "database/get-accounts.php",
            type: "POST",
            data: { id: transactionId },
            dataType: "json",
            success: function(response) {
                if(response) {
                    $("#updateTransactionId").val(response.transaction_id);
                    $("#updateDescription").val(response.description);
                    $("#updateType").val(response.type);
                    $("#updateCreditAmount").val(response.credit_amount);
                    $("#updateDebitAmount").val(response.debit_amount);
                    $("#updateAccountModal").modal("show");
                } else {
                    alert("Error fetching account details.");
                }
            },
            error: function(xhr) {
                alert("Error: " + xhr.responseText);
            }
        });
    });

    // Delete Account
    $(".deleteAccount").click(function() {
        var transactionId = $(this).data("id");
        var row = $("#row-" + transactionId);

        BootstrapDialog.confirm({
            title: 'Confirm Delete',
            message: 'Are you sure you want to delete this transaction?',
            type: BootstrapDialog.TYPE_DANGER,
            btnCancelLabel: 'Cancel',
            btnOKLabel: 'Delete',
            callback: function(result) {
                if (result) {
                    $.ajax({
                        url: "database/delete-accounts.php",
                        type: "POST",
                        data: { id: transactionId },
                        dataType: "json",
                        success: function(response) {
                            if (response.status === "success") {
                                row.fadeOut(500, function() {
                                    row.remove();
                                });
                            } else {
                                alert(response.message);
                            }
                        },
                        error: function(xhr) {
                            alert("Error deleting transaction: " + xhr.status + " " + xhr.statusText);
                        }
                    });
                }
            }
        });
    });
});
</script>
