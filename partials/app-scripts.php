<script>
    $(document).ready(function () {
    $("#addUserForm").on("submit", function (e) {
        e.preventDefault(); // Prevent default form submission

        var formData = $(this).serialize(); // Serialize form data

        $(".appBtn").prop("disabled", true); // Disable button to prevent duplicate submissions

        $.ajax({
            type: "POST",
            url: "add.php",
            data: formData,
            dataType: "json",
            success: function (response) {
                alert(response.message); // Display success message
                if (response.status === "success") {
                    $("#addUserForm")[0].reset(); // Reset form after successful submission
                }
            },
            complete: function () {
                $(".appBtn").prop("disabled", false); // Re-enable button
            }
        });
    });
});
</script>

<script>
        // Existing script for adding users
        document.getElementById("addUserForm").addEventListener("submit", function(event) {
            event.preventDefault(); // Prevent default form submission

            let formData = new FormData(this);

            fetch("database/add.php", {
                method: "POST",
                body: formData
            })
            .then(response => response.json()) // Expect JSON response
            .then(data => {
                if (data.status === "exists") {
                    // User already exists, ask for confirmation
                    if (confirm(data.message)) {
                        let forceFormData = new FormData();
                        formData.forEach((value, key) => forceFormData.append(key, value));
                        forceFormData.append("force_insert", "true"); // Add force insert flag

                        fetch("database/add.php", {
                            method: "POST",
                            body: forceFormData
                        })
                        .then(response => response.json())
                        .then(forceData => {
                            if (forceData.status === "success") {
                                alert(forceData.message);
                                loadUsers(); // Refresh user list
                                document.getElementById("addUserForm").reset();
                            } else {
                                alert("Error: " + forceData.message);
                            }
                        })
                        .catch(error => console.error('Error:', error));
                    }
                } else if (data.status === "success") {
                    alert(data.message);
                    loadUsers(); // Refresh user list
                    document.getElementById("addUserForm").reset();
                } else {
                    alert("Error: " + data.message);
                }
            })
            .catch(error => console.error('Error:', error));
        });

        // Function to refresh user list dynamically
        function loadUsers() {
            fetch("database/show-users.php")
            .then(response => response.text())
            .then(data => {
                document.getElementById("usersList").innerHTML = data;
            })
            .catch(error => console.error('Error loading users:', error));
        }

    </script>

<script>
        // Existing script for adding users
        document.getElementById("addUserForm").addEventListener("submit", function(event) {
            event.preventDefault(); // Prevent default form submission

            let formData = new FormData(this);

            fetch("database/add.php", {
                method: "POST",
                body: formData
            })
            .then(response => response.json()) // Expect JSON response
            .then(data => {
                if (data.status === "exists") {
                    // User already exists, ask for confirmation
                    if (confirm(data.message)) {
                        let forceFormData = new FormData();
                        formData.forEach((value, key) => forceFormData.append(key, value));
                        forceFormData.append("force_insert", "true"); // Add force insert flag

                        fetch("database/add.php", {
                            method: "POST",
                            body: forceFormData
                        })
                        .then(response => response.json())
                        .then(forceData => {
                            if (forceData.status === "success") {
                                alert(forceData.message);
                                loadUsers(); // Refresh user list
                                document.getElementById("addUserForm").reset();
                            } else {
                                alert("Error: " + forceData.message);
                            }
                        })
                        .catch(error => console.error('Error:', error));
                    }
                } else if (data.status === "success") {
                    alert(data.message);
                    loadUsers(); // Refresh user list
                    document.getElementById("addUserForm").reset();
                } else {
                    alert("Error: " + data.message);
                }
            })
            .catch(error => console.error('Error:', error));
        });

        // Function to refresh user list dynamically
        function loadUsers() {
            fetch("database/show-users.php")
            .then(response => response.text())
            .then(data => {
                document.getElementById("usersList").innerHTML = data;
            })
            .catch(error => console.error('Error loading users:', error));
        }

        // 🔹 Delete User Script (using jQuery and BootstrapDialog)
        $(document).ready(function() {
            // Handle delete button click
            $(document).on("click", ".deleteUser", function() {
                const userId = $(this).data("id");
                const triggerElement = $(this); // Store the element that triggered the modal

                // Show confirmation dialog
                const dialog = new BootstrapDialog({
                    title: "Delete User",
                    message: "Are you sure you want to delete this user?",
                    type: BootstrapDialog.TYPE_WARNING,
                    closable: true,
                    draggable: true,
                    buttons: [{
                        label: "Delete",
                        cssClass: "btn-danger",
                        action: function(dialogRef) {
                            // Send AJAX request to delete the user
                            $.ajax({
                                url: "database/delete.php",
                                method: "DELETE",
                                data: { id: userId },
                                success: function(response) {
                                    if (response.status === "success") {
                                        BootstrapDialog.alert({
                                            title: "Success",
                                            message: response.message,
                                            type: BootstrapDialog.TYPE_SUCCESS,
                                            callback: function() {
                                                loadUsers(); // Refresh the user list
                                            }
                                        });
                                    } else {
                                        BootstrapDialog.alert({
                                            title: "Error",
                                            message: response.message,
                                            type: BootstrapDialog.TYPE_DANGER
                                        });
                                    }
                                },
                                error: function(xhr, status, error) {
                                    BootstrapDialog.alert({
                                        title: "Error",
                                        message: "An error occurred: " + error,
                                        type: BootstrapDialog.TYPE_DANGER
                                    });
                                }
                            });
                            dialogRef.close();
                        }
                    }, {
                        label: "Cancel",
                        cssClass: "btn-default",
                        action: function(dialogRef) {
                            dialogRef.close();
                        }
                    }],
                    onshown: function(dialogRef) {
                        // Remove inert when the modal is shown
                        dialogRef.getModal().prop("inert", false);

                        // Focus the first button in the modal
                        dialogRef.getModal().find("button:first").focus();
                    },
                    onhidden: function(dialogRef) {
                        // Add inert when the modal is hidden
                        dialogRef.getModal().prop("inert", true);

                        // Return focus to the trigger element
                        triggerElement.focus();
                    }
                });

                // Open the dialog
                dialog.open();
            });

            // Handle update button click
            $(document).on("click", ".updateUser", function() {
                const userId = $(this).data("userid");

                // Fetch user data
                $.ajax({
                    url: "database/get-user.php",
                    method: "GET",
                    data: { id: userId },
                    success: function(response) {
                        if (response.status === "success") {
                            // Pre-fill the form with user data
                            $("#updateUserId").val(response.user.id);
                            $("#updateFirstName").val(response.user.first_name);
                            $("#updateLastName").val(response.user.last_name);
                            $("#updateEmail").val(response.user.email);

                            // Show the modal
                            $("#updateUserModal").modal("show");
                        } else {
                            alert("Error: " + response.message);
                        }
                    },
                    error: function(xhr, status, error) {
                        alert("An error occurred: " + error);
                    }
                });
            });

            // Handle update form submission
            $("#updateUserForm").on("submit", function(event) {
                event.preventDefault();

                let formData = $(this).serialize();

                $.ajax({
                    url: "database/update.php",
                    method: "POST",
                    data: formData,
                    success: function(response) {
                        if (response.status === "success") {
                            alert(response.message);
                            loadUsers(); // Refresh user list
                            $("#updateUserModal").modal("hide");
                        } else {
                            alert("Error: " + response.message);
                        }
                    },
                    error: function(xhr, status, error) {
                        alert("An error occurred: " + error);
                    }
                });
            });
        });
    </script>