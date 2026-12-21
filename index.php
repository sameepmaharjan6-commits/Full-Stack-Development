
<?php
require_once 'functions.php';

$courses = [
    [
        'title' => 'HTML Basics',
        'description' => 'Learn to build webpages using HTML.',
        'image' => 'https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=800',
        'alt' => 'Computer displaying web development work',
        'category' => 'Web Development',
        'level' => 'Beginner',
        'duration' => 4
    ],
    [
        'title' => 'CSS Styling',
        'description' => 'Learn to style websites with CSS.',
        'image' => 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?w=800',
        'alt' => 'Website design displayed on a screen',
        'category' => 'Web Design',
        'level' => 'Beginner',
        'duration' => 3
    ],
    [
        'title' => 'PHP Programming',
        'description' => 'Learn server-side programming with PHP.',
        'image' => 'https://images.unsplash.com/photo-1515879218367-8466d910aaa4?w=800',
        'alt' => 'Programming code on a computer',
        'category' => 'Programming',
        'level' => 'Intermediate',
        'duration' => 6
    ]
];

$beginnerCourses = getCoursesByLevel($courses, 'Beginner');
$summaries = getCourseSummaries($courses);
$totalWeeks = getTotalWeeks($courses);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Learning Hub</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>Learning Hub</h1>
    <p>Your place to learn and grow.</p>
</header>

<nav>
    <a href="#home">Home</a>
    <a href="#courses">Courses</a>
    <a href="#resources">Resources</a>
    <a href="#media">Media</a>
    <a href="#about">About</a>
</nav>

<main>
    <section id="home" class="hero">
        <div>
            <h2>Start Learning Today</h2>
            <p>Explore courses and improve your skills at your own pace.</p>
            <a class="btn" href="#courses">Explore Courses</a>
        </div>
        <figure>
            <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?w=700"
                 alt="Students learning together">
            <figcaption>Learn together, grow together.</figcaption>
        </figure>
    </section>

    <section id="courses">
        <h2>Our Courses</h2>
        <div class="course-grid">
            <?php foreach ($courses as $course): ?>
                <article class="card">
                    <img src="<?php echo $course['image']; ?>"
                         alt="<?php echo $course['alt']; ?>">
                    <div>
                        <h3><?php echo $course['title']; ?></h3>
                        <p><?php echo $course['description']; ?></p>
                        <p><?php echo $course['category']; ?> |
                           <?php echo $course['level']; ?></p>
                        <p><?php echo formatDuration($course['duration']); ?></p>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <section id="resources">
        <h2>Learning Resources</h2>
        <ul>
            <li><a href="https://www.w3schools.com/html/" target="_blank">HTML Tutorials</a></li>
            <li><a href="https://www.w3schools.com/css/" target="_blank">CSS Tutorials</a></li>
            <li><a href="https://www.w3schools.com/php/" target="_blank">PHP Tutorials</a></li>
        </ul>
    </section>

    <section id="media">
        <h2>Learning Media</h2>
        <p>Watch and listen to learning materials.</p>
        <video controls width="100%">
            <source src="media/lesson.mp4" type="video/mp4">
            Your browser does not support video.
        </video>
        <audio controls>
            <source src="media/lesson.mp3" type="audio/mpeg">
            Your browser does not support audio.
        </audio>
    </section>

    <aside>
        <h2>Beginner Courses</h2>
        <?php foreach ($beginnerCourses as $course): ?>
            <p><?php echo $course['title']; ?></p>
        <?php endforeach; ?>

        <h3>Course Summaries</h3>
        <?php foreach ($summaries as $summary): ?>
            <p><?php echo $summary; ?></p>
        <?php endforeach; ?>

        <p><strong>Total Duration:</strong> <?php echo $totalWeeks; ?> weeks</p>
    </aside>

    <section id="about">
        <h2>About Learning Hub</h2>
        <p>Learning Hub provides simple courses and resources to help students develop useful skills.</p>
    </section>
</main>

<footer>
    <p>&copy; 2026 Learning Hub. All rights reserved.</p>
</footer>

</body>
</html>
