<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Class and Exam Scheduling System</title>
    <meta name="description" content="Plan classes, exam schedules, rooms, lecturers and invigilators in one clear timetable workspace.">
    <link rel="icon" type="image/png" href="{{ asset('images/scheduling_logo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.5.0/css/font-awesome.min.css">
    @vite(['resources/css/app.css'])
</head>
<body class="hope-landing">
    <header class="hope-landing-nav">
        <div class="hope-landing-nav-inner">
            <a href="{{ route('welcome') }}" class="hope-landing-brand">
                <span class="hope-landing-logo">
                    <img src="{{ asset('images/scheduling_logo.png') }}" alt="Class Scheduling System">
                </span>
                <span class="hope-landing-brand-text">
                    <strong>Class Scheduling System</strong>
                    <small>Class and exam timetable workspace</small>
                </span>
            </a>
            <nav class="hope-landing-actions" aria-label="Account">
                <a href="{{ route('register') }}" class="hope-btn hope-btn-ghost">Create account</a>
                <a href="{{ route('login') }}" class="hope-btn hope-btn-primary">Sign in <i class="fa fa-arrow-right"></i></a>
            </nav>
        </div>
    </header>

    <main>
        <section class="hope-landing-hero">
            <div class="hope-landing-hero-copy">
                <span class="hope-landing-eyebrow">Class and exam timetable planning</span>
                <h1>Plan classes.<br><span>Schedule exams.</span></h1>
                <p>Build weekly class timetables and examination schedules in one clear workspace. Set exam dates, sessions, rooms and invigilators, then share the final schedule.</p>
                <div class="hope-landing-hero-actions">
                    <a href="{{ route('login') }}" class="hope-btn hope-btn-primary">Sign in to workspace <i class="fa fa-arrow-right"></i></a>
                    <a href="{{ route('register') }}" class="hope-btn hope-btn-ghost">Create an account</a>
                </div>
                <p class="hope-landing-student-note">
                    <i class="fa fa-calendar-check-o" aria-hidden="true"></i>
                    Students can <a href="{{ route('studentview.viewStudentTimetable') }}">check their timetable</a> without an account.
                </p>
                <ul class="hope-landing-points">
                    <li><i class="fa fa-check"></i> Conflict-aware class and exam scheduling</li>
                    <li><i class="fa fa-check"></i> Exam slots, venues and invigilators in one place</li>
                    <li><i class="fa fa-check"></i> Ready-to-share timetable reports</li>
                </ul>
            </div>

            <div class="hope-landing-preview" aria-hidden="true">
                <div class="hope-preview-card">
                    <div class="hope-preview-head">
                        <span>Exam timetable</span>
                        <span class="hope-preview-pill">Generated</span>
                    </div>
                    <div class="hope-exam-preview">
                        <div class="hope-exam-row">
                            <span class="hope-exam-row-when">Mon, 12 Jan<small>09:00 – 11:00</small></span>
                            <span class="hope-exam-row-tags">
                                <span class="hope-exam-tag">CS101</span>
                                <span class="hope-exam-tag is-green">Hall A</span>
                            </span>
                        </div>
                        <div class="hope-exam-row">
                            <span class="hope-exam-row-when">Tue, 13 Jan<small>14:00 – 16:00</small></span>
                            <span class="hope-exam-row-tags">
                                <span class="hope-exam-tag is-purple">SE204</span>
                                <span class="hope-exam-tag is-green">Lab 2</span>
                            </span>
                        </div>
                        <div class="hope-exam-row">
                            <span class="hope-exam-row-when">Thu, 15 Jan<small>09:00 – 10:30</small></span>
                            <span class="hope-exam-row-tags">
                                <span class="hope-exam-tag">CS210</span>
                                <span class="hope-exam-tag is-green">Hall B</span>
                            </span>
                        </div>
                        <div class="hope-exam-row">
                            <span class="hope-exam-row-when">Fri, 16 Jan<small>14:00 – 17:00</small></span>
                            <span class="hope-exam-row-tags">
                                <span class="hope-exam-tag is-purple">Math</span>
                                <span class="hope-exam-tag is-green">Hall A</span>
                            </span>
                        </div>
                    </div>
                    <div class="hope-preview-foot">
                        <span><i class="fa fa-users"></i> Invigilators set</span>
                        <span><i class="fa fa-clock-o"></i> No clashes</span>
                    </div>
                </div>
            </div>
        </section>

        <section class="hope-exam-section" aria-labelledby="exam-scheduling-heading">
            <div class="hope-exam-panel">
                <div class="hope-exam-intro">
                    <span class="hope-landing-eyebrow">Exam scheduling</span>
                    <h2 id="exam-scheduling-heading">From exam slots to a shareable exam timetable</h2>
                    <p>Use the same campus, room, subject and paper data as your class timetable. The system places each exam paper in a free exam slot and picks a room from the selected campus.</p>
                    <ul class="hope-exam-highlights">
                        <li><i class="fa fa-check"></i> No student clashes in the same exam slot</li>
                        <li><i class="fa fa-check"></i> Rooms picked from the selected campus</li>
                        <li><i class="fa fa-check"></i> Weekend days skipped in the exam date range</li>
                        <li><i class="fa fa-check"></i> Exam schedule export to PDF</li>
                    </ul>
                </div>
                <ol class="hope-exam-steps">
                    <li class="hope-exam-step">
                        <span class="hope-exam-step-num">1</span>
                        <div>
                            <strong>Set up exam time slots</strong>
                            <p>Create an exam time slot, set the number of slots, then add the exam days and start times and mark the weekend days to skip.</p>
                        </div>
                    </li>
                    <li class="hope-exam-step">
                        <span class="hope-exam-step-num">2</span>
                        <div>
                            <strong>Create the examination timetable</strong>
                            <p>Choose the program, academic calendar activity, campus, date range and subjects with exam papers.</p>
                        </div>
                    </li>
                    <li class="hope-exam-step">
                        <span class="hope-exam-step-num">3</span>
                        <div>
                            <strong>Set paper preferences</strong>
                            <p>Set priority, preferred date, preferred start time, preferred venue and invigilator for each paper.</p>
                        </div>
                    </li>
                    <li class="hope-exam-step">
                        <span class="hope-exam-step-num">4</span>
                        <div>
                            <strong>Generate, review and export</strong>
                            <p>Generate the schedule, check any unscheduled papers with their reasons, then export the exam timetable.</p>
                        </div>
                    </li>
                </ol>
            </div>
        </section>

        <section class="hope-landing-features" aria-label="Features">
            <article class="hope-landing-feature">
                <i class="fa fa-calendar-check-o"></i>
                <h2>Clear class timetable planning</h2>
                <p>Build weekly timetables and catch clashes before they reach students and lecturers.</p>
            </article>
            <article class="hope-landing-feature">
                <i class="fa fa-file-text-o"></i>
                <h2>Exam timetable planning</h2>
                <p>Plan exam sessions by date, time, room and invigilator. See which papers are scheduled and which need attention.</p>
            </article>
            <article class="hope-landing-feature">
                <i class="fa fa-shield"></i>
                <h2>Shared master data and reports</h2>
                <p>Use one set of rooms, campuses and subjects. Export timetable and lecture hour reports in formats ready to share.</p>
            </article>
        </section>
    </main>

    <footer class="hope-landing-footer">
        © {{ date('Y') }} Class Scheduling System. All rights reserved.
    </footer>
</body>
</html>
