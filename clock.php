<?php
date_default_timezone_set("Asia/Kolkata");
$time = date("H:i:s");
?>
<!DOCTYPE html>
<html>
<head>
  <title>PHP Clock</title>
</head>
<body>
  <h2>PHP Digital Clock</h2>
  <div id="clock"><?php echo $time; ?></div>

  <script>
    function updateClock() {
      let now = new Date();
      document.getElementById("clock").innerHTML = 
        now.toLocaleTimeString();
    }
    setInterval(updateClock, 1000); 
  </script>
</body>
</html>