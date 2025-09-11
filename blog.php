<!DOCTYPE html>
<html lang="zxx">

<?php
require_once('include.php');
$active4 = 'mil-current';
$title = 'Blog | ' . $siteName . ' Tips on Cleaning, Care & Daily Assistance';
$description = 'Read the ' . $siteName . ' blog for helpful tips, guides, and insights on home cleaning, house clearance, personal care, shopping assistance, appointment support, and stress-free travel. Practical advice to make daily living easier.';
$keyword = $siteName . ' blog, cleaning tips UK, house clearance advice, personal care blog, daily living support tips, family assistance guides, shopping help advice, appointment support tips, travel consultancy blog, home care blog UK';
require_once('head.php');

if (isset($_GET['page'])) {
 $page = $_GET['page'];
} else {
 $page = 1;
}

$no_of_records_per_page = 100;
$offset = ($page - 1) * $no_of_records_per_page;

$total_pages_sql = "SELECT COUNT(*) FROM $news";
$result = query_sql($total_pages_sql);
$total_rows = mysqli_fetch_array($result)[0];
$total_pages = ceil($total_rows / $no_of_records_per_page);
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

   <!-- blog -->
   <div class="mil-relative">
    <div class="container">
     <div class="mil-section-title mil-mb-f mil-up">
      <h2 class="mil-fs-36">Latest publications</h2>
      <div class="mil-dots"></div>
      <b class="mil-fs-24">01</b>
     </div>
     <div class="row mil-jcb">
      <div class="col-12 col-lg-8">
       <div class="row">

        <?php $sql = query_sql("SELECT * FROM $news ORDER BY id DESC LIMIT $offset, $no_of_records_per_page");
        if (mysqli_num_rows($sql) > 0) {
         $c = 0;
         while ($row = mysqli_fetch_assoc($sql)) { ?>

          <div class="col-12 mil-mb-15 mil-up">
           <a href="blog-detail?id=<?php print $row['id']; ?>" class="mil-blog-card mil-type-2 mil-br-lg">
            <div class="mil-cover">
             <img src="<?php print 'photo/' . $row['post_image']; ?>" alt="cover">

            </div>
            <div class="mil-descr">
             <p class="mil-mb-20"><span class="mil-date"><?php print $row['date_post']; ?></span> &nbsp; by &nbsp; <span class="mil-a-2"><?php print $row['admin_name']; ?></span></p>
             <h5 class="mil-fs-28 mil-m-1 mil-mb-15 mil-lh-140"><?php print $bassic->reduceTextLength($row['title'], 20); ?></h5>
             <p class="mil-lh-180 mil-mb-30"><?php print $bassic->reduceTextLength($row['news'], 80); ?></p>
             <div class="mil-btn mil-sm mil-bg-m-3 mil-br-xl mil-hover-bri-105 mil-hover-scale">Read more</div>
            </div>
           </a>
          </div>

         <?php $c++;
         }
        } else { ?>
         <h4 style="padding: 20px;">No updates found!</h4>
        <?php } ?>

       </div>

       <div class="mil-up mil-p-0-f mil-mt-40">
        <ul class="mil-page-pagination">
         <li class="mil-current"><a href="?page=1">1</a></li>
         <li class="<?php if ($page <= 1) {
                     echo 'disabled';
                    } ?>"><a href="<?php if ($page <= 1) {
                                    echo '#';
                                   } else {
                                    echo "?page=" . ($page - 1);
                                   } ?>">Prev</a></li>
         <li><a>...</a></li>
         <li class="<?php if ($page >= $total_pages) {
                     echo 'disabled';
                    } ?>"><a href="<?php if ($page >= $total_pages) {
                                    echo '#';
                                   } else {
                                    echo "?page=" . ($page + 1);
                                   } ?>">Next</a></li>
         <li><a href="?page=<?php echo $total_pages; ?>">Last</a></li>
        </ul>
       </div>

      </div>

      <div class="col-12 col-lg-4">
       <div class="mil-sidebar mil-mb-f">
        <div class="mil-text-side mil-auto mil-mb-15 mil-up">
         <div class="mil-box-bg">
          <img src="img/ui/t5.jpg" alt="bg">
         </div>
         <div class="mil-text-frame mil-column mil-aic mil-w-100">
          <div class="mil-aic mil-mb-20">
           <p class="mil-tac">We clean objects of any <br>complexity and size in 6-9 hours</p>
          </div>
          <h2 class="mil-fs-52 mil-m-3 mil-lh-110 mil-mb-40 mil-tac">Want to learn more about our services?</h2>
          <div class="mil-buttons-frame">
           <a href="services" class="mil-btn mil-icon-btn mil-bg-a-1 mil-br-xl mil-hover-bri-105 mil-hover-scale">Our Services<i class="far fa-plus mil-bg-m-1 mil-a-1"></i></a>
          </div>
         </div>
        </div>

        <div class="mil-sidebar-card mil-aic mil-mb-15 mil-jcb mil-bg-a-2 mil-up">
         <h5 class="mil-fs-24 mil-md-fs-32 mil-m-4 mil-mb-30 mil-md-mb-30">Get in touch</h5>
         <a href="contact" class="mil-link mil-m-4 mil-mb-30">Contact us<i class="far fa-arrow-right mil-bg-a-1 mil-m-1"></i></a>
        </div>


       </div>
      </div>
     </div>
    </div>
   </div>
   <!-- blog end -->

   <?php require_once('footer.php'); ?>

  </div>

 </div>

 <?php require_once('script.php'); ?>

</body>

</html>