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
          <div class="col-md-8 col-md-offset-2">
            <button onclick="window.location.href = '{{ route('studentview.viewStudentTimetable') }}'" type="enter" class="btn btn-block btn-dark btn-sm mt-20 pt-10 pb-10"><b>CLICK HERE TO VIEW COURSE SCHEDULE</b></button>
            <br>
            <br>
            <h3 class="text-center mt-0 line-height-0" style="color: #cc0000"><b>ANNOUNCEMENT AND MANUAL FOR TIMETABLE</b></h3>
            <br>
              <h4 class="text-center">PLEASE READ ALL THE ANNOUNCEMENT AND MANUAL BEFORE YOU ENTER THE PAGE TO OBTAIN YOUR COURSE TIMETABLE. FAILURE TO DO SO WILL CAUSE YOU AVOIDABLE PROBLEMS.</h4> 
              <h4 class="text-center">THANK YOU.</h4>
              <hr>
              <h4 class="text-center" style="color: #cc0000"><b>IMPORTANT!!!</b></h4>
              <h5 class="text-center"><b>Elective Courses</b></h5>
              <h5 class="text-center"><b>(Languages, Special Topics etc.)</b></h5>
              <h5 class="text-center"><b>Please read the Elective Course Registration Manual here to choose other elective courses.</b></h5>
              <p class="text-center" style="color: #000000">(Please refer to Item 3.0 in the manual)</p>
              <hr>
              <h4 class="text-center" style="color: #cc0000"><b>STUDENTS AT SHAH ALAM ONLY</b></h4>
              <h5 class="text-center">Please choose PI - Pusat Pemikiran Dan Kefahaman Islam, PB - Akademi Pengajian Bahasa and HP - Bahagian Hal Ehwal Pelajar (Co-Curriculum) to view the course timetable offered by the three course providers listed above.</h5>
              <h4 class="text-center" style="color: #cc0000"><b>STUDENTS AT CAMPUSES ONLY</b></h4>
              <h5 class="text-center">The timetable for the courses offered by PI, PB and HP can be viewed at the timetable display for each campus.</h5>
              <hr>
              <h5 class="text-center" style="color: #000000">Please click <u>here</u> for guidelines to view the timetable at ICReSS webpage.</h5>
              <hr>
              <h5 class="text-center" style="color: #000000">Please read all announcements issued by the faculty. These announcements will be displayed when you choose the faculty using the combo box above.</h5>
              <hr>
              <table style="width:100%">
                <tr>
                  <th class="text-center">Code</th>
                  <th class="text-center">Faculty/Campus</th> 
                </tr>
                <tr>
                  <td class="text-center">AC</td>
                  <td>FACULTY OF ACCOUNTANCY</td>
                </tr>
                <tr>
                  <td class="text-center">AD</td>
                  <td>FACULTY OF ART AND DESIGN</td>
                </tr>
                <tr>
                  <td class="text-center">M</td>
                  <td>ALOR GAJAH KAMPUS</td>
                </tr>
                <tr>
                  <td class="text-center">AM</td>
                  <td>FACULTY OF ADMINISTRATIVE SCIENCE & POLICY STUDIES</td>
                </tr>
                <tr>
                  <td class="text-center">AP</td>
                  <td>FACULTY OF ARCHITECTURE, PLANNING AND SURVEYING</td>
                </tr>
                <tr>
                  <td class="text-center">R</td>
                  <td>ARAU CAMPUS</td>
                </tr>
                <tr>
                  <td class="text-center">AS</td>
                  <td>FACULTY OF APPLIED SCIENCES</td>
                </tr>
                <tr>
                  <td class="text-center">BM</td>
                  <td>FACULTY OF BUSINESS MANAGEMENT</td>
                </tr>
                <tr>
                  <td class="text-center">P</td>
                  <td>BUKIT MERTAJAM CAMPUS</td>
                </tr>
                <tr>
                  <td class="text-center">CS</td>
                  <td>FACULTY OF COMPUTER AND MATHEMATICAL SCIENCES</td>
                </tr>
                <tr>
                  <td class="text-center">DC</td>
                  <td>INSTITUTE OF EDUCATION DEVELOPMENT</td>
                </tr>
                <tr>
                  <td class="text-center">D</td>
                  <td>DUNGUN CAMPUS</td>
                </tr>
                <tr>
                  <td class="text-center">EC</td>
                  <td>FACULTY OF CIVIL ENGINEERING</td>
                </tr>
                <tr>
                  <td class="text-center">ED</td>
                  <td>FACULTY OF EDUCATION</td>
                </tr>
                <tr>
                  <td class="text-center">EE</td>
                  <td>FACULTY OF ELECTRICAL ENGINEERING</td>
                </tr>
                <tr>
                  <td class="text-center">EH</td>
                  <td>FACULTY OF CHEMICAL ENGINEERING</td>
                </tr>
                <tr>
                  <td class="text-center">EM</td>
                  <td>FACULTY OF MECHANICAL ENGINEERING</td>
                </tr>
                <tr>
                  <td class="text-center">HM</td>
                  <td>FACULTY OF HOTEL AND TOURISM MANAGEMENT</td>
                </tr>
                <tr>
                  <td class="text-center">HS</td>
                  <td>FACULTY OF HEALTH SCIENCES</td>
                </tr>
                <tr>
                  <td class="text-center">IS</td>
                  <td>FACULTY OF INFORMATION MANAGEMENT</td>
                </tr>
                <tr>
                  <td class="text-center">C</td>
                  <td>JENGKA KAMPUS</td>
                </tr>
                <tr>
                  <td class="text-center">S</td>
                  <td>KOTA KINABALU CAMPUS</td>
                </tr>
                <tr>
                  <td class="text-center">N</td>
                  <td>KUALA PILAH CAMPUS</td>
                </tr>
                <tr>
                  <td class="text-center">LW</td>
                  <td>FACULTY OF LAW</td>
                </tr>
                <tr>
                  <td class="text-center">D</td>
                  <td>MACHANG CAMPUS</td>
                </tr>
                <tr>
                  <td class="text-center">MC</td>
                  <td>FACULTY OF COMMUNICATION AND MEDIA STUDIES</td>
                </tr>
                <tr>
                  <td class="text-center">OM</td>
                  <td>FACULTY OF OFFICE MANAGEMENT AND TECHNOLOGY</td>
                </tr>
                <tr>
                  <td class="text-center">CT</td>
                  <td>FACULTY OF ARTISTIC AND CREATIVE TECHNOLOGY</td>
                </tr>
                <tr>
                  <td class="text-center">PH</td>
                  <td>FACULTY OF PHARMACY</td>
                </tr>
                <tr>
                  <td class="text-center">Q</td>
                  <td>SAMARAHAN CAMPUS</td>
                </tr>
                <tr>
                  <td class="text-center">A</td>
                  <td>SERI ISKANDAR CAMPUS</td>
                </tr>
                <tr>
                  <td class="text-center">K</td>
                  <td>SG PETANI CAMPUS</td>
                </tr>
                <tr>
                  <td class="text-center">SR</td>
                  <td>FACULTY OF SPORT SCIENCE AND RECREATION</td>
                </tr>
              </table>
            </br>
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
