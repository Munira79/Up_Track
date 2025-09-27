<?php
// welcome.php (or splash.php)
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Welcome to UpTrack</title>

<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />

<style>
  /* Background with study-themed image + light overlay */
  body, html {
    height: 100%;
    margin: 0;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: 
      linear-gradient(rgba(255, 255, 255, 0.75), rgba(255, 255, 255, 0.75)),
      url('https://images.unsplash.com/photo-1486312338219-ce68d2c6f44d?auto=format&fit=crop&w=400&q=80') no-repeat center center fixed;
    background-size: cover;
    color: #333;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    align-items: center;
  }

  .container {
    flex-grow: 1;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    padding: 40px 20px;
    max-width: 700px;
    text-align: center;
    /* subtle drop shadow for better readability */
    text-shadow: 0 1px 2px rgba(255,255,255,0.8);
  }

  /* Remove CSS typing animation, keep styling */
  .speech {
    font-size: 1.5rem;
    font-weight: 600;
    margin-bottom: 40px;
    max-width: 600px;
    white-space: normal;
    overflow: visible;
    color: #444;
    text-shadow: none;
    /* removed width and animation */
  }

  /* Get started button */
  .btn-get-started {
    font-size: 1.3rem;
    padding: 12px 40px;
    font-weight: 600;
    border-radius: 50px;
    transition: background-color 0.3s ease, color 0.3s ease, box-shadow 0.3s ease;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    background-color: #0072ff;
    color: #fff;
    border: none;
  }

  .btn-get-started:hover, .btn-get-started:focus {
    background-color: #005bb5;
    box-shadow: 0 6px 20px rgba(0, 91, 181, 0.6);
  }

  /* Animated motivational image */
  .animated-img {
    width: 250px;
    height: 250px;
    margin-bottom: 40px;
    animation: float 3s ease-in-out infinite;
    border-radius: 15px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    object-fit: cover;
    filter: drop-shadow(0 4px 8px rgba(0,0,0,0.1));
  }

  @keyframes float {
    0%, 100% { transform: translateY(0) }
    50% { transform: translateY(-20px) }
  }

  /* Footer */
  footer {
    padding: 20px;
    font-size: 0.9rem;
    background: rgba(255,255,255,0.7);
    width: 100%;
    text-align: center;
    color: #333;
    user-select: none;
    box-shadow: inset 0 1px 3px rgba(0,0,0,0.1);
  }

  @media (max-width: 500px) {
    .speech {
      font-size: 1.2rem;
      max-width: 90vw;
      white-space: normal;
      overflow: visible;
      animation: none;
      color: #444;
    }
    .btn-get-started {
      font-size: 1.1rem;
      padding: 10px 30px;
    }
    .animated-img {
      width: 180px;
      height: 180px;
      margin-bottom: 30px;
    }
  }
</style>
</head>
<body>

  <div class="container">
    <img 
      src="https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=400&q=80" 
      alt="Motivational Reading" 
      class="animated-img" 
      loading="lazy"
    >

    <div class="speech" id="speech-text">
      <!-- Text will appear here via JS typing effect -->
    </div>

    <a href="index.php" class="btn btn-get-started">Get Started</a>
  </div>

  <footer>
    UpTrack © 2025 — Your personal skill & motivation tracker project.
  </footer>

  <script>
    const speechText = "Your journey to growth starts here. Believe in yourself and take the first step today!";
    const speechElem = document.getElementById('speech-text');
    let index = 0;

    function typeWriter() {
      if (index < speechText.length) {
        speechElem.textContent += speechText.charAt(index);
        index++;
        setTimeout(typeWriter, 50); // typing speed in ms
      }
    }
    typeWriter();
  </script>

</body>
</html>
