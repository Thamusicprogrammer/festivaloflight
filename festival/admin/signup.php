<?php
// admin/signup.php
require '../includes/db.php';
session_start();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (!$username || !$email || !$password) {
        $error = "All fields are required.";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ? OR email = ?");
        $stmt->execute([$username, $email]);
        $existing = $stmt->fetch();

        if ($existing) {
            $error = "Username or email already taken.";
        } else {
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO admins (username, email, password_hash) VALUES (?, ?, ?)");
            $stmt->execute([$username, $email, $passwordHash]);
            $success = "🎉 Registration successful! You can now <a href='login.php' class='underline text-blue-600'>login</a>.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en" class="transition-colors duration-300">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link rel="icon" href="../assets/logo.png">
  <title>Admin Signup | Christmas Joy</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = { darkMode: 'class' };
  </script>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" />
  <style>
    body {
      font-family: 'Inter', sans-serif;
      background-color: #e0e5ec;
    }
    .neu-card {
      background: #e0e5ec;
      border-radius: 20px;
      box-shadow: 8px 8px 16px #babecc, -8px -8px 16px #ffffff;
      padding: 2.5rem;
    }
    .neu-card.dark {
      background: #1f2937;
      box-shadow: 8px 8px 16px #111827, -8px -8px 16px #374151;
    }
    .neu-input-wrapper {
      position: relative;
    }
    .neu-input {
      width: 100%;
      padding: 1rem 1rem 0.5rem;
      background: #e0e5ec;
      border-radius: 12px;
      border: none;
      box-shadow: inset 6px 6px 12px #c5c9d4, inset -6px -6px 12px #ffffff;
      transition: box-shadow 0.3s ease;
    }
    .dark .neu-input {
      background: #1f2937;
      color: #f3f4f6;
      box-shadow: inset 4px 4px 10px #111827, inset -4px -4px 10px #374151;
    }
    .neu-input:focus {
      outline: none;
      box-shadow: inset 4px 4px 10px #babecc, inset -4px -4px 10px #ffffff;
    }
    .dark .neu-input:focus {
      box-shadow: inset 4px 4px 10px #111827, inset -4px -4px 10px #374151;
    }
    .floating-label {
      position: absolute;
      top: 1.2rem;
      left: 1rem;
      color: #6b7280;
      font-size: 0.875rem;
      pointer-events: none;
      transition: 0.2s ease all;
    }
    .neu-input:focus ~ .floating-label,
    .neu-input:not(:placeholder-shown) ~ .floating-label {
      top: 0.4rem;
      font-size: 0.75rem;
      color: #16a34a;
    }
    .dark .floating-label {
      color: #9ca3af;
    }
    .neu-button {
      background: #e0e5ec;
      color: #111827;
      border-radius: 12px;
      padding: 0.75rem;
      font-weight: 600;
      box-shadow: 6px 6px 12px #babecc, -6px -6px 12px #ffffff;
      transition: all 0.3s ease;
      cursor: pointer;
    }
    .neu-button:hover {
      box-shadow: inset 6px 6px 12px #babecc, inset -6px -6px 12px #ffffff;
    }
    .dark .neu-button {
      background: #1f2937;
      color: #f9fafb;
      box-shadow: 6px 6px 12px #111827, -6px -6px 12px #374151;
    }
    .dark .neu-button:hover {
      box-shadow: inset 6px 6px 12px #111827, inset -6px -6px 12px #374151;
    }
    .eye-icon {
      position: absolute;
      top: 50%;
      right: 1rem;
      transform: translateY(-50%);
      cursor: pointer;
      color: #6b7280;
    }
    .toggle-dark {
      position: absolute;
      top: 1.5rem;
      right: 1.5rem;
      background: none;
      border: none;
      cursor: pointer;
      font-size: 1.5rem;
      color: #4b5563;
    }
    .dark .toggle-dark {
      color: #d1d5db;
    }
    a {
      color: #16a34a;
      text-decoration: underline;
    }
  </style>
</head>
<body class="flex items-center justify-center min-h-screen px-4 transition-colors duration-300 bg-gray-100 dark:bg-gray-900 text-gray-900 dark:text-gray-100">

  <button id="darkToggle" class="toggle-dark" title="Toggle dark mode">🌙</button>

  <div class="neu-card dark:neu-card w-full max-w-md space-y-6">
    <div class="text-center">
      <img src="/assets/logo.png" alt="Christmas Joy Logo" class="h-12 mx-auto mb-3" onerror="this.style.display='none'" />
      <h1 class="text-2xl font-semibold text-red-700 dark:text-green-400">Christmas Joy Admin Signup</h1>
      <p class="text-sm text-gray-500 dark:text-gray-400">Create your admin account to manage child gifts</p>
    </div>

    <?php if ($error): ?>
      <div class="bg-red-100 text-red-700 px-4 py-2 rounded-md text-sm">
        <?= htmlspecialchars($error) ?>
      </div>
    <?php endif; ?>

    <?php if ($success): ?>
      <div class="bg-green-100 text-green-700 px-4 py-2 rounded-md text-sm">
        <?= $success ?>
      </div>
    <?php endif; ?>

    <form method="POST" class="space-y-6">
      <div class="neu-input-wrapper">
        <input type="text" name="username" id="username" placeholder=" " required class="neu-input" />
        <label for="username" class="floating-label">Username</label>
      </div>

      <div class="neu-input-wrapper">
        <input type="email" name="email" id="email" placeholder=" " required class="neu-input" />
        <label for="email" class="floating-label">Email</label>
      </div>

      <div class="neu-input-wrapper relative">
        <input type="password" name="password" id="password" placeholder=" " required class="neu-input pr-10" />
        <label for="password" class="floating-label">Password</label>
        <svg id="togglePassword" class="eye-icon w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
          <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5s8.268 2.943 9.542 7c-1.274 4.057-5.065 7-9.542 7s-8.268-2.943-9.542-7z" />
        </svg>
      </div>

      <button type="submit" class="neu-button w-full">🎅 Sign Up</button>
    </form>

    <p class="text-xs text-center text-gray-400 dark:text-gray-500">
      &copy; <?= date('Y') ?> Christmas Joy. Made with ❤️ for every child.
    </p>
  </div>

  <script>
    // Password toggle
    document.getElementById('togglePassword').addEventListener('click', function () {
      const password = document.getElementById('password');
      password.type = password.type === 'password' ? 'text' : 'password';
    });

    // Dark mode toggle
    const toggle = document.getElementById('darkToggle');
    const html = document.documentElement;

    if (localStorage.getItem('theme') === 'dark') {
      html.classList.add('dark');
    }

    toggle.addEventListener('click', () => {
      html.classList.toggle('dark');
      const isDark = html.classList.contains('dark');
      localStorage.setItem('theme', isDark ? 'dark' : 'light');
      toggle.textContent = isDark ? '☀️' : '🌙';
    });

    toggle.textContent = html.classList.contains('dark') ? '☀️' : '🌙';
  </script>
</body>
</html>
