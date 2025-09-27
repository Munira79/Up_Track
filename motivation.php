<?php
$quotes = [
    "Don't watch the clock; do what it does. Keep going.",
    "Push yourself, because no one else is going to do it for you.",
    "Believe you can and you're halfway there.",
    "Hard work beats talent when talent doesn't work hard.",
    "The secret of getting ahead is getting started.",
    "Dream big. Start small. Act now.",
    "Success doesn't come from what you do occasionally. It comes from what you do consistently.",
    "Stay positive, work hard, and make it happen."
];
$quote = $quotes[array_rand($quotes)];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>UpTrack - Motivation</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />

    <style>
        body {
            background: url('https://images.unsplash.com/photo-1506784983877-45594efa4cbe') no-repeat center center fixed;
            background-size: cover;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            padding: 20px;
            padding-bottom: 60px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .motivation-card {
            background-color: rgba(255, 255, 255, 0.95);
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 0 20px rgba(0,0,0,0.2);
            max-width: 700px;
            width: 100%;
            text-align: center;
            margin-bottom: 30px;
        }

        .quote {
            font-size: 1.4rem;
            font-weight: 500;
            font-style: italic;
            margin: 20px 0;
        }

        .btn-group a, .btn-group button {
            margin: 5px;
        }

        /* Timer */
        #timer {
            font-size: 2rem;
            font-weight: bold;
            margin: 15px 0 30px;
        }

        /* Books List */
        #books-list {
            margin-top: 15px;
            text-align: left;
            display: none;
        }

        /* Gallery */
        .gallery {
            display: grid;
            grid-template-columns: repeat(auto-fit,minmax(180px,1fr));
            gap: 15px;
            margin-top: 20px;
        }

        .gallery-item {
            position: relative;
            overflow: hidden;
            border-radius: 12px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.15);
            cursor: pointer;
            transition: transform 0.3s ease;
            background-color: #fff;
        }

        .gallery-item:hover {
            transform: scale(1.05);
            z-index: 2;
        }

        .gallery-item img {
            width: 100%;
            height: 140px;
            object-fit: cover;
            display: block;
            border-radius: 12px;
        }

        .caption {
            position: absolute;
            bottom: 0;
            background: rgba(0,0,0,0.6);
            color: #fff;
            width: 100%;
            padding: 8px 10px;
            font-size: 0.9rem;
            font-weight: 600;
            border-bottom-left-radius: 12px;
            border-bottom-right-radius: 12px;
            text-align: center;
        }
    </style>
