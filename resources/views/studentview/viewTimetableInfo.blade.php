<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Timetable Information · Class Scheduling System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" href="{{ asset('images/scheduling_logo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.5.0/css/font-awesome.min.css">
    @vite(['resources/css/app.css'])
</head>

<body class="hope-public">
    <header class="hope-landing-nav">
        <div class="hope-landing-nav-inner">
            <a href="{{ route('welcome') }}" class="hope-landing-brand">
                <span class="hope-landing-logo">
                    <img src="{{ asset('images/scheduling_logo.png') }}" alt="Class Scheduling System">
                </span>
                <span class="hope-landing-brand-text">
                    <strong>Class Scheduling System</strong>
                    <small>Timetable information</small>
                </span>
            </a>
            <nav class="hope-landing-actions" aria-label="Account">
                <a href="{{ route('welcome') }}" class="hope-btn hope-btn-ghost">Home</a>
                <a href="{{ route('login') }}" class="hope-btn hope-btn-primary">Sign in <i class="fa fa-arrow-right"></i></a>
            </nav>
        </div>
    </header>

    <main class="hope-public-main">
        <section class="hope-public-hero hope-public-narrow">
            <span class="hope-landing-eyebrow">Public timetable view</span>
            <h1>Timetable information</h1>
            <p>Read the announcement and manual before you view your course timetable.</p>
        </section>

        <div class="hope-public-narrow">
            <section class="hope-public-card hope-info-card" aria-label="Timetable announcement">
                <a href="{{ route('studentview.viewStudentTimetable') }}" class="hope-btn hope-btn-primary hope-btn-lg hope-public-cta">
                    Click here to view course schedule <i class="fa fa-arrow-right"></i>
                </a>

                <hr class="hope-info-divider">

                <h2 class="hope-info-heading">Announcement and manual for timetable</h2>
                <p>Please read all the announcement and manual before you enter the page to obtain your course timetable. Failure to do so will cause you avoidable problems.</p>
                <p>Thank you.</p>

                <hr class="hope-info-divider">

                <div class="hope-info-callout">
                    <span class="hope-info-callout-title">Important</span>
                    <h3>Elective Courses</h3>
                    <p>(Languages, Special Topics etc.)</p>
                    <p>Please read the Elective Course Registration Manual here to choose other elective courses.</p>
                    <p>(Please refer to Item 3.0 in the manual)</p>
                </div>

                <h3>Students at Shah Alam only</h3>
                <p>Please choose PI - Pusat Pemikiran Dan Kefahaman Islam, PB - Akademi Pengajian Bahasa and HP - Bahagian Hal Ehwal Pelajar (Co-Curriculum) to view the course timetable offered by the three course providers listed above.</p>

                <h3>Students at campuses only</h3>
                <p>The timetable for the courses offered by PI, PB and HP can be viewed at the timetable display for each campus.</p>

                <hr class="hope-info-divider">

                <p>Please click here for guidelines to view the timetable at ICReSS webpage.</p>

                <hr class="hope-info-divider">

                <p>Please read all announcements issued by the faculty. These announcements will be displayed when you choose the faculty using the combo box above.</p>

                <hr class="hope-info-divider">

                <div class="hope-info-table-wrap">
                    <table class="hope-info-table">
                        <thead>
                            <tr>
                                <th>Code</th>
                                <th>Faculty/Campus</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>AC</td>
                                <td>FACULTY OF ACCOUNTANCY</td>
                            </tr>
                            <tr>
                                <td>AD</td>
                                <td>FACULTY OF ART AND DESIGN</td>
                            </tr>
                            <tr>
                                <td>M</td>
                                <td>ALOR GAJAH KAMPUS</td>
                            </tr>
                            <tr>
                                <td>AM</td>
                                <td>FACULTY OF ADMINISTRATIVE SCIENCE & POLICY STUDIES</td>
                            </tr>
                            <tr>
                                <td>AP</td>
                                <td>FACULTY OF ARCHITECTURE, PLANNING AND SURVEYING</td>
                            </tr>
                            <tr>
                                <td>R</td>
                                <td>ARAU CAMPUS</td>
                            </tr>
                            <tr>
                                <td>AS</td>
                                <td>FACULTY OF APPLIED SCIENCES</td>
                            </tr>
                            <tr>
                                <td>BM</td>
                                <td>FACULTY OF BUSINESS MANAGEMENT</td>
                            </tr>
                            <tr>
                                <td>P</td>
                                <td>BUKIT MERTAJAM CAMPUS</td>
                            </tr>
                            <tr>
                                <td>CS</td>
                                <td>FACULTY OF COMPUTER AND MATHEMATICAL SCIENCES</td>
                            </tr>
                            <tr>
                                <td>DC</td>
                                <td>INSTITUTE OF EDUCATION DEVELOPMENT</td>
                            </tr>
                            <tr>
                                <td>D</td>
                                <td>DUNGUN CAMPUS</td>
                            </tr>
                            <tr>
                                <td>EC</td>
                                <td>FACULTY OF CIVIL ENGINEERING</td>
                            </tr>
                            <tr>
                                <td>ED</td>
                                <td>FACULTY OF EDUCATION</td>
                            </tr>
                            <tr>
                                <td>EE</td>
                                <td>FACULTY OF ELECTRICAL ENGINEERING</td>
                            </tr>
                            <tr>
                                <td>EH</td>
                                <td>FACULTY OF CHEMICAL ENGINEERING</td>
                            </tr>
                            <tr>
                                <td>EM</td>
                                <td>FACULTY OF MECHANICAL ENGINEERING</td>
                            </tr>
                            <tr>
                                <td>HM</td>
                                <td>FACULTY OF HOTEL AND TOURISM MANAGEMENT</td>
                            </tr>
                            <tr>
                                <td>HS</td>
                                <td>FACULTY OF HEALTH SCIENCES</td>
                            </tr>
                            <tr>
                                <td>IS</td>
                                <td>FACULTY OF INFORMATION MANAGEMENT</td>
                            </tr>
                            <tr>
                                <td>C</td>
                                <td>JENGKA KAMPUS</td>
                            </tr>
                            <tr>
                                <td>S</td>
                                <td>KOTA KINABALU CAMPUS</td>
                            </tr>
                            <tr>
                                <td>N</td>
                                <td>KUALA PILAH CAMPUS</td>
                            </tr>
                            <tr>
                                <td>LW</td>
                                <td>FACULTY OF LAW</td>
                            </tr>
                            <tr>
                                <td>D</td>
                                <td>MACHANG CAMPUS</td>
                            </tr>
                            <tr>
                                <td>MC</td>
                                <td>FACULTY OF COMMUNICATION AND MEDIA STUDIES</td>
                            </tr>
                            <tr>
                                <td>OM</td>
                                <td>FACULTY OF OFFICE MANAGEMENT AND TECHNOLOGY</td>
                            </tr>
                            <tr>
                                <td>CT</td>
                                <td>FACULTY OF ARTISTIC AND CREATIVE TECHNOLOGY</td>
                            </tr>
                            <tr>
                                <td>PH</td>
                                <td>FACULTY OF PHARMACY</td>
                            </tr>
                            <tr>
                                <td>Q</td>
                                <td>SAMARAHAN CAMPUS</td>
                            </tr>
                            <tr>
                                <td>A</td>
                                <td>SERI ISKANDAR CAMPUS</td>
                            </tr>
                            <tr>
                                <td>K</td>
                                <td>SG PETANI CAMPUS</td>
                            </tr>
                            <tr>
                                <td>SR</td>
                                <td>FACULTY OF SPORT SCIENCE AND RECREATION</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </main>

    <footer class="hope-public-footer">
        © {{ date('Y') }} Class Scheduling System. All rights reserved.
    </footer>
</body>
</html>
