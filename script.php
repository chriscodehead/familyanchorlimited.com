<script src="js/plugins/swup.min.js"></script>
<script src="js/plugins/SwupBodyClassPlugin.min.js"></script>
<script src="js/plugins/gsap.js"></script>
<script src="js/plugins/scroll-trigger.js"></script>
<script src="js/plugins/lenis.js"></script>
<script src="js/plugins/cleave.js"></script>
<script src="js/plugins/swiper.min.js"></script>
<script src="js/plugins/fancybox.js"></script>
<script src="js/plugins/calculator.js"></script>
<script src="js/main.js"></script>
<script src="toast/jquery.toast.js"></script>
<script src="toast/toast-functions.js"></script>
<script>
 function appointmentMail() {
  $('i#sp5').attr("class", "fa fa-spinner fa-spin");
  var hr = new XMLHttpRequest();
  var url = "reg_process.php";
  var email = document.getElementById('email').value;
  var name = document.getElementById('name').value;
  var datepicker = document.getElementById('date').value;
  var doctor = document.getElementById('doctor').value;
  var department = document.getElementById('department').value;
  var phone = document.getElementById('phone').value;
  var message = document.getElementById('message').value;
  var appointmentMail = 'appointmentMail';

  var vars = "email=" + email + "&name=" + name + "&message=" + message + "&phone=" + phone + "&datepicker=" + datepicker + "&doctor=" + doctor + "&department=" + department + "&appointmentMail=" + appointmentMail;
  if (email == "" || name == "" || message == "") {
   sweetUnpre("Please fill all necessary fields!");
   $('i#sp5').attr("class", "");
  } else {
   var emailReg = /^([\w-\.]+@([\w-]+\.)+[\w-]{2,4})?$/;
   if (!emailReg.test(email)) {
    sweetUnpre('Please use a valid email address!');
    $('i#sp5').attr("class", "");
   } else {

    hr.open("POST", url, true);
    hr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
    // Access the onreadystatechange event for the XMLHttpRequest object
    hr.onreadystatechange = function() {
     //  console.log(hr);
     if (hr.readyState == 4 && hr.status == 200) {
      var return_data = hr.responseText;
      sweetUnpre(return_data);
      $('i#sp5').attr("class", "");
      //setTimeout(refreshPage,2000);
      if (return_data == 'Internal error. Mail fail to send') {

      } else {
       document.getElementById('email').value = "";
       document.getElementById('name').value = "";
       document.getElementById('message').value = "";
       document.getElementById('date').value = "";
       document.getElementById('doctor').value = "";
       document.getElementById('department').value = "";
       document.getElementById('phone').value = "";
      }
     }
    }
    hr.send(vars); // Actually execute the request
   } //email
   sweetUnpre('processing...');
  } //else empty
 }
</script>

<script>
 function contatMail() {
  $('i#sp5').attr("class", "fa fa-spinner fa-spin");
  var hr = new XMLHttpRequest();
  var url = "reg_process.php";
  var cotactmail = document.getElementById('email').value;
  var name = document.getElementById('name').value;
  var sname = document.getElementById('sname').value;
  var phone = document.getElementById('phone').value;
  var message = document.getElementById('message').value;
  var vars = "cotactmail=" + cotactmail + "&name=" + name + "&message=" + message + "&sname=" + sname + "&phone=" + phone;
  if (cotactmail == "" || name == "" || message == "") {
   sweetUnpre("Please fill all necessary fields!");
   $('i#sp5').attr("class", "");
  } else {
   var emailReg = /^([\w-\.]+@([\w-]+\.)+[\w-]{2,4})?$/;
   if (!emailReg.test(cotactmail)) {
    sweetUnpre('Please use a valid email address!');
    $('i#sp5').attr("class", "");
   } else {

    hr.open("POST", url, true);
    hr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
    // Access the onreadystatechange event for the XMLHttpRequest object
    hr.onreadystatechange = function() {
     //  console.log(hr);
     if (hr.readyState == 4 && hr.status == 200) {
      var return_data = hr.responseText;
      sweetUnpre(return_data);
      $('i#sp5').attr("class", "");
      //setTimeout(refreshPage,2000);
      if (return_data == 'Internal error. Mail fail to send') {

      } else {
       document.getElementById('email').value = "";
       document.getElementById('name').value = "";
       document.getElementById('sname').value = "";
       document.getElementById('message').value = "";
       document.getElementById('subject').value = "";
       document.getElementById('phone').value = "";
      }
     }
    }
    hr.send(vars); // Actually execute the request
   } //email
   sweetUnpre('processing...');
  } //else empty
 }
</script>