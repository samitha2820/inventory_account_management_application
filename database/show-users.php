<?php
require 'connection.php';

try {
    $stmt = $conn->prepare("SELECT * FROM users ORDER BY id DESC");
    $stmt->execute();
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo "<table class='table table-bordered'>
            <thead>
                <tr>
                    <th>Index</th>
                    <th>First Name</th>
                    <th>Last Name</th>
                    <th>Email</th>
                    <th>Created At</th>
                    <th>Updated At</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>";

    $index = 1;
    foreach ($users as $user) {
        echo "<tr id='row-{$user['id']}'>
                <td>{$index}</td>
                <td class='firstName'>" . htmlspecialchars($user['first_name']) . "</td>
                <td class='lastName'>" . htmlspecialchars($user['last_name']) . "</td>
                <td class='email'>" . htmlspecialchars($user['email']) . "</td>
                <td>" . date('M d, Y @ h:i A', strtotime($user['created_at'])) . "</td>
                <td>" . date('M d, Y @ h:i A', strtotime($user['updated_at'])) . "</td>
                <td>
                    <button class='btn btn-warning updateUser' data-userid='" . $user['id'] . "'>
                        <i class='fa fa-pencil'></i> Edit
                    </button>
                    <button class='btn btn-danger deleteUser' data-id='" . $user['id'] . "'>
                        <i class='fa fa-trash'></i> Delete
                    </button>
                </td>
              </tr>";
        $index++;
    }

    echo "</tbody></table>";
    echo "<p><strong>Total Users: " . count($users) . "</strong></p>";

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>

<!-- jQuery and BootstrapDialog -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap3-dialog/1.35.4/js/bootstrap-dialog.min.js"></script>

<script>
$(document).ready(function() {
    $(".deleteUser").click(function() {
        var userId = $(this).data("id");
        var row = $("#row-" + userId);

        BootstrapDialog.confirm({
            title: 'Confirm Delete',
            message: 'Are you sure you want to delete this user?',
            type: BootstrapDialog.TYPE_DANGER,
            btnCancelLabel: 'Cancel',
            btnOKLabel: 'Delete',
            callback: function(result) {
                if (result) {
                    $.ajax({
                        url: "database/delete.php",
                        type: "POST",
                        data: { id: userId },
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
                        error: function(xhr, status, error) {
                            alert("Error deleting user: " + xhr.status + " " + xhr.statusText);
                        }
                    });
                }
            },
            onshow: function(dialogRef) {
                dialogRef.getModal().removeAttr("aria-hidden");
            }
        });
    });
});
</script>
