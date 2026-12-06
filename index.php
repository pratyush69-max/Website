<?php
require_once 'functions.php';
require_once 'functions.php';

$featuredCourses = [
    [
        "title" => "Full-Stack Web Development (CS401)",
        "description" => "Featured Workshop: Master semantic HTML5, responsive CSS Grid & Flexbox layouts, JavaScript fundamentals, and server deployment workflows.",
        "image" => "https://images.unsplash.com/photo-1517694712202-14dd9538aa97?auto=format&fit=crop&w=800&q=80",
        "alt" => "Laptop displaying modern HTML and CSS code on a desk",
        "category" => [
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ],
        "link" => "#multimedia",
        "cta" => "Watch Tutorial"
    ],
    [
        "title" => "Algorithms & Data Structures",
        "description" => "Analyze time complexity, trees, graphs, and sorting techniques through hands-on coding challenges.",
        "image" => "https://images.unsplash.com/photo-1555949963-aa79dcee981c?auto=format&fit=crop&w=600&q=80",
        "alt" => "Abstract visualization of data structures and algorithms",
        "category" => [
            "Level" => "Intermediate",
            "Length" => "5 weeks"
        ],
        "link" => "#schedule",
        "cta" => "Check Lab Timing"
    ],
    [
        "title" => "Database Management Systems",
        "description" => "Learn relational schema design, normalization, SQL querying, and transaction management.",
        "image" => "https://images.unsplash.com/photo-1544383835-bda2bc66a55d?auto=format&fit=crop&w=600&q=80",
        "alt" => "Database server racks with blue indicator lights",
        "category" => [
            "Level" => "Beginner",
            "Length" => "4 weeks"
        ],
        "link" => "#schedule",
        "cta" => "Check Lab Timing"
    ],
    [
        "title" => "Network & Cyber Security",
        "description" => "Explore cryptography fundamentals, secure protocols (SSH/SCP), and web application hardening.",
        "image" => "https://images.unsplash.com/photo-1526374965328-7f61d4dc18c5?auto=format&fit=crop&w=600&q=80",
        "alt" => "Digital security lock concept on a dark screen",
        "category" => [
            "Level" => "Intermediate",
            "Length" => "4 weeks"
        ],
        "link" => "#schedule",
        "cta" => "Check Lab Timing"
    ],
    [
        "title" => "Agile Software Engineering",
        "description" => "Collaborate using Git branching workflows, sprint planning, and automated testing pipelines.",
        "image" => "https://images.unsplash.com/photo-1531482615713-2afd69097998?auto=format&fit=crop&w=600&q=80",
        "alt" => "Students collaborating around a whiteboard during a sprint",
        "category" => [
            "Level" => "Beginner",
            "Length" => "3 weeks"
        ],
        "link" => "#schedule",
        "cta" => "Check Lab Timing"
    ]
];

