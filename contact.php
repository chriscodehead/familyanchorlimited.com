<!DOCTYPE html>
<html lang="zxx">

<?php
require_once('include.php');
$active5 = 'mil-current';
$title = 'Contact Us | ' . $siteName . ' – Cleaning, Care & Assistance Services';
$description = 'Get in touch with ' . $siteName . ' today. Contact us for cleaning, house clearance, personal care, shopping assistance, appointment support, or travel consultancy. We’re here to make daily living easier for you and your family.';
$keyword = 'contact ' . $siteName . ', cleaning services contact, care services contact UK, house clearance contact, family support services UK, personal care assistance contact, shopping help UK, appointment support contact, travel consultant UK';
require_once('head.php') ?>

<body>

 <!-- page wrapper -->
 <div class="mil-page-wrapper">

  <?php require_once('header.php'); ?>

  <!-- dynamic content -->
  <div id="swupMain" class="transition-fade">

   <!-- hero -->
   <div class="mil-hero-inner mil-relative" id="top">
    <img src="img/ui/bg.png" alt="background" class="mil-bg" style="top: 0">
    <div class="container mil-column mil-jcb mil-h-100">
     <div class="row mil-jcb mil-h-100">
      <div class="col-lg-7 mil-mb-60">
       <div class="mil-main-title mil-jcc mil-ais mil-column">
        <div class="mil-column mil-sm-mb-0 mil-w-100">
         <div class="mil-aic">
          <div class="mil-word-frame">
           <svg width="89" height="89" viewBox="0 0 89 89" fill="none" xmlns="http://www.w3.org/2000/svg" class="mil-text-star" style="top: -15%;right: -15%">
            <rect x="42.1406" y="13.0017" width="3.46874" height="62.7841" fill="#F6D62D" />
            <rect x="13.0078" y="45.2607" width="3.46874" height="62.7841" transform="rotate(-90 13.0078 45.2607)" fill="#F6D62D" />
            <rect x="21.5859" y="22.8096" width="3.46874" height="62.7841" transform="rotate(-45 21.5859 22.8096)" fill="#F6D62D" />
            <rect x="22.8125" y="67.2046" width="3.46874" height="62.7841" transform="rotate(-135 22.8125 67.2046)" fill="#F6D62D" />
           </svg>
           <h1 class="mil-fs-100 mil-sm-fs-72 mil-lh-110">Let's get in</h1>
          </div>
         </div>
         <div class="mil-word-frame mil-mb-40">
          <h1 class="mil-fs-100 mil-sm-fs-72 mil-lh-110"><img src="img/ui/t10.jpg" alt="image" class="mil-text-image mil-long"> touch</h1>
         </div>
         <div class="mil-aic">
          <a href="contact" class="mil-btn mil-icon-btn mil-bg-a-1 mil-br-xl mil-hover-bri-105 mil-hover-scale mil-mr-40">Order now<i class="far fa-plus mil-bg-m-4 mil-m-1"></i></a>
         </div>
        </div>
       </div>
      </div>
      <div class="mil-column col-lg-5 mil-jcb mil-aie mil-sm-ais mil-mb-60">
       <ul class="mil-breadcrumbs mil-mb-60">
        <li><a href="./">Home</a></li>
        <li><a href="contact">Contact</a></li>
       </ul>
       <div class="mil-circle-text-position">
        <div class="mil-circle-text mil-rotate mil-accent-inside" data-value="360">
         <svg version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 300 300" enable-background="new 0 0 300 300" xml:space="preserve">
          <defs>
           <path id="circlePath" d="M 150, 150 m -60, 0 a 60,60 0 0,1 120,0 a 60,60 0 0,1 -120,0 " />
          </defs>
          <circle cx="150" cy="100" r="75" fill="none" />
          <g>
           <use xlink:href="#circlePath" fill="none" />
           <text class="mil-link mil-dark" style="letter-spacing: .75rem">
            <textPath xlink:href="#circlePath">Scroll down - Scroll down - </textPath>
           </text>
          </g>
         </svg>
        </div>
        <a href="#scroll" class="far fa-arrow-down mil-bg-m-1 mil-a-1"></a>
       </div>
      </div>
     </div>
    </div>
   </div>
   <!-- hero end -->

   <!-- contact form and map -->
   <div class="mil-p-0-15" id="scroll">
    <div class="container">
     <div class="mil-section-title mil-mb-f mil-up">
      <h2 class="mil-fs-36">Write to us</h2>
      <div class="mil-dots"></div>
      <b class="mil-fs-24">01</b>
     </div>
     <div class="row">
      <div class="col-lg-6 mil-mb-15 mil-up">
       <div class="mil-hero-form-frame mil-bg-m-4 mil-br-md">
        <div class="mil-aic mil-column">
         <h3 class="mil-fs-32 mil-tac mil-lh-140 mil-mb-60">We accept your requests <br>24 hours a day, 7 days a week</h3>
        </div>
        <form method="post" enctype="multipart/form-data">
         <div class="row">

          <div class="col-6 mil-mb-15">
           <label>Full Name*</label>
           <div class="mil-input-frame">
            <input type="text" id="name" name="name" placeholder="Name" class="mil-br-md mil-bg-m-3" autocomplete="name">
            <i class="far fa-user mil-a-2"></i>
           </div>
          </div>

          <div class="col-6 mil-mb-15">
           <label>Email*</label>
           <div class="mil-input-frame">
            <input type="email" id="email" name="email" placeholder="Email" class="mil-br-md mil-bg-m-3" autocomplete="email">
            <i class="far fa-at mil-a-2"></i>
           </div>
          </div>

          <div class="col-md-6 mil-mb-15">
           <label>Phone Number*</label>
           <div class="mil-input-frame">
            <input type="tel" id="phone" name="phone" class="mil-br-md mil-bg-m-3" placeholder="">
            <i class="far fa-mobile mil-a-2"></i>
           </div>
          </div>

          <div class="col-md-6 mil-mb-15">
           <label>WhatsApp Number*</label>
           <div class="mil-input-frame">
            <input type="tel" id="wphone" name="wphone" class="mil-br-md mil-bg-m-3" placeholder="">
            <i class="far fa-mobile mil-a-2"></i>
           </div>
          </div>

          <div class="col-md-12 mil-mb-15">
           <label>Address*</label>
           <div class="mil-input-frame">
            <input type="text" id="address" name="address" class="mil-br-md mil-bg-m-3" placeholder="">
           </div>
          </div>

          <div class="col-md-6 mil-mb-15">
           <label>Select Date*</label>
           <div class="mil-input-frame">
            <input type="date" id="sdate" name="sdate" class="mil-br-md mil-bg-m-3" placeholder="">
           </div>
          </div>

          <div class="col-md-6 mil-mb-15">
           <label>Services*</label>
           <div class="mil-input-frame mil-custom-select">
            <div class="mil-select-button mil-br-md mil-bg-m-3 mil-m-1">
             <span class="mil-selected-value">Services</span>
            </div>
            <ul class="mil-select-dropdown mil-br-md">
             <li>
              <input type="radio" id="option1" name="select" value="Cleaning & House Clearance">
              <label for="option1">Cleaning & House Clearance</label>
             </li>
             <li>
              <input type="radio" id="option2" name="select" value="Apartment cleaning">
              <label for="option1">Apartment cleaning</label>
             </li>
             <li>
              <input type="radio" id="option3" name="select" value="Shopping Assistance">
              <label for="option1">Shopping Assistance</label>
             </li>
             <li>
              <input type="radio" id="option4" name="select" value="Care Services">
              <label for="option1">Care Services</label>
             </li>
             <li>
              <input type="radio" id="option5" name="select" value="Appointments Support">
              <label for="option1">Appointments Support</label>
             </li>
             <li>
              <input type="radio" id="option6" name="select" value="Travel Consultancy">
              <label for="option1">Travel Consultancy</label>
             </li>
             <li>
              <input type="radio" id="option7" name="select" value="Home cleaning">
              <label for="option2">Home cleaning</label>
             </li>
             <li>
              <input type="radio" id="option8" name="select" value="Office cleaning">
              <label for="option3">Office cleaning</label>
             </li>
             <li>
              <input type="radio" id="option9" name="select" value="Window cleaning">
              <label for="option5">Window cleaning</label>
             </li>
             <li>
              <input type="radio" id="option10" name="select" value="Dry cleaning">
              <label for="option6">Dry cleaning</label>
             </li>
             <li>
              <input type="radio" id="option11" name="select" value="Dry cleaning">
              <label for="option6">Custom</label>
             </li>
            </ul>
            <i class="far fa-chevron-down mil-a-2"></i>
           </div>
          </div>

          <div class="col-lg-12 mil-mb-30">
           <div class="mil-input-frame mil-type-2">
            <textarea id="message" name="message" placeholder="Enter your message" class="mil-br-md mil-bg-m-3" autocomplete="off"></textarea>
            <i class="far fa-comment-alt mil-a-2"></i>
           </div>
          </div>

          <div class="col-lg-12 mil-aic">
           <p class="mil-fs-14 mil-m-2">By clicking the send button, you agree to the rules for processing personal data</p>
           <button onclick="contatMail()" class="mil-btn mil-bg-a-1 mil-br-xl mil-hover-bri-105 mil-hover-scale mil-ml-60 mil-sm-ml-30" type="button">Send requests</button>
          </div>

         </div>
        </form>
       </div>
      </div>
      <div class="col-lg-6 mil-mb-15 mil-up">
       <div class="mil-map-frame">
        <!-- <iframe src="" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe> -->

        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2472.9841583740526!2d-0.0479900246510679!3d51.69673499685591!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x4876214144584801%3A0xc3983d7ff37d2679!2sTheobalds%20Enterprise%20Centre%20(part%20of%20the%20Broxbourne%20Enterprise%20Centres)!5e0!3m2!1sen!2sng!4v1757167021440!5m2!1sen!2sng" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
       </div>
      </div>
     </div>
    </div>
   </div>
   <!-- contact form and map end -->

   <!-- contact info -->
   <div class="mil-p-0-f">
    <div class="container">
     <div class="mil-section-title mil-mb-f mil-up">
      <h2 class="mil-fs-36">Contact info</h2>
      <div class="mil-dots"></div>
      <b class="mil-fs-24">02</b>
     </div>
     <div class="mil-features mil-bg-m-4 mil-br-md mil-up">
      <div class="row">
       <div class="col-lg-4 mil-tac mil-mb-60">
        <img src="img/ui/icons/13.png" alt="icon" class="mil-card-icon mil-mb-30">
        <h3 class="mil-fs-30 mil-mb-20 mil-lh-110">Write</h3>
        <p class="mil-fs-18 mil-mb-5"><?php print $siteEmail; ?> </p>
       </div>
       <div class="col-lg-4 mil-tac mil-mb-60">
        <img src="img/ui/icons/14.png" alt="icon" class="mil-card-icon mil-mb-30">
        <h3 class="mil-fs-30 mil-mb-20 mil-lh-110">Call</h3>
        <p class="mil-fs-18 mil-mb-5"><?php print $sitePhone; ?></p>
       </div>
       <div class="col-lg-4 mil-tac mil-mb-60">
        <img src="img/ui/icons/15.png" alt="icon" class="mil-card-icon mil-mb-30">
        <h3 class="mil-fs-30 mil-mb-20 mil-lh-110">Come</h3>
        <p class="mil-fs-18 mil-lh-160"><?php print $siteAddress; ?></p>
       </div>
      </div>
     </div>
    </div>
   </div>
   <!-- contact info end -->

   <?php require_once('footer.php'); ?>

  </div>
  <!-- dynamic content end -->

 </div>

 <?php require_once('script.php'); ?>

</body>