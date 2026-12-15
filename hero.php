
    <style>
      body {
        margin: 0;
      }
        .tag1 {
				font-size: 42px;
				color: #a9e5c2;
				font-weight: bold;
				text-align: center;
			}
			.tag2 {
				text-align: left;
				padding-left: 40px;
			}
      .heroImg {
        width: 100%;
        height: 200px;
        display: block;
        object-fit: cover;
        object-position: center;
      }
      .overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.5);
      }
      .tagline {
            position: absolute;
            top: 30%;
            left: 18%;
            color: white;
            max-width: 350px;
            font-size: 22px;
            text-align: center;
        }
      .imageContainer {
        display: flex;
        position: relative;
        width: 100%;
      }
    </style>

    <!-- Hero Section -->
    <div class="imageContainer">
      <img src="images/back1.jpg" alt="Service Image" class="heroImg" />
      <div class="overlay"></div>
      <div class="tagline">
        <div class="tag1">To serve, To save</div> 
		<div class="tag2">Supporting the Greater Boston Community Through Service </div>
      </div>
    </div>

