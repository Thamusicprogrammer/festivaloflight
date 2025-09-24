<?php
// admin/edit_child.php
require '../includes/db.php';

$id = (int)($_GET['id'] ?? 0);
if (!$id) {
    header("Location: dashboard.php");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM children WHERE id = ?");
$stmt->execute([$id]);
$child = $stmt->fetch();

if (!$child) {
    header("Location: dashboard.php");
    exit;
}

$errors = [];
$first_name = $child['first_name'];
$birth_date = $child['birth_date'];
$diagnosis = $child['diagnosis'];
$avatar_url = $child['avatar_url'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = trim($_POST['first_name']);
    $birth_date = $_POST['birth_date'] ?? '';
    $diagnosis = trim($_POST['diagnosis']);
    $avatar_url = trim($_POST['avatar_url']);

    if (!$first_name) $errors['first_name'] = 'First name is required.';
    if (!$diagnosis) $errors['diagnosis'] = 'Diagnosis is required.';
    if (!$birth_date) $errors['birth_date'] = 'Birth date is required.';

    if (empty($errors)) {
        $stmt = $pdo->prepare("UPDATE children SET first_name=?, diagnosis=?, birth_date=?, avatar_url=? WHERE id=?");
        $stmt->execute([$first_name, $diagnosis, $birth_date, $avatar_url, $id]);
        header("Location: dashboard.php?updated=1");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Edit Child - Admin</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap');
    body {
      font-family: 'Inter', sans-serif;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 2rem;
    }
  </style>
</head>
<body>

  <main class="bg-white rounded-2xl shadow-2xl max-w-lg w-full p-10 relative overflow-hidden">

    <!-- Header with icon -->
    <div class="flex items-center mb-8 space-x-4">
      <div class="bg-blue-600 rounded-full p-3 text-white">
        <!-- User icon SVG -->
        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M5.121 17.804A9 9 0 1117.803 5.122M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
        </svg>
      </div>
      <h1 class="text-3xl font-semibold text-gray-800">Edit Child</h1>
    </div>

    <?php if (!empty($errors)): ?>
      <div role="alert" class="mb-6 p-5 bg-red-100 text-red-700 rounded-lg border border-red-300">
        <ul class="list-disc list-inside space-y-1">
          <?php foreach ($errors as $error): ?>
            <li><?= htmlspecialchars($error) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <form method="POST" novalidate class="space-y-6">

      <div>
        <label for="first_name" class="block mb-2 font-semibold text-gray-700">
          First Name <span class="text-red-500">*</span>
        </label>
        <input
          id="first_name"
          name="first_name"
          type="text"
          value="<?= htmlspecialchars($first_name) ?>"
          placeholder="Enter first name"
          required
          aria-describedby="<?= isset($errors['first_name']) ? 'first_name_error' : '' ?>"
          class="w-full rounded-xl border border-gray-300 p-4 text-gray-900 placeholder-gray-400
                 focus:outline-none focus:ring-4 focus:ring-blue-500 focus:border-blue-500
                 <?= isset($errors['first_name']) ? 'border-red-500 ring-red-300' : '' ?>"
        />
        <?php if (isset($errors['first_name'])): ?>
          <p id="first_name_error" class="mt-2 text-sm text-red-600"><?= htmlspecialchars($errors['first_name']) ?></p>
        <?php endif; ?>
      </div>

      <div>
        <label for="diagnosis" class="block mb-2 font-semibold text-gray-700">
          Diagnosis <span class="text-red-500">*</span>
        </label>
        <input
          id="diagnosis"
          name="diagnosis"
          type="text"
          value="<?= htmlspecialchars($diagnosis) ?>"
          placeholder="Enter diagnosis"
          required
          aria-describedby="<?= isset($errors['diagnosis']) ? 'diagnosis_error' : '' ?>"
          class="w-full rounded-xl border border-gray-300 p-4 text-gray-900 placeholder-gray-400
                 focus:outline-none focus:ring-4 focus:ring-blue-500 focus:border-blue-500
                 <?= isset($errors['diagnosis']) ? 'border-red-500 ring-red-300' : '' ?>"
        />
        <?php if (isset($errors['diagnosis'])): ?>
          <p id="diagnosis_error" class="mt-2 text-sm text-red-600"><?= htmlspecialchars($errors['diagnosis']) ?></p>
        <?php endif; ?>
      </div>

      <div>
        <label for="birth_date" class="block mb-2 font-semibold text-gray-700">
          Birth Date <span class="text-red-500">*</span>
        </label>
        <input
          id="birth_date"
          name="birth_date"
          type="date"
          value="<?= htmlspecialchars($birth_date) ?>"
          required
          aria-describedby="<?= isset($errors['birth_date']) ? 'birth_date_error' : '' ?>"
          class="w-full rounded-xl border border-gray-300 p-4 text-gray-900
                 focus:outline-none focus:ring-4 focus:ring-blue-500 focus:border-blue-500
                 <?= isset($errors['birth_date']) ? 'border-red-500 ring-red-300' : '' ?>"
        />
        <?php if (isset($errors['birth_date'])): ?>
          <p id="birth_date_error" class="mt-2 text-sm text-red-600"><?= htmlspecialchars($errors['birth_date']) ?></p>
        <?php endif; ?>
      </div>

      <div>
        <label for="avatar_url" class="block mb-2 font-semibold text-gray-700">
          Avatar URL <span class="text-gray-400 text-sm">(optional)</span>
        </label>
        <input
          id="avatar_url"
          name="avatar_url"
          type="url"
          placeholder="https://example.com/avatar.jpg"
          value="<?= htmlspecialchars($avatar_url) ?>"
          aria-describedby="avatar_url_help"
          class="w-full rounded-xl border border-gray-300 p-4 text-gray-900 placeholder-gray-400
                 focus:outline-none focus:ring-4 focus:ring-blue-500 focus:border-blue-500"
        />
        <p id="avatar_url_help" class="mt-2 text-xs text-gray-500">Provide a full URL to an image (optional).</p>
      </div>

      <div class="flex justify-between items-center pt-2 border-t border-gray-200">
        <a href="dashboard.php" class="text-blue-600 font-semibold hover:underline transition focus:outline-none focus:ring-2 focus:ring-blue-400 rounded">
          ← Back to Dashboard
        </a>
        <button
          type="submit"
          class="bg-blue-600 text-white rounded-xl px-6 py-3 font-semibold shadow-lg hover:bg-blue-700 transition
                 focus:outline-none focus:ring-4 focus:ring-blue-400"
        >
          Update Child
        </button>
      </div>

    </form>
  </main>

</body>
</html>
