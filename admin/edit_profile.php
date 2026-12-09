<?php include('sessionheader.php'); 

$contactnameerr = $mobilenoerr = $emailiderr = $addresserr = $err = "";

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") 
{
    $profilephoto = $_REQUEST["profilephoto"];

    // Contact Name Validation
    if (empty($_POST["contactname"])) {
        $contactnameerr = 'The Name field is required.';
    } else {
        $contactname = $_POST["contactname"];
    }

    // Mobile Number Validation
    if (empty($_POST["mobileno"])) {
        $mobilenoerr = 'The Mobile Number field is required.';
    } else {
        $mobileno = $_POST["mobileno"];
    }

    // Validate Email Id
    if (empty($_POST["emailid"])) {
        $emailiderr = 'The email field is required.';
    } else {
        $emailid = $_POST["emailid"];
    }

    // Validate Address
    if (empty($_POST["address"])) {
        $addresserr = 'The address field is required.';
    } else {
        $address = $_POST["address"];
    }


    // Check if there are no errors         
    if (empty($contactnameerr) && empty($mobilenoerr) && empty($emailiderr) && empty($addresserr)) 
    {
        $current_timestamp = date("Y-m-d H:i:s");
        $current_date = date("Y-m-d");
        $current_time = date("H:i:s A");
        
        // Update Query
        $sqlr = "UPDATE `users` SET `contact_name`='$contactname', `mobile_no`='$mobileno', `address`='$address', `email_id`='$emailid' WHERE `userid` ='$uid' ";

        if ($conn->query($sqlr) === TRUE) 
        {
            $conn->close();
            echo "<script>window.location.href='profile.php?update=1';</script>";
            exit();

        } else {
            $err = "Error: " . $sqlr . "<br>" . $conn->error;
        }

    }

}else{
    $result_stud = $conn->query("SELECT `contact_name`, `mobile_no`, `email_id`, `address`, `profile_photo` FROM `users` WHERE `userid` ='$uid'");
    $row_stud = $result_stud->fetch_array();
    $contactname = $row_stud['contact_name'];
    $mobileno = $row_stud['mobile_no'];
    $emailid = $row_stud['email_id'];
    $address = $row_stud['address'];
    $profilephoto = $row_stud['profile_photo'];
    
}

?>

<?php include("headerlink.php"); ?>

<div class="main-wrapper">
    
    <?php include("header.php"); ?>

    <?php include("sidebar.php"); ?>


    <div class="page-wrapper">
        <div class="content" style="transform: none;">
            
            <div class="row">
                <div class="col-md-12">
                    <div class="d-md-flex d-block align-items-center justify-content-between mb-3">
                        <div class="my-auto mb-2">
                            <h3 class="page-title mb-1">Edit Profile Details</h3>
                        </div>

                        
                        <div class="mb-2">
                            <a class="btn btn-dark btn-sm" title="Back" href="profile.php"> <span
                                    class="ti ti-arrow-left"></span> Back</a>
                        </div>
                    </div>
                </div>
            </div>


            <div class="row" style="transform: none;">
                <div class="col-md-8">
                    <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" enctype="multipart/form-data" method="POST">
                        <input type="hidden" name="profilephoto" value="<?php echo $profilephoto; ?>">

                        <div class="card p-4" >
                            <div class="row">
                                <div class="col-sm-8">
                                    <label class="form-label" for="contactname">Name <sup> &#9733;</sup> </label>
                                    <div class="input-icon mb-3 position-relative">
                                        <input type="text" placeholder="Enter Your Name" value="<?php echo htmlspecialchars($contactname); ?>" id="contactname" name="contactname" class="form-control">
                                        <span class="err"><?php echo $contactnameerr; ?></span>
                                    </div>
                                </div>

                                <div class="col-sm-8">
                                    <label class="form-label" for="mobileno">Mobile Number <sup> &#9733;</sup> </label>
                                    <div class="input-icon mb-3 position-relative">
                                        <input type="tel" placeholder="Enter Your Mobile Number" value="<?php echo htmlspecialchars($mobileno); ?>" id="mobileno" name="mobileno" class="form-control">
                                        <span class="err"><?php echo $mobilenoerr; ?></span>
                                    </div>
                                </div>

                                <div class="col-sm-8">
                                    <label class="form-label" for="emailid">Email Id</label>
                                    <div class="input-icon mb-3 position-relative">
                                        <input type="email" id="emailid" name="emailid" placeholder="Enter Your Mail Id" value="<?php echo htmlspecialchars($emailid); ?>" class="form-control" >
                                        <span class="err"><?php echo $emailiderr; ?></span>
                                    </div>
                                </div>
                                
                                <div class="col-sm-8">
                                    <label class="form-label" for="address">Address <sup> &#9733;</sup> </label>
                                    <div class="input-icon mb-3 position-relative">
                                        <input type="text" id="address" name="address" placeholder="Pleace Enter Your Address" value="<?php echo htmlspecialchars($address); ?>" class="form-control">
                                        <span class="err"><?php echo $addresserr; ?></span>
                                    </div>
                                </div>

                            </div>
                        </div>

                
                        <div class="submit-waber mb-10" id="submitbtndiv" >
                            <button type="submit" name="submitbtn" class="btn btn-success m-btn">Submit</button>
                            <span class="err"><?php echo $err; ?></span>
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