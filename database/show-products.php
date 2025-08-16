<?php
require 'connection.php';

try {
    $stmt = $conn->prepare("SELECT id, img, product_name, description, created_at, updated_at FROM products ORDER BY id DESC");
    $stmt->execute();
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
    ?>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>IMAGE</th>
                <th>PRODUCT NAME</th>
                <th>DESCRIPTION</th>
                <th>CREATED AT</th>
                <th>UPDATED AT</th>
                <th>ACTION</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($products) > 0): ?>
                <?php $index = 1; ?>
                <?php foreach ($products as $product): ?>
                    <tr id="row-<?= $product['id']; ?>">
                        <td><?= $index++; ?></td>
                        <td>
                            <img src="<?= htmlspecialchars($product['img']); ?>" width="70" height="70" style="object-fit: cover; border-radius: 5px;">
                        </td>
                        <td><?= htmlspecialchars($product['product_name']); ?></td>
                        <td><?= htmlspecialchars($product['description']); ?></td>
                        <td><?= date('M d, Y @ h:i A', strtotime($product['created_at'])); ?></td>
                        <td><?= date('M d, Y @ h:i A', strtotime($product['updated_at'])); ?></td>
                        <td>
                            <button class="btn btn-warning editProduct" data-id="<?= $product['id']; ?>">
                                <i class="fa fa-pencil"></i> Edit
                            </button>
                            <button class="btn btn-danger deleteProduct" data-id="<?= $product['id']; ?>">
                                <i class="fa fa-trash"></i> Delete
                            </button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7" class="text-center">No products found.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <p><strong><?= count($products); ?> PRODUCTS</strong></p>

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
    // Edit Product
    $(".editProduct").click(function() {
        var productId = $(this).data("id");

        $.ajax({
            url: "database/get-product.php",
            type: "POST",
            data: { id: productId },
            dataType: "json",
            success: function(response) {
                if(response) {
                    $("#updateProductId").val(response.id);
                    $("#updateProductName").val(response.product_name);
                    $("#updateProductPrice").val(response.price);
                    $("#updateProductStock").val(response.stock);
                    $("#updateProductModal").modal("show");
                } else {
                    alert("Error fetching product details.");
                }
            },
            error: function(xhr) {
                alert("Error: " + xhr.responseText);
            }
        });
    });

    // Delete Product
    $(".deleteProduct").click(function() {
        var productId = $(this).data("id");
        var row = $("#row-" + productId);

        BootstrapDialog.confirm({
            title: 'Confirm Delete',
            message: 'Are you sure you want to delete this product?',
            type: BootstrapDialog.TYPE_DANGER,
            btnCancelLabel: 'Cancel',
            btnOKLabel: 'Delete',
            callback: function(result) {
                if (result) {
                    $.ajax({
                        url: "database/delete-product.php",
                        type: "POST",
                        data: { id: productId },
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
                            alert("Error deleting product: " + xhr.status + " " + xhr.statusText);
                        }
                    });
                }
            }
        });
    });
});
</script>
