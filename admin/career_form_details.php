<?php include('sessionheader.php'); ?>

<?php include("headerlink.php"); ?>

<div class="main-wrapper">

    <?php include("sidebar.php"); ?>

    <div class="page-wrapper">
        <div class="content">

            <?php include("header.php"); ?>

            <div class="row mb-4">
                <div class="col-sm-12">
                    <div class="d-flex justify-content-between">
                        <h3 class="page-title mb-1">Career Form Details</h3>

                        <!-- <a onclick="Addsubcategory_func('<?php //echo $cid; ?>');" class="btn btn-success btn-sm mb-1"><i class="ti ti-plus"></i> Add Sub Category</a> -->
                    </div>

                    <?php if(isset($_REQUEST["insert"]) && $_REQUEST["insert"]=="1"){ ?>
                        <div class="alert alert-solid-secondary rounded-pill alert-dismissible fade show" role="alert">
                            Successfully Added<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"><i class="fas fa-xmark"></i></button>
                        </div>
                    <?php }elseif(isset($_REQUEST["update"]) && $_REQUEST["update"]=="1"){ ?>
                        <div class="alert alert-solid-secondary rounded-pill alert-dismissible fade show" role="alert">
                            Successfully Updated<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"><i class="fas fa-xmark"></i></button>
                        </div>
                    <?php } ?>

                    <?php if(isset($_REQUEST["delete"]) && $_REQUEST["delete"]=="1"){ ?>
                        <div class="alert alert-solid-danger rounded-pill alert-dismissible fade show" role="alert">
                            Successfully Deleted<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"><i class="fas fa-xmark"></i></button>
                        </div>
                    <?php } ?>

                    <form id="myForm" method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>"
                        enctype="multipart/form-data">
                        <div class="row">
                            <div class="col-xxl-12 col-xl-12 col-lg-12 col-md-12 col-sm-12">

                                <!-- Product Information -->
                                <div class="card">
                                    <div class="card-body p-4">
                                        
                                        <div class="table-responsive">
                                            <?php
                                            $sql_1 = "SELECT `id`, `name`, `mobile_no`, `email`, `education`, `profile`, `graduation`, `created_date_time` FROM `syllabus_career_form` ORDER BY `id` DESC";
                                            $res_1 = $conn->query($sql_1);
                                            ?>

                                            <table class="table datatable" style="width:100%;">
                                                <thead class="thead-light">
                                                    <tr>
                                                        <th>#</th>
                                                        <th>Form Details</th>
                                                        <th>Education</th>
                                                        <th>Profile</th>
                                                        <th>Year of Graduation</th>
                                                        <th>Created Date</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                <?php
                                                if($res_1->num_rows > 0){
                                                $serialno = 1;
                                                while($row_1 = $res_1->fetch_array()){
                                                ?>

                                                    <tr>
                                                        <td width="10px"><?php echo $serialno; ?></td>

                                                        <td> <?php echo $row_1['name']; ?> <br><small>Mobile No.:<?php echo $row_1['mobile_no']; ?></small> <br><small>Email: <?php echo $row_1['email']; ?></small> </td>

                                                        <td> <?php echo $row_1['education']; ?></td>

                                                        <td><?php echo $row_1['profile']; ?></td>

                                                        <td><?php echo $row_1['graduation']; ?></td>

                                                        <td><?php echo date('d-m-Y', strtotime($row_1['created_date_time'])); ?> <br>
                                                        <?php echo date('h:i A', strtotime($row_1['created_date_time'])); ?>
                                                        </td>
                                                       
                                                    </tr>

                                                <?php $serialno++; }  ?>
                                                <?php } ?>
                                                
                                                </tbody>
                                            </table>
                                        </div>

                                    </div>
                                </div>
                                <!-- /Product Information -->
                            </div>
                        </div>
                    </form>

                </div>
            </div>

        </div>
        <?php include("footer.php"); ?>
    </div>

</div>

</body>
</html>