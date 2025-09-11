<!DOCTYPE html>
<html lang="zxx">

<?php
require_once('include.php');

if (isset($_GET['id']) && !empty($_GET['id'])) {
 $user_id = $_GET['id'];
} else {
 header("location:blog-detail");
}

$sql = query_sql("SELECT * FROM $news WHERE id= '" . $user_id . "' LIMIT 1");
$row = mysqli_fetch_assoc($sql);

$active4 = 'mil-current';
$title = 'Blog | ' . $siteName . ' Tips on Cleaning, Care & Daily Assistance';
$description = 'Read the ' . $siteName . ' blog for helpful tips, guides, and insights on home cleaning, house clearance, personal care, shopping assistance, appointment support, and stress-free travel. Practical advice to make daily living easier.';
$keyword = $siteName . ' blog, cleaning tips UK, house clearance advice, personal care blog, daily living support tips, family assistance guides, shopping help advice, appointment support tips, travel consultancy blog, home care blog UK';
require_once('head.php');
?>

<body>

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
           <h1 class="mil-fs-100 mil-sm-fs-72 mil-lh-110">Stay Updated</h1>
          </div>
         </div>
         <div class="mil-word-frame mil-mb-40">
          <h1 class="mil-fs-100 mil-sm-fs-72 mil-lh-110"> In Our Blog</h1>
         </div>
         <div class="mil-aic">
          <a href="contact" class="mil-btn mil-icon-btn mil-bg-a-1 mil-br-xl mil-hover-bri-105 mil-hover-scale mil-mr-40">Contact us<i class="far fa-plus mil-bg-m-4 mil-m-1"></i></a>
         </div>
        </div>
       </div>
      </div>

      <div class="mil-column col-lg-5 mil-jcb mil-aie mil-sm-ais mil-mb-60">
       <ul class="mil-breadcrumbs mil-mb-60">
        <li><a href="./">Home</a></li>
        <li><a href="blog">Blog</a></li>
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

   <!-- popular -->
   <div class="mil-p-0-15" id="scroll">
    <div class=" container">
     <div class="row">

      <div class="col-12 col-lg-12 mil-mb-15 mil-up">
       <a href="<?php print 'photo/' . $row['post_image']; ?>" class="mil-blog-card mil-br-lg">
        <div class="mil-cover">
         <img src="<?php print 'photo/' . $row['post_image']; ?>" alt="cover">
         <ul class="mil-category">
         </ul>
        </div>
        <div class="mil-descr">
         <p class="mil-up mil-mb-20"><span class="mil-date"><?php print $row['date_post']; ?></span> &nbsp; by &nbsp; <span class="mil-a-2"><?php print $row['admin_name']; ?></span></p>
         <h5 class="mil-fs-28 mil-m-1 mil-up mil-mb-15 mil-lh-140"><?php print $row['title']; ?></h5>
         <div class="mil-up" style="text-align: justify; font-size:15px; line-height: 1.6;">
          <?php print $row['news']; ?>
         </div>
        </div>
       </a>
      </div>

     </div>
    </div>
   </div>
   <!-- popular end -->

   <?php require_once('footer.php'); ?>

  </div>

 </div>

 <?php require_once('script.php'); ?>

</body>

</html>