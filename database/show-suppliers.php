<?php
require 'connection.php';

try {
    $stmt = $conn->prepare("SELECT * FROM suppliers ORDER BY id DESC");
    $stmt->execute();
    $suppliers = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo "<table class='table table-bordered'>
            <thead>
                <tr>
                    <th>Index</th>
                    <th>Supplier Name</th>
                    <th>On-Time Delivery Rate</th>
                    <th>Quality Rating</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>";

    $index = 1;
    foreach ($suppliers as $supplier) {
        echo "<tr id='row-{$supplier['id']}'>
                <td>{$index}</td>
                <td class='supplierName'>" . htmlspecialchars($supplier['name']) . "</td>
                <td class='onTimeDeliveryRate'>" . htmlspecialchars($supplier['on_time_delivery_rate']) . "%</td>
                <td class='qualityRating'>" . htmlspecialchars($supplier['quality_rating']) . "</td>
                <td>
                    <button class='btn btn-warning editSupplier' data-id='" . $supplier['id'] . "'>
                        <i class='fa fa-pencil'></i> Edit
                    </button>
                    <button class='btn btn-danger deleteSupplier' data-id='" . $supplier['id'] . "'>
                        <i class='fa fa-trash'></i> Delete
                    </button>
                </td>
              </tr>";
        $index++;
    }

    echo "</tbody></table>";
    echo "<p><strong>Total Suppliers: " . count($suppliers) . "</strong></p>";

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>

<!-- jQuery and BootstrapDialog -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap3-dialog/1.35.4/js/bootstrap-dialog.min.js"></script>

<script>
$(document).ready(function() {
    // Edit Supplier
    $(".editSupplier").click(function() {
        var supplierId = $(this).data("id");

        $.ajax({
            url: "database/get-suppliers.php",
            type: "POST",
            data: { id: supplierId },
            dataType: "json",
            success: function(response) {
                if(response) {
                    $("#updateSupplierId").val(response.id);
                    $("#updateSupplierName").val(response.name);
                    $("#updateSupplierOnTimeDelivery").val(response.on_time_delivery_rate);
                    $("#updateSupplierQualityRating").val(response.quality_rating);
                    $("#updateSupplierModal").modal("show");
                } else {
                    alert("Error fetching supplier details.");
                }
            },
            error: function(xhr) {
                alert("Error: " + xhr.responseText);
            }
        });
    });

    // Delete Supplier
    $(".deleteSupplier").click(function() {
        var supplierId = $(this).data("id");
        var row = $("#row-" + supplierId);

        BootstrapDialog.confirm({
            title: 'Confirm Delete',
            message: 'Are you sure you want to delete this supplier?',
            type: BootstrapDialog.TYPE_DANGER,
            btnCancelLabel: 'Cancel',
            btnOKLabel: 'Delete',
            callback: function(result) {
                if (result) {
                    $.ajax({
                        url: "database/delete-suppliers.php",
                        type: "POST",
                        data: { id: supplierId },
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
                            alert("Error deleting supplier: " + xhr.status + " " + xhr.statusText);
                        }
                    });
                }
            }
        });
    });
});
</script>
