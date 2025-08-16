<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit();
}

$_SESSION['table'] = 'accounts';
$user = $_SESSION['user'];
include('database/connection.php');
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Transaction - Accounts Management System</title>
    <?php include('partials/app-header-scripts.php'); ?>
</head>
<body>
    <div class="dasboardMainContainer">
        <?php include('partials/app-sidebar.php'); ?>
        <div class="dashboard_content_container" id="dashboard_content_container">
            <?php include('partials/app-topnav.php'); ?>
            <div class="dashboard_content">
                <div class="dashboard_content_main">
                    <div class="row">
                        <div class="column column-12">
                            <h1 class="section_Header"><i class="fa fa-plus"></i> Create Transaction</h1>
                            <br>
                            <div id="TransactionAddFormContainer">
                                <form id="addTransactionForm" method="POST" class="appForm">
                                    <div class="appFormInputContainer">
                                        <label for="description">Description</label>
                                        <input type="text" class="appFormInput" id="description" name="description" required />
                                    </div>
                                    <div class="appFormInputContainer">
                                        <label for="type">Transaction Type</label>
                                        <select class="appFormInput" id="type" name="type" required>
                                            <option value="credit">Credit</option>
                                            <option value="debit">Debit</option>
                                        </select>
                                    </div>
                                    <div class="appFormInputContainer">
                                        <label for="credit_amount">Credit Amount</label>
                                        <input type="number" class="appFormInput" id="credit_amount" name="credit_amount" min="0" step="0.01" />
                                    </div>
                                    <div class="appFormInputContainer">
                                        <label for="debit_amount">Debit Amount</label>
                                        <input type="number" class="appFormInput" id="debit_amount" name="debit_amount" min="0" step="0.01" />
                                    </div>
                                    <button type="submit" class="appBtn">
                                        <i class="fa fa-plus"></i> Add Transaction
                                    </button>
                                </form>
                                <p id="errorMessage" style="color: red; display: none;"></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script>
    document.getElementById("addTransactionForm").addEventListener("submit", function(event) {
        event.preventDefault();
        let formData = new FormData(this);

        fetch("database/add_transaction.php", {
            method: "POST",
            body: formData
        })
        .then(response => response.json().catch(() => ({ status: "error", message: "Invalid JSON response" })))
        .then(data => {
            if (data.status === "success") {
                alert(data.message);
                location.reload();
            } else {
                document.getElementById("errorMessage").textContent = data.message;
                document.getElementById("errorMessage").style.display = "block";
            }
        })
        .catch(error => {
            document.getElementById("errorMessage").textContent = "Request failed: " + error.message;
            document.getElementById("errorMessage").style.display = "block";
        });
    });
    </script>

    <?php include('partials/app-scripts.php'); ?>
</body>
</html>
