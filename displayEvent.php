<?php

//Load in current user session and db
require_once "session.php";
require_once "loaddb.php";

//If we didn't receive an event id from the previous page, back out
if (!isset($_GET['id'])) {
    header("Location: events.php");
    exit();
}

$eventId = (int)$_GET['id'];

//Pull event out of the db
$stmt = $conn->prepare(
    "SELECT * FROM Events WHERE eventId = ?"
);
$stmt->bind_param("i", $eventId);
$stmt->execute();

$result = $stmt->get_result();

//Event not in db? Back out
if ($result->num_rows === 0) {
    echo $eventId;
    header("Location: events.php");
    exit();
}

$event = $result->fetch_assoc();

$isRegistered = false;

//If the user is logged in, do this
if (
    isset($_SESSION['loggedIn']) &&
    isset($_SESSION['userId']) &&
    $_SESSION['accountType'] === "User"
) {

	//Check if the user is in the Attendance db and set that value to isRegistered
    $checkStmt = $conn->prepare(
        "SELECT * FROM Attendance
         WHERE eveId = ?
         AND memId = ?"
    );
    $checkStmt->bind_param(
        "ii",
        $eventId,
        $_SESSION['userId']
    );
    $checkStmt->execute();
    $isRegistered =
        $checkStmt->get_result()->num_rows > 0;

    $checkStmt->close();
}

?>

