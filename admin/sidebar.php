<?php
$curPageName = substr($_SERVER["SCRIPT_NAME"],strrpos($_SERVER["SCRIPT_NAME"],"/")+1);  
//echo basename($_SERVER['PHP_SELF']); 

$dashboard_a = '';
if($curPageName == 'userwelcome.php') { $dashboard_a = 'active'; }

$careerform_a = '';
if(($curPageName == 'career_form_details.php')) { $careerform_a = 'active'; }

$payment_a = '';
if(($curPageName == 'payment_details.php')) { $payment_a = 'active'; }

$profile_a = $profile_a1 = '';
if(($curPageName == 'profile.php') || ($curPageName == 'edit_profile.php')) { $profile_a = 'active'; $profile_a1 = 'active'; }


?>

<div class="sidebar" id="sidebar">
    <div class="sidebar-inner slimscroll">
        <div id="sidebar-menu" class="sidebar-menu">
            <ul>
                <li>
                    <h6 class="submenu-hdr"><span>Main</span></h6>
                    <ul>
                        <li class="submeu <?php echo $dashboard_a; ?>">
                            <a href="userwelcome.php" ><i class="ti ti-layout-dashboard"></i><span>Dashboard</span></a>
                        </li>

                        <li class="submeu <?php echo $careerform_a; ?>">
                            <a href="career_form_details.php" ><i class="fa fa-file"></i><span>Career Form Details</span></a>
                        </li>

                        <li class="submeu <?php echo $payment_a; ?>">
                            <a href="payment_details.php" ><i class="fa fa-credit-card"></i><span>Payment Details</span></a>
                        </li>
                    </ul>
                </li>


                <li>
                    <h6 class="submenu-hdr"><span>Settings</span></h6>
                    <ul>
                        <li class="submenu <?php //echo $profile_a; ?>" >
                            <a href="javascript:void(0);"><i class="ti ti-settings"></i><span>Settings</span><span class="menu-arrow"></span></a>
                            <ul>
                                <li><a href="profile.php" class="<?php echo $profile_a1; ?>">Profile</a></li>
                                <li><a href="logout.php">Logout</a></li>
                            </ul>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</div>