</head>
<body>

    <div class="motivation-card">
        <h2 class="mb-4">💡 Daily Motivation</h2>

        <p class="quote">"<?= htmlspecialchars($quote) ?>"</p>

        <!-- Pomodoro Timer -->
        <div id="timer">25:00</div>
        <div>
            <button id="start-timer" class="btn btn-success">▶️ Start</button>
            <button id="pause-timer" class="btn btn-warning" disabled>⏸ Pause</button>
            <button id="reset-timer" class="btn btn-danger">🔄 Reset</button>
        </div>

        <!-- Books Button -->
        <div class="mt-4">
            <button id="toggle-books" class="btn btn-info">📚 Show Motivational Books</button>
            <div id="books-list" class="mt-3">
                <ul>
                    <li><a href="https://www.pdfdrive.com/the-power-of-positive-thinking-e19534420.html" target="_blank" rel="noopener noreferrer">The Power of Positive Thinking - Norman Vincent Peale</a></li>
                    <li><a href="https://www.pdfdrive.com/think-and-grow-rich-e19526231.html" target="_blank" rel="noopener noreferrer">Think and Grow Rich - Napoleon Hill</a></li>
                    <li><a href="https://www.pdfdrive.com/awaken-the-giant-within-e19479458.html" target="_blank" rel="noopener noreferrer">Awaken the Giant Within - Tony Robbins</a></li>
                    <li><a href="https://www.pdfdrive.com/you-are-a-badass-e19529553.html" target="_blank" rel="noopener noreferrer">You Are a Badass - Jen Sincero</a></li>
                </ul>
            </div>
        </div>

        <!-- Motivational Image Gallery -->
        <div class="gallery mt-4" id="gallery">
            <div class="gallery-item">
                <img src="https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=400&q=80" alt="Motivational 1" />
                <div class="caption">"Dream big. Start small. Act now."</div>
            </div>
            <div class="gallery-item">
                <img src="https://images.unsplash.com/photo-1517694712202-14dd9538aa97?auto=format&fit=crop&w=400&q=80" alt="Motivational 2" />
                <div class="caption">"Believe you can and you're halfway there."</div>
            </div>
            <div class="gallery-item">
                <img src="https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=400&q=80" alt="Motivational 3" />
                <div class="caption">"Hard work beats talent when talent doesn’t work hard."</div>
            </div>
            <div class="gallery-item">
                <img src="https://images.unsplash.com/photo-1504384308090-c894fdcc538d?auto=format&fit=crop&w=400&q=80" alt="Motivational 4" />
                <div class="caption">"Success doesn’t come from what you do occasionally."</div>
            </div>
            <div class="gallery-item">
                <img src="https://images.unsplash.com/photo-1494526585095-c41746248156?auto=format&fit=crop&w=400&q=80" alt="Motivational 5" />
                <div class="caption">"Stay positive, work hard, and make it happen."</div>
            </div>
        </div>

        <div class="btn-group mt-4">
            <a href="motivation.php" class="btn btn-primary">🔁 Get Another Quote</a>
            <a href="dashboard.php" class="btn btn-secondary">⬅️ Back to Dashboard</a>
        </div>
    </div>

    <script>
        // Pomodoro Timer logic
        let timer;
        let timerRunning = false;
        let timeLeft = 25 * 60; // 25 minutes in seconds

        const timerElement = document.getElementById('timer');
        const startBtn = document.getElementById('start-timer');
        const pauseBtn = document.getElementById('pause-timer');
        const resetBtn = document.getElementById('reset-timer');

        function updateTimerDisplay() {
            let minutes = Math.floor(timeLeft / 60);
            let seconds = timeLeft % 60;
            timerElement.textContent = `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
        }

        function timerTick() {
            if (timeLeft > 0) {
                timeLeft--;
                updateTimerDisplay();
            } else {
                clearInterval(timer);
                alert("⏰ Time's up! Take a break or start another session.");
                timerRunning = false;
                startBtn.disabled = false;
                pauseBtn.disabled = true;
            }
        }

        startBtn.addEventListener('click', () => {
            if (!timerRunning) {
                timer = setInterval(timerTick, 1000);
                timerRunning = true;
                startBtn.disabled = true;
                pauseBtn.disabled = false;
            }
        });

        pauseBtn.addEventListener('click', () => {
            if (timerRunning) {
                clearInterval(timer);
                timerRunning = false;
                startBtn.disabled = false;
                pauseBtn.disabled = true;
            }
        });

        resetBtn.addEventListener('click', () => {
            clearInterval(timer);
            timerRunning = false;
            timeLeft = 25 * 60;
            updateTimerDisplay();
            startBtn.disabled = false;
            pauseBtn.disabled = true;
        });

        // Books list toggle
        const booksBtn = document.getElementById('toggle-books');
        const booksList = document.getElementById('books-list');
        booksBtn.addEventListener('click', () => {
            if (booksList.style.display === 'none' || booksList.style.display === '') {
                booksList.style.display = 'block';
                booksBtn.textContent = "📚 Hide Motivational Books";
            } else {
                booksList.style.display = 'none';
                booksBtn.textContent = "📚 Show Motivational Books";
            }
        });

        // Initialize timer display
        updateTimerDisplay();
    </script>

</body>
</html>
