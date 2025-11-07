<!DOCTYPE html>
<html>
<body>
<?php
$ts="3.5";
?>
 <div>Registration closes in <span id="time">05:00</span> minutes!</div>
</body>
<script>
  function startTimer(duration, display) {
    var timer = duration, minutes, seconds;
    setInterval(function () {
      minutes = parseInt(timer / 60, 10);
      seconds = parseInt(timer % 60, 10);

      minutes = minutes < 10 ? "0" + minutes : minutes;
      seconds = seconds < 10 ? "0" + seconds : seconds;

      display.textContent = minutes + ":" + seconds;

      if (--timer < 0) {
        timer = duration;
      }
    }, 1000);
  }

  window.onload = function () {
    var fiveMinutes = 60 * <?php echo $ts; ?>,
    display = document.querySelector('#time');
    startTimer(fiveMinutes, display);
  };

</script>
</html>