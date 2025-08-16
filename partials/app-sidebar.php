<?php
// Ensure $_SESSION['user'] is set and is an array before accessing it
$users = isset($_SESSION['user']) && is_array($_SESSION['user']) ? $_SESSION['user'] : ['first_name' => 'Guest', 'last_name' => 'User'];
?>
<div class="dashboard_sidebar" id="dashboard_sidebar">
    <h3 class="dashboard_logo" id="dashboard_logo">IMS</h3>
    <div class="dashboard_sidebar_user">
        <img src="images/User.png" alt="User image." id="userImage" />
        <span><?php echo $users['first_name'] . ' ' . $users['last_name']; ?></span>
    </div>
    <div class="dashboard_sidebar_menus">
        <u1 class="dashboard_menu_lists">
        <li class="liMainMenu">
    <a href="javascript:void(0);" class="liMainMenu_link">
        <i class="fa fa-dashboard"></i> 
        <span class="menuText">Dashboard       </span>
        <i class="fa fa-angle-left triggerMenu"></i> 
    </a>

    <ul class="subMenus" style="background-color: #acaca0;">
    <li><a class="subMenuLink" href="/IMS/dashboard.php#supplier-efficiency"><i class="fa fa-circle-o"></i> Supplier Efficiency Ranking</a></li>
<li><a class="subMenuLink" href="/IMS/dashboard.php#treemap"><i class="fa fa-circle-o"></i> Supplier Efficiency Treemap</a></li>
<li><a class="subMenuLink" href="/IMS/dashboard.php#ai-reorder"><i class="fa fa-circle-o"></i> AI-Predicted Reorder Levels (LSTM/ARIMA)</a></li>
<li><a class="subMenuLink" href="/IMS/dashboard.php#reorder-suggestions"><i class="fa fa-circle-o"></i> Reorder Suggestions</a></li>
<li><a class="subMenuLink" href="/IMS/dashboard.php#material-tracking"><i class="fa fa-circle-o"></i> Material Availability Tracking (Q-Learning)</a></li>

    </ul>
</li>

            <li class="liMainMenu">
            <a href="javascript:void(0);" class="liMainMenu_link">
                    <i class="fa fa-tag"></i> 
                    <span class="menuText">Product Management</span>
                    <i class="fa fa-angle-left triggerMenu"></i> 
                </a>
                <ul class="subMenus"style="background-color: #acaca0;">
                    <li><a class="subMenuLink" href="./product-view.php"><i class="fa fa-circle-o"></i> View Product</a></li>
                    <li><a class="subMenuLink" href="./product-add.php"><i class="fa fa-circle-o"></i> Add Product</a></li>
                </ul>
            </li>
            <li class="liMainMenu">
                <a href="javascript:void(0);" class="liMainMenu_link">
                    <i class="fa fa-truck"></i> 
                    <span class="menuText">Supplier Management</span>
                    <i class="fa fa-angle-left triggerMenu"></i> 
                </a>
                <ul class="subMenus"style="background-color: #acaca0;">
                    <li><a class="subMenuLink" href="./view-supplier.php"><i class="fa fa-circle-o"></i> View Supplier</a></li>
                    <li><a class="subMenuLink" href="./add-supplier.php"><i class="fa fa-circle-o"></i> Add Supplier</a></li>
                </ul>
            </li>
            <li class="liMainMenu">
                <a href="javascript:void(0);" class="liMainMenu_link">
                    <i class="fa fa-users"></i> 
                    <span class="menuText">User Management     </span>
                    <i class="fa fa-angle-left triggerMenu"></i> 
                </a>
                <ul class="subMenus"style="background-color: #acaca0;">
                    <li><a class="subMenuLink" href="./users-view.php"><i class="fa fa-circle-o"></i> View Users</a></li>
                    <li><a class="subMenuLink" href="./users-add.php"><i class="fa fa-circle-o"></i> Add User</a></li>
                </ul>
            </li>
            <li class="liMainMenu">
                <a href="javascript:void(0);" class="liMainMenu_link">
                    <i class="fa fa-users"></i> 
                    <span class="menuText">Accounts management    </span>
                    <i class="fa fa-angle-left triggerMenu"></i> 
                </a>
                <ul class="subMenus"style="background-color: #acaca0;">
                    <li><a class="subMenuLink" href="./view-accounts.php"><i class="fa fa-circle-o"></i> view account </a></li>
                    <li><a class="subMenuLink" href="./add-accounts.php"><i class="fa fa-circle-o"></i> Add User</a></li>
                </ul>
            </li>
        </u1>
    </div>
</div>

<!-- Link the dropdown.js file -->
<script src="js/dropdown.js"></script>