<?php

require_once 'functions.php';
require_once 'functions.php';

$featuredCourses = [

    [
        "title" => "Web Development",
        "description" => "Learn HTML, CSS and website development.",
        "image" => "9865735.jpg",
        "alt" => "Web development course",
        "category" => [
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ]
    ],

    [
        "title" => "Programming Fundamentals",
        "description" => "Learn programming concepts and coding skills.",
        "image" => "P5-12.webp",
        "alt" => "Programming course",
        "category" => [
            "Level" => "Beginner",
            "Length" => "4 weeks"
        ]
    ],

    [
        "title" => "Database Management",
        "description" => "Learn SQL and database management.",
        "image" => "kf_typesofdbms_oct23.webp",
        "alt" => "Database management course",
        "category" => [
            "Level" => "Intermediate",
            "Length" => "9 weeks"
        ]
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
    <title>Study Nest - Student Learning Platform</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <header>
        <div class="header-top">
            <div class="logo">
                <h1>StudyNest</h1>
                <p>Unlock your potential</p>
            </div>

            <div class="search-box">
                <input type="text" placeholder="Search courses...">
                <button type="button">Search</button>
            </div>
        </div>

        <nav>
            <ul>
                <li><a href="#home">Home</a></li>
                <li><a href="#courses">Courses</a></li>
                <li><a href="#resources">Resources</a></li>
                <li><a href="#media">Media</a></li>
                <li><a href="#about">About</a></li>
            </ul>
        </nav>
    </header>
   

<!--MAIN CONTENT-->
<div class="page-layout">
    <main id="home" >
        <section class="welcome">
            <h2>Welcome to StudyNest</h2>

            <p>
                Your journey to knowlede start here.
                explore courses,tutorials and learning materials to improve your skills.
            </p>
            
            <a href="#courses" class="button">Explore Courses</a> 
        </section>

        <!--COURSES SECTION-->
        <section id="courses">

            <h2>Popular Courses</h2>

            <div class="course-container">

                <?php foreach ($featuredCourses as $course): ?>

                    <article class="course-card">

                        <img src="<?php echo htmlspecialchars($course["image"]); ?>"
                            alt="<?php echo htmlspecialchars($course["alt"]); ?>">

                        <h3><?php echo htmlspecialchars($course["title"]); ?></h3>

                        <p><?php echo htmlspecialchars($course["description"]); ?></p>

                        <span><?php echo htmlspecialchars($course["category"]["Level"]); ?></span>

                        <p>Duration: <?php echo htmlspecialchars($course["category"]["Length"]); ?></p>

                        <a href="https://developer.mozilla.org/en-US/docs/Web">Learn More</a>

                    </article>

                <?php endforeach; ?>

            </div>

        </section>

        <section>

            <h2>Beginner Courses</h2>

            <div class="course-container">

                <?php foreach ($beginnerCourses as $course): ?>

                    <article class="course-card">

                        <h3><?php echo htmlspecialchars($course["title"]); ?></h3>

                        <p><?php echo htmlspecialchars($course["description"]); ?></p>

                        <span>Beginner</span>

                    </article>

                <?php endforeach; ?>

            </div>

        </section>

        <section>

            <h2>Course at a Glance</h2>

            <ul>

                <?php foreach ($courseSummaries as $summary): ?>

                    <li>
                        <?php echo htmlspecialchars($summary); ?>
                    </li>

                <?php endforeach; ?>

            </ul>

        </section>


        <section>

            <h2>Total Study Time</h2>

            <p>
                Total study time:
                <?php echo $totalWeeks; ?> weeks
            </p>

        </section>
        <!--RESOURCES SECTION -->
        <section id="resources">
            <h2>Learning Resources</h2>

            <div class="resource-list">

                <article>
                    <h3>HTML Tutorials</h3>
                    <p>Learn how to create webpages using HTML.</p>
                    <a href="https://www.w3schools.com/html/">Visit Tutorials</a>
                </article>

                <article>
                    <h3>CSS Tutorials</h3>
                    <p>Learn how to style webpages using css.</p>
                    <a href="https://www.w3schools.com/css/">Visit Tutorials</a>
                </article>

                <article>
                    <h3>Programming Practices</h3>
                    <p>Improve your programming and problem-solving skills.</p>
                    <a href="https://www.w3schools.com/">Visit Website</a>
                </article>

            </div>
            
        </section>  


        <!-- FEATURED IMAGE -->
        <section>
            <h2>Featured Learning Environment</h2>

            <figure>
                <img src="63a440a0913e27ef060dff9b_1231.jpg" alt="Student learning web development">

                <figcaption>
                    Students developing their web development skills.
                </figcaption>
            </figure>

        </section>

        <section id="media">
            <h2>Multimedia Learning</h2>

            <h3>video Lesson</h3>

            <video controls>
                <source src="Recording 2026-11-23 144538.mp4" type="video/mp4">
                your browser doesnot support the video element.
                
            </video>

            <h3>Audio Lesson</h3>
            <audio controls>
                <source src="Recording (3).m4a" type="audio/mp4">
                
            </audio>
            
        </section>
    </main>     
    <!--SIDEBAR-->
    <aside>
        <h2>Announcements</h2>

        <article>
            <h3>New Courses Available</h3>
            <p>Explore our latest learning materials.</p>
            </article>

        <article>
            <h3>Study Tips</h3>
            <p>Study regularly and practise what you learn.</p>
        </article>

        <h3>Useful Website</h3>

        <ul>
            <li><a href="https://www.w3schools.com/">W3Schools</a></li>
            <li><a href="https://developer.mozilla.org/">MDN</a></li>
        </ul>

        

    </aside>
    
</div>

    <!--FOOTER-->
    <footer id="about">
        <p>&copy; 2026 StudyNest.All Rights Reserved.</p>
        <p>Student Learning Resource Platform</p>
            
    </footer>

</body>

</html>
