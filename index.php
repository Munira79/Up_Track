<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>UpTrack - Home</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />

    <style>
        body {
            background: url('https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?auto=format&fit=crop&w=1400&q=80') no-repeat center center fixed;
            background-size: cover;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            transition: background-color 0.3s ease, color 0.3s ease;
            color: #222;
        }

        .overlay {
            background-color: rgba(255, 255, 255, 0.95);
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.15);
            text-align: center;
            max-width: 600px;
            width: 90%;
            transition: background-color 0.3s ease, color 0.3s ease;
            color: #222;
        }

        .btn {
            margin: 5px;
        }

        /* Typing animation on heading */
        .typing-text {
            font-size: 2.8rem;
            font-weight: 700;
            white-space: nowrap;
            overflow: hidden;
            border-right: 4px solid #222;
            width: 0;
            animation: typing 3s steps(20, end) forwards, blink-caret 0.75s step-end 3 alternate;
            /* blink-caret runs only 3 times to stop blinking */
        }

        /* After animation ends, remove border */
        .typing-text.finished {
            border-right: none;
            width: auto;
        }

        @keyframes typing {
            from { width: 0 }
            to { width: 20ch; }
        }

        @keyframes blink-caret {
            0%, 100% { border-color: transparent; }
            50% { border-color: #222; }
        }

        /* Dark mode styles */
        body.bg-dark {
            background-color: #121212 !important;
            background-image: none !important;
            color: #ddd;
        }

        .overlay.bg-dark {
            background-color: rgba(30, 30, 30, 0.95);
            color: #ddd;
            box-shadow: 0 0 20px rgba(255, 255, 255, 0.1);
        }

        .overlay.bg-dark a.btn {
            color: #ddd;
            border-color: #ddd;
        }

        .overlay.bg-dark a.btn:hover {
            background-color: #444;
            color: #fff;
        }
    </style>
</head>
<body>

    <button onclick="toggleDark()" class="btn btn-dark position-absolute top-0 end-0 m-3">🌓 Toggle Dark Mode</button>

    <div class="overlay">
        <h1 class="typing-text" id="typing-text">Welcome to UpTrack 🚀</h1>

        <p class="lead">
            Your personal companion to monitor skills, organize exam preparations, and boost motivation.  
            Stay focused, stay inspired, and keep progressing with UpTrack.
        </p>

        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="dashboard.php" class="btn btn-success">Go to Dashboard</a>
            <a href="logout.php" class="btn btn-danger">Logout</a>
        <?php else: ?>
            <a href="register.php" class="btn btn-primary">Register</a>
            <a href="login.php" class="btn btn-secondary">Login</a>
        <?php endif; ?>
    </div>

    <script>
        // Remove blinking caret and fix width after animation ends
        const typingText = document.getElementById('typing-text');
        typingText.addEventListener('animationend', () => {
            typingText.classList.add('finished');
        });

        // Dark mode toggle
        function toggleDark() {
            document.body.classList.toggle("bg-dark");
            document.body.classList.toggle("text-light");
            const overlay = document.querySelector('.overlay');
            if (overlay) {
                overlay.classList.toggle("bg-dark");
                overlay.classList.toggle("text-light");
            }
        }
    </script>
</body>
</html>