<!DOCTYPE html>
<html lang="en">

    <head>

        <meta charset="UTF-8">
        <meta name="viewport"
            content="width=device-width, initial-scale=1.0">

        <title>
            <?= htmlspecialchars($event['eventName']) ?>
        </title>

        <link rel="stylesheet" href="./style.css">

        <style>

            body {
                margin: 0;
                background: #f8faf8;
                font-family: "Segoe UI", Arial, sans-serif;
            }

            .eventContainer {
                max-width: 1200px;
                margin: 40px auto;
                padding: 0 20px;
            }

            .eventCard {
                background: white;
                border-radius: 24px;
                overflow: hidden;
                box-shadow: 0 15px 40px rgba(0,0,0,.08);
            }

            .heroImage {
                height: 350px;
                width: 100%;
                object-fit: cover;
                display: block;
            }

            .eventContent {
                padding: 40px;
            }

            .eventType {
                display: inline-block;
                background: #e8f5e9;
                color: #28a745;
                padding: 8px 16px;
                border-radius: 30px;
                font-weight: bold;
                margin-bottom: 20px;
            }

            .eventTitle {
                font-size: 2.5rem;
                color: #2c3e50;
                margin-bottom: 20px;
            }

            .eventMeta {
                display: flex;
                flex-wrap: wrap;
                gap: 25px;
                margin-bottom: 30px;
                color: #555;
                font-weight: 600;
            }

            .eventDescription {
                line-height: 1.8;
                color: #555;
                font-size: 1.05rem;
                margin-bottom: 40px;
            }

            .detailsGrid {
                display: grid;
                grid-template-columns: repeat(auto-fit,minmax(250px,1fr));
                gap: 20px;
                margin-bottom: 40px;
            }

            .detailCard {
                background: #fafafa;
                border-radius: 16px;
                padding: 20px;
                border: 1px solid #eee;
            }

            .detailCard h3 {
                color: #2c3e50;
                margin-top: 0;
            }

            .signupSection {
                background: #f8f9fa;
                padding: 30px;
                border-radius: 20px;
                text-align: center;
                margin-bottom: 40px;
            }

            .signupProgress {
                width: 100%;
                height: 12px;
                background: #e9ecef;
                border-radius: 20px;
                overflow: hidden;
                margin: 20px 0;
            }

            .signupProgressBar {
                height: 100%;
                background: linear-gradient(
                    90deg,
                    #28a745,
                    #34d058
                );
            }

            .registerButton {
                display: inline-block;
                padding: 14px 28px;
                border: none;
                border-radius: 12px;
                background: #28a745;
                color: white;
                text-decoration: none;
                font-size: 1rem;
                font-weight: bold;
                cursor: pointer;
                transition: .3s;
            }

            .registerButton:hover {
                background: #218838;
            }

            .registeredButton {
                display: inline-block;
                padding: 14px 28px;
                border-radius: 12px;
                background: #d4edda;
                color: #155724;
                font-weight: bold;
            }

            .orgMessage {
                color: #666;
                font-weight: 600;
            }

            .mapSection {
                background: #fafafa;
                border-radius: 20px;
                padding: 30px;
                margin-top: 20px;
            }

            .mapPlaceholder {
                height: 400px;
                border-radius: 16px;
                border: 2px dashed #ccc;
                display: flex;
                justify-content: center;
                align-items: center;
                background: white;
                color: #666;
                font-size: 1.1rem;
            }
            .unregisterButton {
                padding: 14px 28px;
                border: none;
                border-radius: 12px;
                background: #dc3545;
                color: white;
                font-weight: bold;
                cursor: pointer;
                transition: .3s;
            }

            .unregisterButton:hover {
                background: #c82333;
            }

        </style>

    </head>

    <body>

        <?php include "header.php"; include "hero.php"; ?>

		<!-- If registered is set, display an alert -->
        <?php if (isset($_GET['registered'])): ?>
            <script>
                alert("Successfully registered for this event!");
            </script>
        <?php endif; ?>

		<!-- If unregistered is set, display an alert -->
        <?php if (isset($_GET['unregistered'])): ?>
            <script>
                alert("You have been removed from this event.");
            </script>
        <?php endif; ?>

		<!-- If alreadyregistered is set, display an alert (protection from manual url changes) -->
		<?php if (isset($_GET['alreadyregistered'])): ?> 
			<script> 
				alert("You are already registered for this event."); 
			</script> 
		<?php endif; ?>

		<!-- If notregistered is set, display an alert (protection from manual url changes) -->
		<?php if (isset($_GET['notregistered'])): ?> 
			<script> 
				alert("You were not registered for this event."); 
			</script> 
		<?php endif; ?>

        <div class="eventContainer">

            <div class="eventCard">

                <img
                    src="images/fundraiser.png"
                    class="heroImage"
                    alt="Event Image"
                >

                <div class="eventContent">

                    <span class="eventType">
                        <?= htmlspecialchars($event['type']) ?>
                    </span>

                    <h1 class="eventTitle">
                        <?= htmlspecialchars($event['eventName']) ?>
                    </h1>

                    <div class="eventMeta">
                        <span>
                            📅 <?= htmlspecialchars($event['date']) ?>
                        </span>

                        <span>
                            ⏰ <?= htmlspecialchars($event['time']) ?>
                        </span>

                        <span>
                            👥 <?= $event['signedUp'] ?>
                            / <?= $event['needed'] ?>
                            Registered
                        </span>
                    </div>

                    <div class="eventDescription">
                        <?= nl2br(htmlspecialchars($event['description'])) ?>
                    </div>

                    <div class="detailsGrid">

                        <div class="detailCard">
                            <h3>Date</h3>
                            <p><?= htmlspecialchars($event['date']) ?></p>
                        </div>

                        <div class="detailCard">
                            <h3>Time</h3>
                            <p><?= htmlspecialchars($event['time']) ?></p>
                        </div>

                        <div class="detailCard">
                            <h3>Category</h3>
                            <p><?= htmlspecialchars($event['type']) ?></p>
                        </div>

                        <div class="detailCard">
                            <h3>Spots Remaining</h3>
                            <p>
								<!-- Signed up cant be negative -->
                                <?= max(
                                    0,
                                    $event['needed'] - $event['signedUp']
                                ) ?>
                            </p>
                        </div>

                    </div>

                    <div class="signupSection">

                        <h2>Registration</h2>

                        <p>
                            <?= $event['signedUp'] ?>
                            of
                            <?= $event['needed'] ?>
                            spots filled
                        </p>

                        <div class="signupProgress">
                            <div
                                class="signupProgressBar"
                                style="width:
                                <?= min(
                                    (
                                    $event['needed'] > 0
                                    ? ($event['signedUp']
                                        / $event['needed']) * 100
                                    : 0
                                    ),
                                    100
                                ) ?>%">
								<!-- ^ Gates progress bar at 100 fill -->
                            </div>
                        </div>

						<!-- If user isn't logged in, change the register button -->
                        <?php if (!isset($_SESSION['loggedIn'])): ?>

                            <a
                                href="login.php"
                                class="registerButton"
                            >
                                Login To Register
                            </a>

						<!-- If the user is an organization, they can't register -->
                        <?php elseif ($_SESSION['accountType'] === 'Organization'): ?>

                            <p class="orgMessage">
                                Organizations cannot register for events.
                            </p>

						<!-- If the user is already registered, indicate that -->
                        <?php elseif ($isRegistered): ?>

                            <div class="registeredButton">
                                ✓ You Are Registered
                            </div>

                            <form
                                action="unregisterForEvent.php"
                                method="post"
                                style="margin-top:15px;"
                            >

                                <input
                                    type="hidden"
                                    name="eventId"
                                    value="<?= $eventId ?>"
                                >

                                <button
                                    type="submit"
                                    class="unregisterButton"
                                >
                                    Unregister
                                </button>

                            </form>

						<!-- Else, (user is not registered) do this -->
                        <?php else: ?>

                            <form
                                action="registerForEvent.php"
                                method="post"
                            >

                                <input
                                    type="hidden"
                                    name="eventId"
                                    value="<?= $eventId ?>"
                                >

                                <button
                                    class="registerButton"
                                    type="submit"
                                >
                                    Register For Event
                                </button>

                            </form>

                        <?php endif; ?>

                    </div>

                    <div class="mapSection">

                        <h2>Event Location</h2>
							<?php
							    $envPath = dirname(__DIR__, 3) . '/.env';
							    $env = parse_ini_file($envPath);
							
							    $googleMapsUrl = $env['MAP_API'];
							
							    // Retrieve the API key from existing Google Maps URL
							    $mapParams = [];
							    parse_str(parse_url($googleMapsUrl, PHP_URL_QUERY), $mapParams);
							    $apiKey = $mapParams['key'] ?? '';
							
							    // Get the event address
							    $eventAddress = $event['address'];

							    // Default coordinates if geocoding fails
							    $latitude = 37.5504;
							    $longitude = -122.3293;
							
							    // Convert address into coordinates using Geocoding API v4
							    if (!empty($apiKey) && !empty($eventAddress)) {
							
							        $geocodeUrl =
							            'https://geocode.googleapis.com/v4/geocode/address/'
							            . rawurlencode($eventAddress);
							
							        $ch = curl_init($geocodeUrl);
							        curl_setopt_array($ch, [
							            CURLOPT_RETURNTRANSFER => true,
							            CURLOPT_HTTPHEADER => [
							                'X-Goog-Api-Key: ' . $apiKey
							            ],
							            CURLOPT_TIMEOUT => 15
							        ]);
							
							        $response = curl_exec($ch);
							        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
							
							        if ($response === false) {
							            error_log('Geocoding cURL Error: ' . curl_error($ch));
							        }
							        curl_close($ch);
			
							        if ($httpCode === 200 && $response !== false) {
							
							            $data = json_decode($response, true);
										
							            if (!empty($data['results'][0]['location'])) {
							
							                $latitude =
							                    $data['results'][0]['location']['latitude'];
							
							                $longitude =
							                    $data['results'][0]['location']['longitude'];
							
							            } else {
							                error_log('No coordinates found for: ' . $eventAddress);
							            }
							        } else {
							            error_log('Geocoding API Error: ' . $response);
							        }
							    }
							
							    // Format coordinates for Google Maps
							    $mapCenter = $latitude . ', ' . $longitude;
							?>
							
							<!-- Load Google Maps -->
							<script
							    async
							    src="<?= htmlspecialchars($googleMapsUrl, ENT_QUOTES, 'UTF-8') ?>">
							</script>
							
							<div class="mapPlaceholder">
							    <gmp-map
							        id="map"
							        center="<?= htmlspecialchars($mapCenter, ENT_QUOTES, 'UTF-8') ?>"
							        zoom="15"
							        map-id="DEMO_MAP_ID">
							        <gmp-advanced-marker
							            position="<?= htmlspecialchars($mapCenter, ENT_QUOTES, 'UTF-8') ?>"
							            title="Event Location"></gmp-advanced-marker>
							    </gmp-map>
							</div>
                    </div>

                </div>

            </div>

        </div>

        <?php
        include "footer.php";
        ?>

    </body>
</html>
