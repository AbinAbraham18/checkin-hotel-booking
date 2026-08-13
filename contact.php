<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <?php include './include/links.php'?>
  <title>Contact us</title>
</head>
<body>
<?php include 'include/header.php'?>

  <section class="contact-page">


  <div class="contact-div">
  <div class="contact-page-detail">
    <div class="cdetails">
  <h3 class="secondary-title">Check-in hotel and resort</h3>
  <ul>
    <li><strong>Street Name:</strong>Kothanuru</li>
    <li><strong>District:</strong>Bengaluru</li>
    <li><strong>Ward No:</strong>3</li>
    <li><strong>Phone:</strong>98786578</li>
    <li><strong>Email:</strong> info@theCheck-in.com.np</li>
  </ul>
  </div>

  <div class="cicons">
  <h3 class="secondary-title">Follow us on</h3>
  <ul class="contact-social-icons">
        <li><a href="#"><i class="fb fab fa-facebook-f"></i></a></li>
        <li><a href="#"><i class="fa-brands fa-twitter bird"></i></a></li>
        <li><a href="#"><i class="insta fab fa-instagram"></i></a></li>
      </ul>
      </div>
  </div>

  <div class="contact-page-form">
  <h3 class="secondary-title">write to us</h3>
  <p>We are eager to hear from you; Please fill in your contact information and our staff members wil contact you shortly.</p>
    <form action="" method="POST">
      <div class="contact-form-container">

          <div class="cf fname">
            <label for="fullname">Full Name</label>
            <input type="text" name="fullname" id="fullname">
          </div>

        <div class="email-phone">
          <div class="cf email">
            <label for="email">Email</label>
            <input type="email" name="email" id="email">
          </div>

          <div class="cf phone">
            <label for="phone">Phone No.</label>
            <input type="phone" name="phone" id="phone">
          </div>
        </div>
        <div class="cf messagebox">
          <label for="mbox">Your Message</label>
          <textarea name="mbox" id="mbox" cols="20" rows="10"></textarea>
        </div>
        <div class="cform-button">
          <span >*Please fill in all of the required fields.</span>
          <button class="btn">Submit</button>
        </div>
        </div>
    </form>
  </div>
  </div>

  <div class="mapouter">
    <div class="gmap_canvas">
      <iframe class="gmap_iframe" frameborder="0" scrolling="no" marginheight="0" marginwidth="0" src="https://maps.google.com/maps?width=600&amp;height=400&amp;hl=en&amp;q=kothanuru&amp;t=&amp;z=14&amp;ie=UTF8&amp;iwloc=B&amp;output=embed"></iframe><a href="https://embed-googlemap.com">google map embed html</a>
      </div><style>.mapouter{position:relative;text-align:right;width:600px;height:400px;}.gmap_canvas {overflow:hidden;background:none!important;width:600px;height:400px;}.gmap_iframe {width:600px!important;height:400px!important;}</style>
    </div>

  </section>


<?php include 'include/footer.php';?>
</body>
</html>