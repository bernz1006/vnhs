<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<style>
* {box-sizing: border-box;}
body {font-family: Verdana, sans-serif;}
.mySlides {display: none;}
img {vertical-align: middle;}

/* Slideshow container */
.slideshow-container {
  max-width: 1000px;
  position: relative;
  margin: auto;
}

/* Number text (1/3 etc) */
.numbertext {
  color: #f2f2f2;
  font-size: 12px;
  padding: 8px 12px;
  position: absolute;
  top: 0;
}

/* Caption text */
.text {
  color: #f2f2f2;
  font-size: 15px;
  padding: 8px 12px;
  position: absolute;
  top: 0; /* Place the text at the top */
  left: 0; /* Align the text to the left */
  width: 100%;
  text-align: center;
}

/* Fading animation */
.fade {
  animation-name: fade;
  animation-duration: 5s; /* Change duration to 5 seconds */
}

@keyframes fade {
  from {opacity: .4} 
  to {opacity: 1}
}

/* The dots/bullets/indicators */
.dot {
  height: 15px;
  width: 15px;
  margin: 0 2px;
  background-color: #bbb;
  border-radius: 50%;
  display: inline-block;
  transition: background-color 0.6s ease;
}

.active {
  background-color: #717171;
}

/* On smaller screens, decrease text size */
@media only screen and (max-width: 300px) {
  .text {font-size: 11px}
}
header.masthead::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.5);
    z-index: 1;
}

</style>
</head>
<body>

<header class="masthead" style="height:30em;">
    <div class="container mt-3 pt-2">
        <?php
        $event = $conn->query("SELECT e.*,v.venue FROM events e INNER JOIN venue v ON v.id=e.venue_id WHERE DATE(e.schedule) > CURDATE() ORDER BY e.schedule ASC");
        
        if($event->num_rows > 0): // Check if there are upcoming events
        ?>
            <h4 class="text-center text-white">Upcoming Events</h4>
            <hr class="divider">
            <div class="slideshow-container">
                <?php
                $count = 1;
                while($row = $event->fetch_assoc()):
                    $trans = get_html_translation_table(HTML_ENTITIES, ENT_QUOTES);
                    unset($trans["\""], $trans["<"], $trans[">"], $trans["<h2"]);
                    $desc = strtr(html_entity_decode($row['description']), $trans);
                    $desc = str_replace(array("<li>", "</li>"), array("", ","), $desc);
                ?>
                <div class="mySlides fade">
                    <div class="numbertext"><?php echo $count ?> / <?php echo $event->num_rows ?></div>
                    <img src="admin/assets/uploads/<?php echo($row['banner']) ?>" style="width:100%; height: 300px; border:5px solid;">
                    <h4 style="text-align:center; color: white;"><b class="filter-txt"><?php echo ucwords($row['event']) ?></b></h4>
                    <p style="text-align:center; color: white;"><b><i class="fa fa-calendar"></i> <?php echo date("F d, Y h:i A", strtotime($row['schedule'])) ?></b></p>
                    <button class="btn btn-primary read_more" style="display: block; margin: 0 auto;" data-id="<?php echo $row['id'] ?>">Read More</button>
                </div>
                <?php $count++; endwhile; ?>
            </div>
            <br>
            <div style="text-align:center">
                <?php for ($i = 1; $i <= $event->num_rows; $i++): ?>
                <span class="dot"></span> 
                <?php endfor; ?>
            </div>
            <div style="text-align:center">
                <button id="selectAllBtn" class="btn btn-success">Select All</button>
                <button id="backToSlideShowBtn" class="btn btn-success" style="display:none;">Back to Slideshow</button>
            </div>
        <?php else: ?>
            <p style="font-size: 30pt; text-align: center; color: white; padding-top:100px;">NO UPCOMING EVENTS</p>
        <?php endif; ?>
    </div>
</header>



<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
var slideIndex = 0;
var slideTimeout;

function showSlides() {
    let i;
    let slides = document.getElementsByClassName("mySlides");
    let dots = document.getElementsByClassName("dot");
    for (i = 0; i < slides.length; i++) {
        slides[i].style.display = "none";  
    }
    slideIndex++;
    if (slideIndex > slides.length) {slideIndex = 1}    
    for (i = 0; i < dots.length; i++) {
        dots[i].className = dots[i].className.replace(" active", "");
    }
    if (slideIndex <= slides.length) {
        slides[slideIndex-1].style.display = "block";  
        dots[slideIndex-1].className += " active";
    }
    if (slideIndex <= slides.length) {
        slideTimeout = setTimeout(showSlides, 5000); // Change image every 5 seconds
    }

    // Remove the fade class from all slides when selecting all
    if (slideIndex === slides.length) {
        for (i = 0; i < slides.length; i++) {
            slides[i].classList.remove("fade");
        }
    }
}

$(document).ready(function() {
    showSlides(); // Initial call to start the slideshow

    $('#selectAllBtn').click(function() {
    let slides = document.getElementsByClassName("mySlides");
    let dots = document.getElementsByClassName("dot");
    for (let i = 0; i < slides.length; i++) {
        slides[i].style.display = "block";
    }
    for (let i = 0; i < dots.length; i++) {
        dots[i].style.display = "none";
    }
    slideIndex = slides.length; // Update slideIndex to the last slide
    dots[slideIndex-1].className += " active"; // Update active dot
    clearTimeout(slideTimeout); // Stop the slideshow
    document.getElementById("backToSlideShowBtn").style.display = "block"; // Show the back to slideshow button
    $(this).hide(); // Hide the "Select All" button
});


  $('#backToSlideShowBtn').click(function() {
    let dots = document.getElementsByClassName("dot");
    for (let i = 0; i < dots.length; i++) {
        dots[i].style.display = "inline-block";
    }
    document.getElementById("selectAllBtn").style.display = "inline-block"; // Show the "Select All" button
    slideIndex = 0; // Reset slideIndex
    showSlides(); // Start the slideshow again
    document.getElementById("backToSlideShowBtn").style.display = "none"; // Hide the back to slideshow button
});


    $('.read_more').click(function() {
        location.href = "index.php?page=view_event&id=" + $(this).attr('data-id');
    });
});

</script>

</body>
</html>
