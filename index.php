<?php
// Task 5: Load the reusable functions.
require_once 'functions.php';

// Task 2: Store the repeated course cards in one PHP array.
$featuredCourses = [
    [
        "title" => "HTML Basics",
        "description" => "Learn how to structure a webpage using headings, paragraphs, links and images.",
        "image" => "https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=700&q=80",
        "alt" => "Laptop displaying a programming workspace",
        "category" => [
            "Name" => "Web Development",
            "Level" => "Beginner",
            "Length" => "4 weeks"
        ]
    ],
    [
        "title" => "CSS Basics",
        "description" => "Discover colours, fonts, spacing, Flexbox, Grid and responsive layouts.",
        "image" => "https://images.unsplash.com/photo-1507721999472-8ed4421c4af2?auto=format&fit=crop&w=700&q=80",
        "alt" => "Computer screen showing colourful CSS code",
        "category" => [
            "Name" => "Web Design",
            "Level" => "Beginner",
            "Length" => "5 weeks"
        ]
    ],
    [
        "title" => "JavaScript Basics",
        "description" => "Understand variables, conditions, functions and the basics of programming.",
        "image" => "https://images.unsplash.com/photo-1555066931-4365d14bab8c?auto=format&fit=crop&w=700&q=80",
        "alt" => "Close-up of a code editor on a computer screen",
        "category" => [
            "Name" => "Programming",
            "Level" => "Intermediate",
            "Length" => "6 weeks"
        ]
    ],
    [
        "title" => "PHP Fundamentals",
        "description" => "Learn PHP variables, arrays, loops and reusable functions.",
        "image" => "https://images.unsplash.com/photo-1461749280684-dccba630e2f6?auto=format&fit=crop&w=700&q=80",
        "alt" => "Computer monitor showing programming code",
        "category" => [
            "Name" => "Server-side Development",
            "Level" => "Beginner",
            "Length" => "4 weeks"
        ]
    ]
];

// Task 3.1: Keep only Beginner courses.
$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");

// Task 3.2: Create a list of course titles and lengths.
$courseSummaries = getCourseSummaries($featuredCourses);

