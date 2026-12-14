<?php require_once "session.php";?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <title>Add Event</title>

    <style>
      .container {
        width: 90%;
        max-width: 900px;
        margin: 40px auto;
      }
      .page-title {
        text-align: center;
        color: #145a3b;
        margin-bottom: 30px;
      }
      .event-card {
        background: white;
        border-radius: 20px;
        padding: 35px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
      }
      .form-section {
        margin-bottom: 35px;
        padding: 20px;
        background: #fafafa;
        border-radius: 15px;
        border: 1px solid #ececec;
      }
      .form-section h3 {
        color: #23a66d;
        margin-bottom: 20px;
        border-bottom: 2px solid #e8e8e8;
        padding-bottom: 10px;
      }
      .form-group {
        margin-bottom: 20px;
      }
      label {
        display: block;
        margin-bottom: 8px;
        font-weight: bold;
        color: #444;
      }
      input,
      select,
      textarea {
        width: 100%;
        padding: 12px;
        border: 1px solid #ddd;
        border-radius: 10px;
        font-size: 15px;
      }
      input:focus,
      select:focus,
      textarea:focus {
        border-color: #23a66d;
        outline: none;
        box-shadow: 0 0 5px rgba(35, 166, 109, 0.3);
      }
      textarea {
        resize: vertical;
        min-height: 120px;
      }
      .row {
        display: flex;
        gap: 20px;
      }

      .row .form-group {
        flex: 1;
      }
      /* BUTTONS */
      .button-row {
        display: flex;
        justify-content: flex-end;
        gap: 15px;
        margin-top: 20px;
      }
      .cancel-btn {
        background: #e5e5e5;
        border: none;
        padding: 12px 25px;
        border-radius: 10px;
        cursor: pointer;
        font-size: 15px;
      }
      .submit-btn {
        background: #23a66d;
        color: white;
        border: none;
        padding: 12px 25px;
        border-radius: 10px;
        cursor: pointer;
        font-size: 15px;
        font-weight: bold;
      }
      .submit-btn:hover {
        background: #1b8859;
      }
      /* PREVIEW CARD */
      .preview {
        margin-top: 25px;
        background: #f7faf8;
        border-left: 5px solid #23a66d;
        padding: 20px;
        border-radius: 10px;
      }
      .preview h4 {
        color: #23a66d;
        margin-bottom: 10px;
      }
      .preview p {
        margin: 5px 0;
      }
    </style>
  </head>
  <body>
    <?php include 'header.php'; include 'hero.php'; ?>

    <div class="container">
      <h1 class="page-title">Create New Event</h1>

      <div class="event-card">
        <form action="processEvent.php" method="POST">
          <div class="form-section">
            <h3>📋 Event Details</h3>

            <div class="form-group">
              <label>Event Title</label>
              <input
                type="text"
                name="title"
                placeholder="Enter event title"
                required
              />
            </div>

            <div class="form-group">
              <label>Event Type</label>

              <select name="type" required>
                <option value="">Select Event Type</option>
                <option value="Fundraiser">💰 Fundraiser</option>
                <option value="Clothing Drive">👕 Clothing Drive</option>
                <option value="Mutual Exchange">🤝 Mutual Exchange</option>
                <option value="Nature Activism">🌱 Nature Activism</option>
                <option value="Volunteering">🙋 Volunteering</option>
                <option value="Misc">📌 Misc</option>
              </select>
            </div>

            <div class="form-group">
              <label>Description</label>

              <textarea
                name="description"
                placeholder="Describe the purpose of the event..."
                required
              ></textarea>
            </div>
          </div>

          <div class="form-section">
            <h3>📅 Event Schedule</h3>

            <div class="row">
              <div class="form-group">
                <label>Date</label>
                <input type="date" name="date" required />
              </div>

              <div class="form-group">
                <label>Time</label>
                <input type="time" name="time" required />
              </div>
            </div>
          </div>
          <div class="form-section">
            <h3>📍 Event Location</h3>

            <div class="form-group">
              <label>Venue Name</label>
              <input
                type="text"
                name="venue"
                placeholder="Community Center, Library, Park, etc."
                required
              />
            </div>

            <div class="form-group">
              <label>Street Address</label>
              <input
                type="text"
                name="streetAddress"
                placeholder="123 Main Street"
                required
              />
            </div>

            <div class="row">
              <div class="form-group">
                <label>City</label>
                <input type="text" name="city" placeholder="Boston" required />
              </div>

              <div class="form-group">
                <label>State</label>
                <input
                  type="text"
                  name="state"
                  placeholder="MA"
                  maxlength="2"
                  required
                />
              </div>

              <div class="form-group">
                <label>ZIP Code</label>
                <input
                  type="text"
                  name="zipCode"
                  placeholder="02108"
                  maxlength="5"
                  pattern="[0-9]{5}"
                  title="ZIP code must be exactly 5 digits"
                  required
                />
              </div>
            </div>
          </div>
          <div class="form-section">
            <h3>👥 Participation</h3>

            <div class="form-group">
              <label>Required Signups</label>

              <input
                type="number"
                name="requiredSignups"
                min="1"
                placeholder="Number of participants needed"
                required
              />
            </div>
          </div>

          <div class="preview">
            <h4>Event Information</h4>

            <p>✅ Current Signups will automatically start at 0.</p>
            <p>
              ✅ Event will appear on the Events page immediately after
              submission.
            </p>
            <p>✅ Community members can begin registering once posted.</p>
          </div>

          <div class="button-row">
            <button type="reset" class="cancel-btn">Clear</button>

            <button type="submit" class="submit-btn">Create Event</button>
          </div>
        </form>
      </div>
    </div>
  </body>
</html>
