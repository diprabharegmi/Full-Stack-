<?php
require_once 'functions.php';
require_once 'functions.php'; // Including it again is safe because require_once loads it only once.

$featuredCourses = [
    [
        "title" => "Web Development Basics",
        "description" => "Learn how websites are structured with HTML and styled with CSS.",
        "image" => "https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=700&auto=format&fit=crop&q=80",
        "alt" => "Laptop showing a web development workspace",
        "category" => [
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ],
        "link" => "https://www.w3schools.com/html/"
    ],
    [
        "title" => "Introduction to Programming",
        "description" => "Understand programming basics and start solving simple problems.",
        "image" => "https://images.unsplash.com/photo-1516321310764-8d8b7b6c4b8f?w=700&auto=format&fit=crop&q=80",
        "alt" => "Laptop used for an online programming lesson",
        "category" => [
            "Level" => "Beginner",
            "Length" => "5 weeks"
        ],
        "link" => "https://www.python.org/about/gettingstarted/"
    ],
    [
        "title" => "Mathematics for Problem Solving",
        "description" => "Strengthen logical thinking through numbers, patterns and practice.",
        "image" => "https://images.unsplash.com/photo-1509228468518-180dd4864904?w=700&auto=format&fit=crop&q=80",
        "alt" => "Mathematics notes and calculations on paper",
        "category" => [
            "Level" => "Intermediate",
            "Length" => "4 weeks"
        ],
        "link" => "https://www.khanacademy.org/math"
    ],
    [
        "title" => "Digital Skills Essentials",
        "description" => "Explore useful digital tools and build confidence using technology.",
        "image" => "https://images.unsplash.com/photo-1516321497487-e288fb19713f?w=700&auto=format&fit=crop&q=80",
        "alt" => "Student learning with a computer",
        "category" => [
            "Level" => "Beginner",
            "Length" => "4 weeks"
        ],
        "link" => "https://www.coursera.org/"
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
  <meta name="description" content="LearnSpace is a student learning resource platform with notes, courses, tutorials and study resources.">
  <title>BIC Library | Learn. Explore. Grow.</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header class="site-header" id="home">
    <div class="header-inner">
      <a class="brand" href="#home" aria-label="LearnSpace home">
        <span class="brand-mark">L</span>
        <span>BIC<span class="brand-accent">Library.</span></span>
      </a>
      <nav class="main-nav" aria-label="Main navigation">
        <a class="active" href="#home">Home</a>
        <a href="#resources">Resources</a>
        <a href="#courses">Courses</a>
        <a href="#media">Study zone</a>
        <a href="#about">About</a>
      </nav>
      <a class="header-cta" href="#resources">Explore resources <span aria-hidden="true">↗</span></a>
    </div>
  </header>

  <main>
    <section class="hero page-width" aria-labelledby="hero-title">
      <div class="hero-copy">
        <p class="eyebrow"><span class="eyebrow-dot"></span> YOUR LEARNING, YOUR WAY</p>
        <h1 id="hero-title">A little progress<br>every day goes a<br><span>long way.</span></h1>
        <p class="hero-description">Your one-stop space for notes, courses, tutorials and inspiration. Find what you need to learn better, stay curious and reach your goals.</p>
        <div class="hero-actions">
          <a class="button button-primary" href="#resources">Explore resources <span aria-hidden="true">→</span></a>
          <a class="text-link" href="#courses">Discover courses <span aria-hidden="true">↗</span></a>
        </div>
        <div class="hero-proof">
          <div class="avatar-stack" aria-hidden="true">
            <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=80&h=80&fit=crop&crop=faces" alt="">
            <img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=80&h=80&fit=crop&crop=faces" alt="">
            <img src="https://images.unsplash.com/photo-1531123897727-8f129e1688ce?w=80&h=80&fit=crop&crop=faces" alt="">
          </div>
          <p><strong>Keep learning.</strong><br><span>Build a brighter future, one lesson at a time.</span></p>
        </div>
      </div>
      <div class="hero-visual">
        <img class="hero-image" src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=1100&auto=format&fit=crop&q=85" alt="Students collaborating around a laptop while studying">
        <div class="floating-note note-top"><span class="note-icon">✦</span><span><strong>Learn something new</strong><small>Every single day</small></span></div>
        <div class="floating-note note-bottom"><span class="progress-icon">↗</span><span><strong>Small steps matter</strong><small>Keep your momentum</small></span></div>
        <div class="hero-sticker" aria-hidden="true">STAY<br>CURIOUS<span>✳</span></div>
      </div>
    </section>

    <section class="quick-stats page-width" aria-label="Platform highlights">
      <div><strong>01</strong><span>Learn at your pace</span></div>
      <div><strong>02</strong><span>Explore new subjects</span></div>
      <div><strong>03</strong><span>Grow your skills</span></div>
      <div><strong>04</strong><span>Share your knowledge</span></div>
    </section>

    <div class="content-layout page-width">
      <div class="primary-content">
        <section class="section-block" id="resources">
          <div class="section-heading">
            <div><p class="eyebrow">THE LEARNING LIBRARY</p><h2>Explore resources<span>.</span></h2></div>
            <a class="view-link" href="#media">View study zone <span aria-hidden="true">→</span></a>
          </div>
          <p class="section-intro">A collection of useful materials to support your classroom learning and independent study.</p>
          <div class="resource-grid">
            <?php foreach ($featuredCourses as $course): ?>
              <article class="resource-card">
                <div class="card-image">
                  <img src="<?= htmlspecialchars($course["image"]) ?>" alt="<?= htmlspecialchars($course["alt"]) ?>">
                  <span class="card-tag"><?= htmlspecialchars($course["category"]["Level"]) ?></span>
                </div>
                <div class="card-body">
                  <p class="card-meta"><?= htmlspecialchars($course["category"]["Length"]) ?> · COURSE</p>
                  <h3><?= htmlspecialchars($course["title"]) ?></h3>
                  <p><?= htmlspecialchars($course["description"]) ?></p>
                  <a href="<?= htmlspecialchars($course["link"]) ?>" target="_blank" rel="noopener">Explore course <span>↗</span></a>
                </div>
              </article>
            <?php endforeach; ?>
          </div>
        </section>

        <section class="section-block courses-section" id="courses">
          <div class="section-heading">
            <div><p class="eyebrow">START WITH THE BASICS</p><h2>Beginner courses<span>.</span></h2></div>
            <span class="small-label">A GOOD PLACE TO START</span>
          </div>
          <p class="section-intro">New to a subject? These beginner-friendly courses will help you build a strong foundation.</p>
          <div class="resource-grid">
            <?php foreach ($beginnerCourses as $course): ?>
              <article class="resource-card">
                <div class="card-image">
                  <img src="<?= htmlspecialchars($course["image"]) ?>" alt="<?= htmlspecialchars($course["alt"]) ?>">
                  <span class="card-tag"><?= htmlspecialchars($course["category"]["Level"]) ?></span>
                </div>
                <div class="card-body">
                  <p class="card-meta"><?= htmlspecialchars($course["category"]["Length"]) ?> · COURSE</p>
                  <h3><?= htmlspecialchars($course["title"]) ?></h3>
                  <p><?= htmlspecialchars($course["description"]) ?></p>
                  <a href="<?= htmlspecialchars($course["link"]) ?>" target="_blank" rel="noopener">Explore course <span>↗</span></a>
                </div>
              </article>
            <?php endforeach; ?>
          </div>

          <div class="course-glance">
            <div class="section-heading">
              <div><p class="eyebrow">PLAN YOUR LEARNING</p><h2>Course at a glance<span>.</span></h2></div>
            </div>
            <ul class="course-summary-list">
              <?php foreach ($courseSummaries as $summary): ?>
                <li><?= htmlspecialchars($summary) ?></li>
              <?php endforeach; ?>
            </ul>
            <p class="total-study-time">Total study time: <strong><?= $totalWeeks ?> weeks</strong></p>
          </div>
        </section>

        <section class="media-section" id="media">
          <div class="section-heading media-heading">
            <div><p class="eyebrow">A DIFFERENT WAY TO LEARN</p><h2>Your study zone<span>.</span></h2></div>
            <span class="small-label">WATCH · LISTEN · LEARN</span>
          </div>
          <div class="media-grid">
            <article class="media-card video-card">
              <div class="media-card-heading"><span class="media-symbol">▶</span><div><h3>Watch & understand</h3><p>Take a quick learning break with video.</p></div></div>
              <video controls preload="metadata" poster="https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=900&auto=format&fit=crop&q=80">
                <source src="https://www.w3schools.com/html/mov_bbb.mp4" type="video/mp4">
                Your browser does not support the video element.
              </video>
              <p class="media-caption">A short sample video for practicing active watching and note-taking.</p>
            </article>
            <article class="media-card audio-card">
              <div class="audio-art"><span>♫</span><div class="sound-bars" aria-hidden="true"><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i></div></div>
              <p class="eyebrow">AUDIO LEARNING</p><h3>Listen and focus.</h3><p>Try an audio break while reviewing your notes or taking a quiet study session.</p>
              <audio controls preload="none">
                <source src="https://www.w3schools.com/html/horse.ogg" type="audio/ogg">
                <source src="https://www.w3schools.com/html/horse.mp3" type="audio/mpeg">
                Your browser does not support the audio element.
              </audio>
              <small class="audio-note">Sample audio · Use headphones for a better experience</small>
            </article>
          </div>
        </section>
      </div>

      <aside class="sidebar" aria-label="Student information">
        <section class="welcome-panel">
          <p class="eyebrow">A NOTE FOR YOU</p>
          <h2>Hey, learner!</h2>
          <p>Learning doesn't have to be perfect. Show up, stay curious and celebrate every little win.</p>
          <div class="welcome-doodle" aria-hidden="true">✳</div>
        </section>
        <section class="side-panel announcements">
          <div class="side-heading"><h3>What's new</h3><span class="live-dot"></span></div>
          <article class="announcement-item"><span class="announcement-date">01 DEC 2026</span><h4>Welcome to BIC Library</h4><p>Your learning resource hub is ready to explore.</p></article>
          <article class="announcement-item"><span class="announcement-date">STUDY TIP</span><h4>Try the 25-minute focus rule</h4><p>Study for 25 minutes, then take a 5-minute break.</p></article>
          <a class="side-link" href="#about">More about us <span>→</span></a>
        </section>
        <section class="side-panel checklist">
          <p class="eyebrow">A LITTLE REMINDER</p><h3>Make today count.</h3>
          <ul>
            <li><span>✓</span> Review one topic</li>
            <li><span>✓</span> Take useful notes</li>
            <li><span>✓</span> Ask one question</li>
            <li><span>✓</span> Take a proper break</li>
          </ul>
        </section>
        <figure class="quote-figure">
          <img src="https://images.unsplash.com/photo-1491841550275-ad7854e35ca6?w=700&auto=format&fit=crop&q=80" alt="Open books and a notebook ready for a study session">
          <figcaption>“The beautiful thing about learning is that nobody can take it away from you.”<span>— B.B. King</span></figcaption>
        </figure>
      </aside>
    </div>

    <section class="bottom-banner page-width" id="about">
      <div><p class="eyebrow">CURIOUS MINDS, BIG POSSIBILITIES</p><h2>Keep asking. Keep learning.<br><span>Keep growing.</span></h2></div>
      <a class="button button-light" href="#home">Back to top <span aria-hidden="true">↑</span></a>
      <div class="banner-orbit" aria-hidden="true">✳</div>
    </section>
  </main>

  <footer class="site-footer">
    <div class="footer-inner page-width">
      <div class="footer-brand"><a class="brand brand-light" href="#home"><span class="brand-mark">L</span><span>BIC<span class="brand-accent">Library.</span></span></a><p>A space to learn, explore and grow — one resource at a time.</p></div>
      <div class="footer-column"><h3>Explore</h3><a href="#resources">Resources</a><a href="#courses">Popular subjects</a><a href="#media">Study zone</a></div>
      <div class="footer-column"><h3>Useful links</h3><a href="https://www.khanacademy.org/" target="_blank" rel="noopener">Khan Academy</a><a href="https://www.coursera.org/" target="_blank" rel="noopener">Coursera</a><a href="https://www.w3schools.com/" target="_blank" rel="noopener">W3Schools</a></div>
      <div class="footer-note"><span>MADE FOR CURIOUS MINDS</span><p>Small steps. Big futures.</p></div>
    </div>
    <div class="footer-bottom page-width"><span>© 2026 BIC Library. Student Learning Resource Platform.</span><a href="#home">Back to beginning ↑</a></div>
  </footer>
</body>
</html>