// Task 3.3: Add all course lengths together.
$totalWeeks = getTotalWeeks($featuredCourses);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LearnSpace | Student Learning Platform</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- HEADER: Website branding -->
    <header class="site-header" id="home">
        <div class="container header-content">
            <a class="logo" href="#home">
                <span class="logo-icon">L</span>
                <span>Learn<span class="logo-highlight">Space</span>
                    <small>Student Learning Platform</small>
                </span>
            </a>
            <p class="header-message">Learn something new every day.</p>
        </div>
    </header>

    <!-- NAVIGATION -->
    <nav class="navigation" aria-label="Main navigation">
        <div class="container nav-content">
            <a href="#home">Home</a>
            <a href="#courses">Courses</a>
            <a href="#course-features">Course Features</a>
            <a href="#resources">Resources</a>
            <a href="#tutorials">Tutorials</a>
            <a href="#announcements">Announcements</a>
            <a href="#contact">Contact</a>
        </div>
    </nav>

    <!-- MAIN PAGE LAYOUT -->
    <main class="container page-layout">

        <div class="main-content">

            <!-- WELCOME SECTION -->
            <section class="welcome-section" aria-labelledby="welcome-title">
                <div class="welcome-text">
                    <p class="eyebrow">YOUR LEARNING JOURNEY STARTS HERE</p>
                    <h1 id="welcome-title">Welcome to <span>LearnSpace</span></h1>
                    <p>
                        A simple place for students to explore courses, read study materials,
                        watch tutorials and build new skills at their own pace.
                    </p>
                    <a class="primary-button" href="#courses">Explore courses</a>
                </div>

                <figure class="welcome-figure">
                    <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=900&q=80"
                         alt="Students studying and working together around a table">
                    <figcaption>Learning is better when we learn together.</figcaption>
                </figure>
            </section>

            <!-- COURSE SECTION -->
            <section class="content-section" id="courses">
                <div class="section-heading">
                    <div>
                        <p class="eyebrow">START LEARNING</p>
                        <h2>Popular Courses</h2>
                    </div>
                    <p>Choose a subject and start building your skills.</p>
                </div>

                <div class="course-list">
                    <?php foreach ($featuredCourses as $course): ?>
                        <article class="course-card">
                            <img src="<?= htmlspecialchars($course["image"]) ?>"
                                 alt="<?= htmlspecialchars($course["alt"]) ?>">
                            <div class="card-body">
                                <span class="course-tag"><?= htmlspecialchars($course["category"]["Name"]) ?></span>
                                <h3><?= htmlspecialchars($course["title"]) ?></h3>
                                <p><?= htmlspecialchars($course["description"]) ?></p>
                                <span><?= htmlspecialchars($course["category"]["Level"]) ?></span>
                                <p><?= htmlspecialchars(formatDuration((int) $course["category"]["Length"])) ?></p>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </section>

            <!-- TASK 3: PHP ARRAY FUNCTIONS -->
            <section class="content-section" id="course-features">
                <div class="section-heading">
                    <div>
                        <p class="eyebrow">PHP ARRAY FUNCTIONS</p>
                        <h2>Beginner Courses</h2>
                    </div>
                    <p>Courses filtered by level using array_filter().</p>
                </div>

                <div class="course-list">
                    <?php foreach ($beginnerCourses as $course): ?>
                        <article class="course-card">
                            <img src="<?= htmlspecialchars($course["image"]) ?>"
                                 alt="<?= htmlspecialchars($course["alt"]) ?>">
                            <div class="card-body">
                                <span class="course-tag"><?= htmlspecialchars($course["category"]["Name"]) ?></span>
                                <h3><?= htmlspecialchars($course["title"]) ?></h3>
                                <p><?= htmlspecialchars($course["description"]) ?></p>
                                <span><?= htmlspecialchars($course["category"]["Level"]) ?></span>
                                <p><?= htmlspecialchars(formatDuration((int) $course["category"]["Length"])) ?></p>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>

                <div class="content-section tips-section">
                    <p class="eyebrow">ARRAY_MAP()</p>
                    <h2>Course at a Glance</h2>
                    <ul class="tips-list">
                        <?php foreach ($courseSummaries as $summary): ?>
                            <li><?= htmlspecialchars($summary) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <div class="content-section tips-section">
                    <p class="eyebrow">ARRAY_REDUCE()</p>
                    <h2>Total Study Time</h2>
                    <p>Total study time: <?= (int) $totalWeeks ?> weeks</p>
                </div>
            </section>

            <!-- STUDY RESOURCES SECTION -->
            <section class="content-section resources-section" id="resources">
                <div class="section-heading">
                    <div>
                        <p class="eyebrow">USEFUL MATERIALS</p>
                        <h2>Study Resources</h2>
                    </div>
                    <p>Helpful websites for independent study.</p>
                </div>

                <div class="resource-grid">

                    <article class="resource-item">
                        <div class="resource-icon">📘</div>
                        <div>
                            <h3>Lecture Notes</h3>
                            <p>Review your class topics and important points.</p>
                            <a href="https://www.w3schools.com/" target="_blank" rel="noopener">Read learning guides</a>
                        </div>
                    </article>

                    <article class="resource-item">
                        <div class="resource-icon">💻</div>
                        <div>
                            <h3>Practice Coding</h3>
                            <p>Practise writing and improving your code.</p>
                            <a href="https://www.freecodecamp.org/learn/" target="_blank" rel="noopener">Practise here</a>
                        </div>
                    </article>

                    <article class="resource-item">
                        <div class="resource-icon">📚</div>
                        <div>
                            <h3>Documentation</h3>
                            <p>Find explanations and examples of web technologies.</p>
                            <a href="https://developer.mozilla.org/" target="_blank" rel="noopener">Visit MDN</a>
                        </div>
                    </article>

                    <article class="resource-item">
                        <div class="resource-icon">📝</div>
                        <div>
                            <h3>Study Planning</h3>
                            <p>Make a simple plan and keep track of your learning.</p>
                            <a href="#study-tips">View study tips</a>
                        </div>
                    </article>

                </div>
            </section>

            <!-- MULTIMEDIA SECTION -->
            <section class="content-section" id="tutorials">
                <div class="section-heading">
                    <div>
                        <p class="eyebrow">LEARN WITH MEDIA</p>
                        <h2>Video and Audio Tutorials</h2>
                    </div>
                    <p>Use the controls to play or pause the media.</p>
                </div>

                <div class="media-grid">

                    <!-- HTML5 VIDEO -->
                    <article class="media-card">
                        <h3>Video Learning</h3>
                        <p>Watch this video lesson.</p>

                        <video controls preload="metadata" width="100%">
                            <source src="vid.mp4" type="video/mp4">
                            Your browser does not support video playback.
                        </video>

                        <p class="media-note">Watch and learn from this video.</p>
                    </article>

                    <!-- HTML5 AUDIO -->
                    <article class="media-card">
                        <h3>Audio Learning</h3>
                        <p>Listen to this sample audio.</p>

                        <div class="audio-picture" role="img"
                             aria-label="Headphones representing audio learning">
                            🎧
                        </div>

                        <audio controls preload="metadata">
                            <source src="aud.mp3" type="audio/mpeg">
                            Your browser does not support audio playback.
                        </audio>

                        <p class="media-note">Sample HTML5 audio player.</p>
                    </article>

                </div>
            </section>

            <!-- STUDY TIPS SECTION -->
            <section class="content-section tips-section" id="study-tips">
                <p class="eyebrow">MAKE THE MOST OF YOUR TIME</p>
                <h2>Simple Study Tips</h2>

                <ul class="tips-list">
                    <li>Set a small and realistic goal for each study session.</li>
                    <li>Take short breaks to stay focused.</li>
                    <li>Practise what you learn instead of only reading.</li>
                    <li>Ask questions whenever a topic is difficult.</li>
                </ul>
            </section>

        </div>

        <!-- SIDEBAR -->
        <aside class="sidebar">

            <section class="sidebar-card" id="announcements">
                <p class="eyebrow">STAY UPDATED</p>
                <h2>Announcements</h2>

                <article class="announcement">
                    <span class="announcement-date">WEEK 1</span>
                    <h3>Welcome students!</h3>
                    <p>Explore the learning resources and begin your web development journey.</p>
                </article>

                <article class="announcement">
                    <span class="announcement-date">REMINDER</span>
                    <h3>Keep practising</h3>
                    <p>Spend some time each week reviewing your notes and practising code.</p>
                </article>
            </section>

            <section class="sidebar-card">
                <p class="eyebrow">THIS WEEK</p>
                <h2>Learning Checklist</h2>

                <ul class="checklist">
                    <li>Read HTML notes</li>
                    <li>Practise CSS styles</li>
                    <li>Watch a tutorial</li>
                    <li>Review your work</li>
                </ul>
            </section>

            <section class="sidebar-card quote-card">
                <div class="quote-mark">“</div>
                <p>Education is the key to unlocking new opportunities.</p>
                <span>Keep learning!</span>
            </section>

        </aside>

    </main>

    