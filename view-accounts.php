<?php
session_start();
include('database/connection.php');
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Accounts - Accounts Management System</title>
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
                        <!-- Accounts List -->
                        <div class="column column-12">
                            <h1 class="section_Header"><i class="fa fa-list"></i> List of Transactions</h1>
                            <br>
                            <div class="section_content">
                                <div class="accounts" id="accountsList" style="overflow-y: auto; max-height: 400px;">
                                    <?php include 'database/show-accounts.php'; ?> <!-- 🔹 Transactions loaded from show-accounts.php -->
                                </div>
                            </div>
                        </div> <!-- End Accounts List -->
                    </div> <!-- End Row -->
                </div>
            </div>
        </div>
    </div>

    <!-- Update Transaction Modal -->
    <div id="updateAccountModal" class="modal fade" role="dialog">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Update Transaction</h4>
                </div>
                <div class="modal-body">
                    <form id="updateAccountForm" method="POST" class="appForm">
                        <input type="hidden" id="updateTransactionId" name="id">
                        <div class="appFormInputContainer">
                            <label for="updateDescription">Description</label>
                            <input type="text" class="appFormInput" id="updateDescription" name="description" required />
                        </div>
                        <div class="appFormInputContainer">
                            <label for="updateType">Transaction Type</label>
                            <select class="appFormInput" id="updateType" name="type" required>
                                <option value="credit">Credit</option>
                                <option value="debit">Debit</option>
                            </select>
                        </div>
                        <div class="appFormInputContainer">
                            <label for="updateCreditAmount">Credit Amount</label>
                            <input type="number" class="appFormInput" id="updateCreditAmount" name="credit_amount" min="0" step="0.01" />
                        </div>
                        <div class="appFormInputContainer">
                            <label for="updateDebitAmount">Debit Amount</label>
                            <input type="number" class="appFormInput" id="updateDebitAmount" name="debit_amount" min="0" step="0.01" />
                        </div>
                        <button type="submit" class="appBtn">
                            <i class="fa fa-save"></i> Update Transaction
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <?php include('partials/app-scripts.php'); ?>

</body>
</html>
