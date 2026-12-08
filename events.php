<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Events | Your Charity Name</title>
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

        body {
            background: #fafafa;
        }
    </style>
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
        <button class="category-btn active">All Events</button>
        <button class="category-btn">Fundraisers</button>
        <button class="category-btn">Clothing Drives</button>
        <button class="category-btn">Mutual Exchange</button>
        <button class="category-btn">Nature Activism</button>
        <button class="category-btn">Volunteering</button>
        <button class="category-btn">Misc</button>
    </div>

    <div class="events-grid">

        <div class="event-card">
            <div class="event-image"
                style="background-image:url('fundraiser.png');">
            </div>

            <div class="event-content">
                <span class="event-type">Fundraiser</span>
                <h3>Annual Community Fundraiser</h3>
                <p>
                    Help support local initiatives and community outreach
                    programs through donations, activities, and sponsorships.
                </p>
                <a href="#" class="event-button">Learn More</a>
            </div>
        </div>

        <div class="event-card">
            <div class="event-image"
                style="background-image:url('fundraiser.png');">
            </div>

            <div class="event-content">
                <span class="event-type">Clothing Drive</span>
                <h3>Winter Clothing Collection</h3>
                <p>
                    Donate gently used clothing to help individuals and
                    families stay warm during the colder months.
                </p>
                <a href="#" class="event-button">Learn More</a>
            </div>
        </div>

        <div class="event-card">
            <div class="event-image"
                style="background-image:url('fundraiser.png');">
            </div>

            <div class="event-content">
                <span class="event-type">Mutual Exchange</span>
                <h3>Neighborhood Resource Share</h3>
                <p>
                    Exchange skills, services, and resources with fellow
                    community members for mutual support.
                </p>
                <a href="#" class="event-button">Learn More</a>
            </div>
        </div>

        <div class="event-card">
            <div class="event-image"
                style="background-image:url('fundraiser.png');">
            </div>

            <div class="event-content">
                <span class="event-type">Nature Activism</span>
                <h3>Park Cleanup Day</h3>
                <p>
                    Join local volunteers in restoring green spaces and
                    promoting environmental stewardship.
                </p>
                <a href="#" class="event-button">Learn More</a>
            </div>
        </div>

        <div class="event-card">
            <div class="event-image"
                style="background-image:url('fundraiser.png');">
            </div>

            <div class="event-content">
                <span class="event-type">Volunteering</span>
                <h3>Community Service Project</h3>
                <p>
                    Work alongside fellow volunteers to support programs that
                    strengthen our local community.
                </p>
                <a href="#" class="event-button">Learn More</a>
            </div>
        </div>

        <div class="event-card">
            <div class="event-image"
                style="background-image:url('fundraiser.png');">
            </div>

            <div class="event-content">
                <span class="event-type">Misc</span>
                <h3>Community Gathering</h3>
                <p>
                    Attend special events, workshops, and discussions that
                    bring people together and inspire positive change.
                </p>
                <a href="#" class="event-button">Learn More</a>
            </div>
        </div>

    </div>

</section>

<?php
    include 'footer.php';
?>

</body>
</html>