$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks = getTotalWeeks($featuredCourses);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>LearnSphere | Student Learning Resource Platform</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <header>
    <div>
      <h1>LearningSphere</h1>
    </div>
    <nav aria-label="Main Navigation">
      <ul>
        <li><a href="#modules">Home</a></li>
        <li><a href="#beginner-courses">Beginner</a></li>
        <li><a href="#multimedia">Lab</a></li>
        <li><a href="#schedule">Schedule</a></li>
      </ul>
    </nav>
  </header>

  <hr>

  <div>
    <h2>Empowering Your Academic Journey with Open Study Resources</h2>
    <p>Access curated lecture notes, interactive video tutorials, recorded audio seminars, and weekly workshop materials all in one centralized student portal.</p>
    <a href="#modules">Explore Course Modules</a>
  </div>

  <hr>

  <div class="content-layout">

    <main>

      <section id="modules">
        <h2>Current Semester Modules</h2>
        <p>Browse active computer science and software engineering modules with weekly lecture slides and lab exercises.</p>

        <?php foreach ($featuredCourses as $course): ?>
          <article>
            <img src="<?= e($course["image"]) ?>" alt="<?= e($course["alt"]) ?>" width="400">
            <h3><?= e($course["title"]) ?></h3>
            <p><?= e($course["description"]) ?></p>
            <p>
              <strong>Level:</strong> <?= e($course["category"]["Level"]) ?> |
              <strong>Duration:</strong> <?= e(formatDuration((int) $course["category"]["Length"])) ?>
            </p>
            <a href="<?= e($course["link"]) ?>"><?= e($course["cta"]) ?></a>
          </article>
        <?php endforeach; ?>
      </section>

      <hr>

      <section id="beginner-courses">
        <h2>Beginner Courses</h2>
        <p>Recommended starting modules for newcomers to each topic.</p>

        <?php foreach ($beginnerCourses as $course): ?>
          <article>
            <img src="<?= e($course["image"]) ?>" alt="<?= e($course["alt"]) ?>" width="400">
            <h3><?= e($course["title"]) ?></h3>
            <p><?= e($course["description"]) ?></p>
            <p><strong>Duration:</strong> <?= e(formatDuration((int) $course["category"]["Length"])) ?></p>
            <a href="<?= e($course["link"]) ?>"><?= e($course["cta"]) ?></a>
          </article>
        <?php endforeach; ?>
      </section>

      <hr>

      <section id="course-overview">
        <h2>Courses at a Glance</h2>
        <ul>
          <?php foreach ($courseSummaries as $summary): ?>
            <li><?= e($summary) ?></li>
          <?php endforeach; ?>
        </ul>
        <p>Total study time: <?= e(formatDuration($totalWeeks)) ?></p>
      </section>

      <hr>

      <section id="multimedia">
        <h2>Multimedia Learning Lab</h2>
        <p>Visual diagrams, recorded lecture demonstrations, and audio revision podcasts to reinforce key concepts.</p>

        <figure>
          <img src="https://images.unsplash.com/photo-1507238691740-187a5b1d37b8?auto=format&fit=crop&w=800&q=80" alt="Responsive web design wireframes displayed across desktop and mobile screens" width="500">
          <figcaption>Figure 1: Responsive layout adaptation comparing multi-column desktop grids with stacked mobile viewports.</figcaption>
        </figure>

        <figure>
          <img src="https://images.unsplash.com/photo-1517694712202-14dd9538aa97?auto=format&fit=crop&w=800&q=80" alt="Laptop displaying code" width="500">
          <figcaption>Figure 2: Code editor view supporting front-end and back-end development exercises.</figcaption>
        </figure>

        <figure>
          <img src="https://upload.wikimedia.org/wikipedia/en/4/4d/Shrek_%28character%29.png" alt="Shrek smiling in his brown vest" width="500">
          <figcaption>Figure 3: Swamp-approved coding mascot keeping watch over your HTML &amp; CSS layers.</figcaption>
        </figure>

        <div>
          <h3>Video Tutorial: HTML5 &amp; CSS Essentials</h3>
          <p>Watch a quick walkthrough on structuring responsive containers using semantic HTML5.</p>
          <video controls width="400" poster="https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=600&q=80">
            <source src="https://archive.org/download/Rick_Astley_Never_Gonna_Give_You_Up/Rick_Astley_Never_Gonna_Give_You_Up.mp4" type="video/mp4">
            Your browser does not support the HTML5 video tag.
          </video>
        </div>

        <div>
          <h3>Audio Lecture: Git Branching &amp; Deployment Tips</h3>
          <p>Listen to the 3-minute audio summary covering Git commits and SCP server uploads.</p>
          <audio controls>
            <source src="https://www.w3schools.com/html/horse.mp3" type="audio/mpeg">
            Your browser does not support the HTML5 audio element.
          </audio>
        </div>
      </section>

    </main>

    <aside id="schedule">
      <h3>Weekly Lab Schedule</h3>
      <p>Attend your assigned practical sessions in the computing labs:</p>
      <ul>
        <li>Sunday: Web Development Workshop (10:00 AM - 12:00 PM)</li>
        <li>Monday: Algorithms &amp; Data Structures Lab (1:00 PM - 3:00 PM)</li>
        <li>Wednesday: Database Systems Practical (11:00 AM - 1:00 PM)</li>
        <li>Friday: Cyber Security &amp; Git Review (2:00 PM - 4:00 PM)</li>
      </ul>
    </aside>

  </div>

  <footer>
    <p>&copy; 2026 LearnSphere Student Learning Resource Platform. Built with Semantic HTML5 &amp; PHP.</p>
  </footer>

</body>
</html>