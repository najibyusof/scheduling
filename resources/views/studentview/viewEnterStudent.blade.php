<!DOCTYPE html>
<html dir="ltr" lang="en">
<head>

<!-- Page Title -->
<title>ICReSS</title>

<!-- Stylesheet -->
<link href="{{ asset('viewStudent/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css">
<link href="{{ asset('viewStudent/css/jquery-ui.min.css') }}" rel="stylesheet" type="text/css">
<link href="{{ asset('viewStudent/css/animate.css') }}" rel="stylesheet" type="text/css">
<link href="{{ asset('viewStudent/css/css-plugin-collections.css') }}" rel="stylesheet"/>
<!-- CSS | menuzord megamenu skins -->
<link id="menuzord-menu-skins" href="{{ asset('viewStudent/css/menuzord-skins/menuzord-rounded-boxed.css') }}" rel="stylesheet"/>
<!-- CSS | Main style file -->
<link href="{{ asset('viewStudent/css/style-main.css') }}" rel="stylesheet" type="text/css">
<!-- CSS | Custom Margin Padding Collection -->
<link href="{{ asset('viewStudent/css/custom-bootstrap-margin-padding.css') }}" rel="stylesheet" type="text/css">
<!-- CSS | Responsive media queries -->
<link href="{{ asset('viewStudent/css/responsive.css') }}" rel="stylesheet" type="text/css">
<!-- CSS | Style css. This is the file where you can place your own custom css code. Just uncomment it and use it. -->
<!-- <link href="css/style.css" rel="stylesheet" type="text/css"> -->

<!-- Revolution Slider 5.x CSS settings -->
<link  href="{{ asset('viewStudent/js/revolution-slider/css/settings.css') }}" rel="stylesheet" type="text/css"/>
<link  href="{{ asset('viewStudent/js/revolution-slider/css/layers.css') }}" rel="stylesheet" type="text/css"/>
<link  href="{{ asset('viewStudent/js/revolution-slider/css/navigation.css') }}" rel="stylesheet" type="text/css"/>

<!-- CSS | Theme Color -->
<link href="{{ asset('viewStudent/css/colors/theme-skin-color-set-1.css') }}" rel="stylesheet" type="text/css">

<!-- external javascripts -->
<script src="{{ asset('viewStudent/js/jquery-2.2.4.min.js') }}"></script>
<script src="{{ asset('viewStudent/js/jquery-ui.min.js') }}"></script>
<script src="{{ asset('viewStudent/js/bootstrap.min.js') }}"></script>
<!-- JS | jquery plugin collection for this theme -->
<script src="{{ asset('viewStudent/js/jquery-plugin-collection.js') }}"></script>

<!-- Revolution Slider 5.x SCRIPTS -->
<script src="{{ asset('viewStudent/js/revolution-slider/js/jquery.themepunch.tools.min.js') }}"></script>
<script src="{{ asset('viewStudent/js/revolution-slider/js/jquery.themepunch.revolution.min.js') }}"></script>


<!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
<!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
<!--[if lt IE 9]>
  <script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
  <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
<![endif]-->
</head>

<body class="boxed-layout bg-img-fixed pt-40 pb-40 pt-sm-0" background="{{ asset('images/schedulingbackground.jpg') }}">
  
  <!-- Start main-content -->
  <div class="main-content">

    <!-- Section: home -->
    <section id="home" class="divider" style="background: linear-gradient(135deg, #1f6f95, #2f8f83); padding: 28px 15px; text-align: center; color: #fff;">
      <img src="{{ asset('images/scheduling_logo.png') }}" alt="Class Scheduling System" style="width: 110px; height: 110px; background: #fff; border-radius: 16px; padding: 6px;">
      <h1 style="color: #fff; margin: 12px 0 0; font-weight: 700;">Class Scheduling System</h1>
    </section>

     <!-- Section: about -->
    <section id="search">
      <div class="container" style="background-color: #f2e6ff">
        <div class="row">
          <div class="col-md-6 col-md-offset-3">
            <h3 class="text-center mt-0 line-height-0" style=""><b>Dear Students,</b></h3>
            <br>
              <h4 class="text-center">Please ensure that you have read the <u>Course Registration Manual</u> before you perform the process of course registration to avoid mistakes.</h4> 
              <h4 class="text-center">Please ensure that you copy/print all the <u>important dates</u> given below to help you have a trouble-free course registration process.</h4>
              <h4 class="text-center">Please ensure that you perform the <u>Validation of Course Registration</u> to avoid problems in the future.</h4>
            </br>
            <button onclick="window.location.href = '{{ route('studentview.viewTimetableInfo') }}'" type="enter" class="btn btn-block btn-dark btn-sm mt-20 pt-10 pb-10"><b>E N T E R</b></button>
          </div>
        </div>
      </div>
    </section>
    
  </div>
  <!-- end main-content -->
  
  <!-- Footer -->
  <footer id="footer" class="footer divider layer-overlay overlay-dark-9" data-bg-img="http://placehold.it/1920x1280">
    <div class="container-fluid bg-theme-colored p-20">
      <div class="row text-center">
        <div class="col-md-12">
          <p class="text-white font-11 m-0">Copyright &copy;2019 Class Scheduling System. All Rights Reserved</p>
        </div>
      </div>
    </div>
  </footer>
  <a class="scrollToTop" href="#"><i class="fa fa-angle-up"></i></a>
</div>
<!-- end wrapper --> 

<!-- Footer Scripts --> 
<!-- JS | Custom script for all pages --> 
<script src="js/custom.js"></script>
</html>
</body>
