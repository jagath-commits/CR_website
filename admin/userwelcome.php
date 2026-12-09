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
                        <h3 class="page-title mb-1">Overview</h3>
                    </div>

                    <div class="row">
                        <!-- Total Payments -->
                        <div class="col-xxl-3 col-sm-6 d-flex">
                            <div class="card flex-fill animate-card border-0">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar avatar-xl bg-primary-transparent me-2 p-1">
                                            <!-- <img src="assets/img/icons/student.svg" alt="img"> -->
                                             <i class="fa fa-credit-card fs-28"></i>
                                        </div>
                                        <div class="overflow-hidden flex-fill">
                                            <?php
                                            $sq1 = $conn->query("SELECT COUNT(`id`) AS PAYMENT_CNT FROM `register_form_payment` ");
                                            $ro1 = $sq1->fetch_array();
                                            ?>

                                            <div class="d-flex align-items-center justify-content-between">
                                                <h2 class="counter text-primary"><?php echo $ro1['PAYMENT_CNT']; ?></h2>
                                                <!-- <span class="badge bg-danger">1.2%</span> -->
                                            </div>
                                            <h5 class="mt-2 text-dark fw-normal">Total Payments</h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- /Total Payments -->

                    </div>


                </div>
            </div>

        </div>

        <?php include("footer.php"); ?>


    </div>
</div>

</body>
</html>
