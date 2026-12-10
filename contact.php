<?php include 'header.php' ?>

        <!-- Page Title Banner Start -->
        <section class="page_title_banner">
            <div class="container">
                <div class="content">
                    <div class="title">
                        <h1>Contact Us</h1>
                        <img src="assets/media/shapes/tag-2.png" alt="" class="tag">
                    </div>
                    <div class="educate-tilt"
                        data-tilt-options='{ "glare": false, "maxGlare": 0, "maxTilt": 2, "speed": 700, "scale": 1 }'>
                        <img src="assets/media/resources/page_title.png" alt="" class="main_img">
                    </div>
                    <img src="assets/media/shapes/circle-lines-2.png" alt="" class="circle_vector">
                </div>
            </div>
        </section>
        <!-- Page Title Banner End -->

        <!-- Contact Area Start -->
        <section class="py-60">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6 mb-24 mb-lg-0">
                        <h6 class="color-primary mb-8">–––– Contact Form</h6>
                        <h2 class="mb-16">Write Us Anytime, We Would<br> Love To Hear From <span
                                class="fm-sec">You!</span></h2>
                      <form method="post" action="sendmail.php">
      <div class="row">
        <div class="col-sm-6 mb-3">
          <input type="text" class="form-control" id="name" name="name" placeholder=" Name" required>
        </div>
        <div class="col-sm-6 mb-3">
          <input type="tel" class="form-control" id="mobile" name="mobile" placeholder="Mobile Number" pattern="[0-9]{10}" title="Enter a 10-digit mobile number" required>
        </div>
      </div>
      <div class="row">
        <div class="col-sm-6 mb-3">
          <input type="email" class="form-control" id="email" name="email" placeholder="Email" required>
        </div>
        <div class="col-sm-6 mb-3">
          <input type="text" class="form-control" id="subject" name="subject" placeholder="Subject" required>
        </div>
      </div>
      <div class="mb-3">
        <textarea class="form-control" id="message" name="message" rows="5" placeholder="Message" required></textarea>
      </div>
      <div class="text-end">
        <button type="submit" class="btn btn-primary">Send Message</button>
      </div>
    </form>
                    </div>
                    <div class="col-lg-6">
                        <div class="educate-tilt"
                            data-tilt-options='{ "glare": false, "maxGlare": 0, "maxTilt": 2, "speed": 700, "scale": 1 }'>
                            <img src="assets/media/resources/contat.png" alt="">
                        </div>
                    </div>
                </div>
                <div class="contact_links pt-60">
                    <div class="row">
                        <div class="col-lg-4">
                            <div class="contact_link_block mb-48 mb-lg-0">
                                <div class="icon" style="top: 11px;">
                                    <i class="fal fa-map-marker-alt"></i>
                                </div>
                                <h6 class="dark-gray">CODEREAD SOFTWARE TRAINING ACADEMY PRIVATE LIMITED<br>T.S.NO: 1313 /A2, 9C/6-1 BARATHI NAGAR, Kumbakonam, Kumbakonam, Thanjavur- 612001, Tamil Nadu</h6>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <a href="tel:+918220177221" class="contact_link_block mb-48 mb-lg-0">
                                <div class="icon">
                                    <i class="fal fa-phone-alt"></i>
                                </div>
                                <span class="h6">+91 8220177221</span>
                            </a>
                        </div>
                        <div class="col-lg-4">
                            <a href="mailto:mohamedyaseen@coderead.in" class="contact_link_block">
                                <div class="icon">
                                    <i class="fal fa-envelope"></i>
                                </div>
                                <span class="h6">mohamedyaseen@coderead.in</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Contact Area End -->

<?php include 'footer.php' ?>