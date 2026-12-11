<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Events Page</title>
        <link rel="stylesheet" href="./style.css">

        <style>
            .events-container {
                max-width: 1200px;
                margin: 0 auto;
                padding: 4rem 2rem;
            }
            .events-header {
                text-align: center;
                margin-bottom: 3rem;
            }
            .events-header h1 {
                font-size: 2.8rem;
                color: #2c3e50;
                margin-bottom: 1rem;
            }
            .events-header p {
                color: #666;
                max-width: 700px;
                margin: auto;
                font-size: 1.1rem;
            }
            .event-categories {
                display: flex;
                flex-wrap: wrap;
                justify-content: center;
                gap: 1rem;
                margin-bottom: 3rem;
            }
            .category-btn {
                padding: 0.8rem 1.3rem;
                border: none;
                border-radius: 30px;
                background: #f4f4f4;
                color: #333;
                font-weight: 600;
                cursor: pointer;
                transition: 0.3s;
            }
            .category-btn:hover,
            .category-btn.active {
                background: #28a745;
                color: white;
            }
            .events-grid {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
                gap: 2rem;
            }
            .event-card {
                background: white;
                border-radius: 16px;
                overflow: hidden;
                box-shadow: 0 6px 20px rgba(0,0,0,0.08);
                transition: transform 0.3s ease;
            }
            .event-card:hover {
                transform: translateY(-8px);
            }
            .event-image {
                height: 200px;
                background-size: cover;
                background-position: center;
            }
            .event-content {
                padding: 1.5rem;
            }
            .event-type {
                display: inline-block;
                padding: 0.3rem 0.8rem;
                background: #e8f5e9;
                color: #28a745;
                border-radius: 20px;
                font-size: 0.85rem;
                font-weight: bold;
                margin-bottom: 1rem;
            }
            .event-content h3 {
                margin-bottom: 0.75rem;
                color: #2c3e50;
            }
            .event-content p {
                color: #666;
                line-height: 1.6;
            }
            .event-button {
                display: inline-block;
                margin-top: 1rem;
                padding: 0.8rem 1.4rem;
                background: #28a745;
                color: white;
                text-decoration: none;
                border-radius: 8px;
                transition: 0.3s;
            }
            .event-button:hover {
                background: #218838;
            }
            .event-details {
                margin-top: 1rem;
                padding-top: 1rem;
                border-top: 1px solid #eee;
            }
            .detail-item {
                display: flex;
                justify-content: space-between;
                margin-bottom: .7rem;
                font-size: .95rem;
            }
            .detail-label {
                font-weight: 600;
                color: #2c3e50;
            }
            .signup-progress {
                width: 100%;
                height: 8px;
                background: #e9ecef;
                border-radius: 20px;
                overflow: hidden;
                margin: 1rem 0;
            }
            .signup-progress-bar {
                height: 100%;
                background: linear-gradient(
                    90deg,
                    #28a745,
                    #34d058
                );
                border-radius: 20px;
                transition: width .4s ease;
            }
            .event-card {
                background: white;
                border-radius: 18px;
                overflow: hidden;
                box-shadow: 0 10px 30px rgba(0,0,0,.08);
                transition: all .3s ease;
            }
            .event-card:hover {
                transform: translateY(-8px);
                box-shadow: 0 16px 35px rgba(0,0,0,.12);
            }
            .empty-events {
                grid-column: 1 / -1;
                text-align: center;
                background: white;
                padding: 4rem 2rem;
                border-radius: 20px;
                box-shadow: 0 10px 30px rgba(0,0,0,.08);
                max-width: 700px;
                margin: 2rem auto;
            }

            .empty-icon {
                font-size: 4rem;
                margin-bottom: 1rem;
            }

            .empty-events h2 {
                color: #2c3e50;
                margin-bottom: 1rem;
                font-size: 2rem;
            }

            .empty-events p {
                color: #666;
                font-size: 1.05rem;
                line-height: 1.7;
                max-width: 500px;
                margin: 0 auto 2rem;
            }

            .empty-button {
                display: inline-block;
                background: linear-gradient(
                    135deg,
                    #28a745,
                    #34d058
                );
                color: white;
                text-decoration: none;
                padding: 0.9rem 1.8rem;
                border-radius: 10px;
                font-weight: 600;
                transition: all .3s ease;
            }

            .empty-button:hover {
                transform: translateY(-3px);
                box-shadow: 0 8px 15px rgba(40,167,69,.3);
            }
            body {
                background: #fafafa;
            }
        </style>
        <?php
            // ini_set('display_errors', 1);
            // ini_set('display_startup_errors', 1);
            // error_reporting(E_ALL);
            $conn = new mysqli(
                    "localhost",
                    "u8h0b7asd6ofd",
                    "whatdoyouwant",
                    "dbxyaeanbse1np"
                );

            if ($conn->connect_error) {
                die("Connection failed: " . $conn->connect_error);
            }    
            $sql = "SELECT * FROM Events";
            $result = $conn->query($sql);

            $events = [];
            while($row = $result->fetch_assoc()) {
                            $events[] = [
                                "eventName" => $row['eventName'],
                                "type" => $row['type'],
                                "description" => $row['description'],
                                "requiredSignups" => $row['needed'],
                                "currentSignups" => $row['signedUp'],
                                "date" => $row['date'],
                                "time" => $row['time']
                            ];
                        }
            class Event {
                public static function render(
                    $image,
                    $type,
                    $title,
                    $description,
                    $requiredSignups,
                    $currentSignups,
                    $date,
                    $time
                ) {
                    $title = htmlspecialchars($title);
                    $description = htmlspecialchars($description);
                    $type = htmlspecialchars($type);
                    $dataCategory = htmlspecialchars($type);
                    return "
                    <div class='event-card' data-category='$dataCategory'>
                        <div class='event-image'
                            style=\"background-image:url('$image');\">
                        </div>

                        <div class='event-content'>
                            <span class='event-type'>$type</span>

                            <h3>$title</h3>

                            <p>$description</p>

                            <div class='event-details'>
                                <div class='detail-item'>
                                    <span class='detail-label'>📅 Date</span>
                                    <span>$date</span>
                                </div>

                                <div class='detail-item'>
                                    <span class='detail-label'>⏰ Time</span>
                                    <span>$time</span>
                                </div>

                                <div class='detail-item'>
                                    <span class='detail-label'>👥 Signups</span>
                                    <span>$currentSignups / $requiredSignups</span>
                                </div>

                                <div class='signup-progress'>
                                    <div class='signup-progress-bar'
                                        style='width:" .
                                        min(($requiredSignups > 0 ? ($currentSignups / $requiredSignups) * 100 : 0), 100)
                                        . "%'>
                                    </div>
                                </div>
                            </div>

                            <a href='#' class='event-button'>Learn More</a>
                        </div>
                    </div>";
                }
            }
        ?>
        <script>
            document.addEventListener("DOMContentLoaded", () => {
            
                const buttons = document.querySelectorAll(".category-btn");
                const cards = document.querySelectorAll(".event-card");
                const noEventsMessage = document.getElementById("no-events-message");
            
                buttons.forEach(button => {
            
                    button.addEventListener("click", () => {
            
                        // Highlight selected button
                        buttons.forEach(btn => btn.classList.remove("active"));
                        button.classList.add("active");
            
                        const selectedCategory =
                            button.dataset.category;
            
                        let visibleCount = 0;
            
                        cards.forEach(card => {
            
                            const cardCategory =
                                card.dataset.category.toLowerCase();

                            if (
                                selectedCategory === "all" ||
                                cardCategory === selectedCategory.toLowerCase()
                            ) {
                                card.style.display = "";
                                visibleCount++;
                            }
                            else {
                                card.style.display = "none";
                            }
            
                        });
            
                        // Show or hide "No Matching Events"
                        if (visibleCount === 0) {
                            noEventsMessage.style.display = "block";
                        }
                        else {
                            noEventsMessage.style.display = "none";
                        }
            
                    });
            
                });
            
            });
            </script>

    </head>

    <body>

        <?php
            include 'header.php';
            include 'hero.php';
        ?>

        <section class="events-container">

            <div class="events-header">
                <h1>Community Events</h1>
                <p>
                    Join us in making a difference. From fundraising initiatives and
                    clothing drives to environmental activism and volunteer opportunities,
                    there's a place for everyone to get involved.
                </p>
            </div>

            <div class="event-categories">
                <button class="category-btn active" data-category="all">All Events</button>
                <button class="category-btn" data-category="Fundraiser">Fundraiser</button>
                <button class="category-btn" data-category="Clothing Drive">Clothing Drive</button>
                <button class="category-btn" data-category="Mutual Exchange">Mutual Exchange</button>
                <button class="category-btn" data-category="Nature Activism">Nature Activism</button>
                <button class="category-btn" data-category="Volunteering">Volunteering</button>
                <button class="category-btn" data-category="Misc">Misc</button>
            </div>
            
            <div class="events-grid">
                <?php 
                    if (count($events) == 0) {
                        echo "
                        <div class='empty-events'>
                            <div class='empty-icon'>📅</div>
                            <h2>No Events Available</h2>
                            <p>
                                We're currently planning our next opportunities to help the community.
                                Check back soon for upcoming events and volunteer opportunities.
                            </p>
                            <a href='index.php' class='empty-button'>
                                Return Home
                            </a>
                        </div>";
                    }
                    else {
                        foreach($events as $event) {
                            echo Event::render(
                                    "images/fundraiser.png",
                                    $event['type'],
                                    $event['eventName'],
                                    $event['description'],
                                    $event['requiredSignups'],
                                    $event['currentSignups'],
                                    $event['date'],
                                    $event['time']
                                );
                        }
                    }
                    // echo Event::render("fundraiser.png", "Clothing Drive", "Winter Clothing Collection", "Donate gently used clothing to help individuals and
                    //     families stay warm during the colder months.");
                    // echo Event::render("fundraiser.png", "Clothing Drive", "Winter Clothing Collection", "Donate gently used clothing to help individuals and
                    //     families stay warm during the colder months.");
                    // echo Event::render("fundraiser.png", "Clothing Drive", "Winter Clothing Collection", "Donate gently used clothing to help individuals and
                    //     families stay warm during the colder months.");
                    // echo Event::render("fundraiser.png", "Clothing Drive", "Winter Clothing Collection", "Donate gently used clothing to help individuals and
                    //     families stay warm during the colder months.");
                    // echo Event::render("fundraiser.png", "Clothing Drive", "Winter Clothing Collection", "Donate gently used clothing to help individuals and
                    //     families stay warm during the colder months.");
                    // echo Event::render("fundraiser.png", "Clothing Drive", "Winter Clothing Collection", "Donate gently used clothing to help individuals and
                    //     families stay warm during the colder months.");
                ?>

            </div>
            <div id="no-events-message" class="empty-events" style="display:none;">
                <div class="empty-icon">📅</div>
                <h2>No Matching Events</h2>
                <p>
                    There are currently no events in this category.
                </p>
            </div>

        </section>

        <?php
            include 'footer.php';
        ?>

    </body>
</html>