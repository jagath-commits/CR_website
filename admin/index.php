<?php   session_start();
include("../conn.php");

if(isset($_SESSION['coderead_admin_session'])) {
    header('location: userwelcome.php');
}

$unerr = "";$pwerr = "";$err = "";
$uname = $upswd = $un = $pw = "";


    if($_SERVER["REQUEST_METHOD"] == "POST" ) 
    {
        //User Name Validation
        if(empty($_POST["uname"])) 
        {
            $unerr = "The username field is required.";
        }else 
        {
            $un = $_POST["uname"];
        }

        //Password Validation
        if(empty($_POST["upswd"])) 
        {
            $pwerr = "The password field is required.";
        }else 
        {
            $pw = $_POST["upswd"];
        }

        //Final Validation
        if(empty($unerr) && empty($pwerr))
        {
            $pw2 = md5($pw);
            
            $t = date('H:i:s');
            $d = date("Y/m/d");
            $current_timestamp = $d." ".$t;

            $sql = "SELECT `userid` FROM `users` where `username`='$un' AND `password`='$pw2' AND active_status='Y'";	
            $result = $conn->query($sql);
            if($result->num_rows == 1) 		
            {			
                $row = $result->fetch_row();			
                $_SESSION['coderead_admin_session'] = $row[0];			
                $uid = $row[0];
                $utype = "Admin";

                $last_login_update = "UPDATE `users` SET `last_login_date_time`='$current_timestamp' where `userid`='$uid'";
                $conn->query($last_login_update);

                $conn->close();			
                header("Location: userwelcome.php");			
                exit();		
            } 		
            else 		
            {			
                $err="Invalid Username or Password / Deactivated";		
            }
        }

    }//post end

?>

<?php include "headerlink.php" ?>

<style>
.card {
    margin-bottom: 1.5rem;
    background-color: #ededed7d;
    transition: all 0.5s ease-in-out;
    position: relative;
    border-radius: 5px;
    border: 1px solid #E9EDF4;
    color: inherit;
    margin-top: 3rem;
    box-shadow: rgb(38, 57, 77) 0px 20px 30px -10px;
}

.form-label {
    font-size: 16px;
    font-weight: 600;
    color: #202C4B;
}
</style>

   
    <div class="main-wrapper">
        <div class="container">
            <div class="row align-items-center justify-content-center">

                <!-- <div  class="col-md-4">
                   <center><img src="images/gymnastics_bg_wallpaper_345.jpg" alt="" style="margin-top:3rem; width:100%;"></center>
                </div> -->

                <div class="col-md-4">
                    <form id="myForm" method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" enctype="multipart/form-data">
                        <div class="card">
                            <div class="card-header text-center">
                                <img src="../new/logo.png" class="img-fluid" style="width:80%;" alt="Logo">
                            </div>

                            <div class="card-body">
                                <div class=" mb-2  text-center">
                                    <h2 class="mb-1" style="color: #252461;"  >WELCOME</h2>
                                    <p class="mb-1 text-grey" style="font-size:14px;" >Please enter your admin login details to sign in</p>
                                </div>

                                <div class="mb-3 mt-4">
                                    <div class="mb-3">
                                        <label class="form-label mb-1" style="color:#000;" >Username</label>
                                        <div class="input-icon position-relative">
                                            <input type="text" name="uname" id="uname" placeholder="Enter Your Username" value="<?php echo $un; ?>" class="form-control">
                                            <span class="input-icon-addon"><i class="ti ti-user"></i></span>
                                        </div>
                                        <span class="err"><?php echo $unerr; ?></span>
                                    </div>

                                    <div class="otpsec">
                                        <label class="form-label mb-1" style="color:#000;" >Password</label>
                                        <div class="pass-group">
                                            <input type="password" name="upswd" id="upswd" placeholder="Enter Your Password" value="<?php echo $pw; ?>" class="pass-input form-control">
                                            <span class="ti toggle-password ti-eye-off"></span>
                                        </div>
                                        <span class="err"><?php echo $pwerr; ?></span>
                                    </div>
                                </div>

                                <div class="mb-3 text-center">
                                    <button type="submit" name="actBtn" id="actBtn" class="btn btn-success rounded-pill w-50 mb-2 fs-16" >SIGN IN</button>
                                    <br><span class="err mb-3"><?php echo $err; ?></span>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <?php include("footer.php"); ?>
    </div>


</body>
</html>
