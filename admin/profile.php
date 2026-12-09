<?php include('sessionheader.php'); ?>
<?php include("headerlink.php"); ?>

<div class="main-wrapper">

    <?php include("sidebar.php"); ?>

    <div class="page-wrapper">
        <div class="content">

            <?php include("header.php"); ?>

            <div class="row">
                <div class="col-md-12">
                    <div class="d-md-flex d-block align-items-center justify-content-between mb-3">
                        <div class="my-auto mb-2">
                            <h3 class="page-title mb-1">Profile Details</h3>
                        </div>
                    </div>
                </div>
            </div>

            <?php if(isset($_REQUEST["insert"]) && $_REQUEST['insert'] == 1) { ?>
            <div class="alert alert-success rounded-pill alert-dismissible fade show">
                <strong>Successfully</strong> Profile Added.
                <button type="button" class="btn-close custom-close" data-bs-dismiss="alert" aria-label="Close"
                    fdprocessedid="ybfgcr"><i class="fas fa-xmark"></i></button>
            </div>

            <?php }elseif(isset($_REQUEST["update"]) && $_REQUEST['update'] == 1) { ?>
            <div class="alert alert-success rounded-pill alert-dismissible fade show">
                <strong>Successfully</strong> Profile Updated.
                <button type="button" class="btn-close custom-close" data-bs-dismiss="alert" aria-label="Close"
                    fdprocessedid="ybfgcr"><i class="fas fa-xmark"></i></button>
            </div>

            <?php } ?>

            <?php
            $sql_prof = "SELECT `userid`, `username`, `profile_photo`, `contact_name`, `mobile_no`, `email_id`, `address`, `user_type`, `last_login_date_time` FROM `users` WHERE `userid`='$uid' AND `active_status`='Y' ";
            $result_prof = $conn->query($sql_prof);
            $row_prof = $result_prof->fetch_array();

            ?>

            <div class="row" style="transform: none;">
                <div class="col-xxl-8 col-xl-4 theiaStickySidebar"
                    style="position: relative; overflow: visible; box-sizing: border-box; min-height: 1px;">
                    <div class="theiaStickySidebar"
                        style="padding-top: 0px; padding-bottom: 1px; position: static; transform: none;">
                        <div class="card border-white">
                            <div class="card-header">
                                <div class="d-flex align-items-center">
                                    <div
                                        class="d-flex align-items-center justify-content-center avatar avatar-xxl border border-dashed me-2 flex-shrink-0 text-dark frames">

                                        <?php
                                        if(isset($row_prof["profile_photo"]) && $row_prof["profile_photo"]!=''){
                                            $profilephoto = $row_prof["profile_photo"];
                                        }else{
                                            $profilephoto = "images/staff_logo_2.png";
                                        }
                                        ?>

                                        <img src="<?php echo $profilephoto; ?>" class="img-fluid" alt="img">
                                    </div>

                                    <div class="overflow-hidden" style="width:100% !important;">
                                        <h4 class="mb-2 text-truncate"
                                            style=" font-size: 22px;text-transform: capitalize;">
                                            <?php echo $row_prof["contact_name"]; ?></h4>

                                        <div class="d-flex align-items-center justify-content-between">
                                            <span class="badge badge-soft-danger d-inline-flex align-items-center"><i
                                                    class="ti ti-circle-filled"></i><?php echo $row_prof["user_type"]; ?></span>

                                            <h6 class="btn btn-primary btn-sm"><a href="edit_profile.php"
                                                    style="color:#fff"> <i class="ti ti-edit-circle"></i> Edit
                                                    Profile</a></h6>
                                        </div>

                                        <!-- <p class="text-primary">AD1256589</p> -->
                                    </div>
                                </div>
                            </div>

                            <div class="card-body">
                                <h5 class="mb-3"> Contact Info</h5>
                                <div class="d-flex align-items-center mb-3">
                                    <span
                                        class="avatar avatar-md bg-light-300 rounded me-2 flex-shrink-0 text-default"><i
                                            class="ti ti-phone"></i></span>

                                    <div>
                                        <span class="text-dark fw-medium mb-1">Phone Number</span>
                                        <p> <?php echo $row_prof["mobile_no"]; ?></p>
                                    </div>
                                </div>

                                <div class="d-flex align-items-center mb-3">
                                    <span class="avatar avatar-md bg-light-300 rounded me-2 flex-shrink-0 text-default"><i
                                            class="ti ti-mail"></i></span>

                                    <div>
                                        <span class="text-dark fw-medium mb-1">Email Id</span>
                                        <p><?php echo $row_prof["email_id"]; ?></p>
                                    </div>
                                </div>

                                <div class="d-flex align-items-center mb-3">
                                    <span
                                        class="avatar avatar-md bg-light-300 rounded me-2 flex-shrink-0 text-default"><i
                                            class="fe fe-map"></i></span>

                                    <div>
                                        <span class="text-dark fw-medium mb-1">Address</span>
                                        <p><?php echo $row_prof["address"]; ?></p>
                                    </div>
                                </div>

                                <div class="d-flex align-items-center mb-3">
                                    <span
                                        class="avatar avatar-md bg-light-300 rounded me-2 flex-shrink-0 text-default"><i
                                            class="fa fa-user-circle"></i></span>

                                    <div>
                                        <span class="text-dark fw-medium mb-1">Username</span>
                                        <p><?php echo $row_prof["username"]; ?></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <?php include("footer.php"); ?>

    </div>
</div>

</body>

</html>