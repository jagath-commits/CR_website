<div class="header">
    <?php
        $sq_log_st = "SELECT `contact_name`,`mobile_no`,`email_id`,`address`,`last_login_date_time`,`profile_photo` FROM `users` WHERE active_status='Y' and `userid`='$uid'";
        $re_log_st = $conn->query($sq_log_st);
        $ro_log_st = $re_log_st->fetch_row();
        $log_st_NAME = $ro_log_st[0];
        $log_st_MNO = $ro_log_st[1];
        $log_st_EMAILID = $ro_log_st[2];
        $log_st_VENADDRESS = $ro_log_st[3];
        $log_st_LASTLOGINDTTM = $ro_log_st[4];
        $log_st_PROFILEPHOTO = $ro_log_st[5];
          
        ?>

    <div class="header-left active">
        <!-- class="logo logo-normal" -->
        <a href="userwelcome.php" >
            <img src="../new/logo.png" alt="Logo" style="width:80%;">
        </a>
    </div>

    <a id="mobile_btn" class="mobile_btn" href="#sidebar">
        <span class="bar-icon">
            <span></span>
            <span></span>
            <span></span>
        </span>
    </a>
    <div class="header-user">
        <div class="nav user-menu">

            <div class="nav-item nav-search-inputs me-auto" style="margin-left:auto;">
                <!-- <div class="top-nav-search">
                            <a href="javascript:void(0);" class="responsive-search">
                                <i class="fa fa-search"></i>
                            </a>
                            <form action="#" class="dropdown">
                                <div class="searchinputs" id="dropdownMenuClickable">
                                    <input type="text" placeholder="Search">
                                    <div class="search-addon">
                                        <button type="submit"><i class="ti ti-command"></i></button>
                                    </div>
                                </div>
                            </form>
                        </div> -->
            </div>

            <div class="d-flex align-items-center">
                <!-- <div class="pe-1">
                    <a href="testcart.php" class="btn btn-outline-light bg-white btn-icon position-relative me-1">
                        <i class="ti ti-shopping-cart"></i>
                        <span class="chat-status-dot"></span>
                    </a>
                </div> -->
                <div class="dropdown ms-1">
                    <a href="javascript:void(0);" class="dropdown-toggle d-flex align-items-center"
                        data-bs-toggle="dropdown">
                        <span class="avatar avatar-md rounded">
                            
                            <?php
                            if(isset($log_st_PROFILEPHOTO) && $log_st_PROFILEPHOTO!=''){
                                $profilephoto = $log_st_PROFILEPHOTO;
                            }else{
                                $profilephoto = "images/staff_logo_2.png";
                            }
                            ?>
                            
                            <img src="<?php echo $profilephoto; ?>" alt="Img" class="img-fluid">
                            
                            
                            
                        </span>&nbsp;
                        <span><?php echo $log_st_NAME; ?></span>
                    </a>
                    <div class="dropdown-menu">
                        <div class="d-block">
                            <div class="d-flex align-items-center p-2">
                                <span class="avatar avatar-md me-2 online avatar-rounded">
                                    <img src="<?php echo $profilephoto; ?>" alt="img">
                                </span>
                                <div>
                                    <h6 class=""><?php echo $log_st_NAME; ?></h6>
                                    <p class="text-primary mb-0">Admin</p>
                                </div>
                            </div>
                            <hr class="m-0">
                            <a class="dropdown-item d-inline-flex align-items-center p-2" href="profile.php">
                                <i class="ti ti-user-circle me-2"></i>My Profile</a>
                            <hr class="m-0">
                            <a class="dropdown-item d-inline-flex align-items-center p-2" href="logout.php"><i
                                    class="ti ti-login me-2"></i>Logout</a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <div class="dropdown mobile-user-menu">
        <a href="javascript:void(0);" class="nav-link dropdown-toggle" data-bs-toggle="dropdown"
            aria-expanded="false"><i class="fa fa-ellipsis-v"></i></a>
        <div class="dropdown-menu dropdown-menu-end">
            <a class="dropdown-item" href="profile.php">My Profile</a>
            <a class="dropdown-item" href="logout.php">Logout</a>
        </div>
    </div>

</div>