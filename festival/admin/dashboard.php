<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}
require '../includes/db.php';

// Pagination setup
$limit = 10;
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int) $_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Filters
$search = $_GET['search'] ?? '';
$statusFilter = $_GET['status'] ?? '';

// Build WHERE clause
$where = [];
$params = [];

if ($search !== '') {
    $where[] = "name LIKE :search";
    $params[':search'] = '%' . $search . '%';
}
if ($statusFilter === 'gifted') {
    $where[] = "gifted = 1";
} elseif ($statusFilter === 'not_gifted') {
    $where[] = "gifted = 0";
}
$whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

// Get total count
$countStmt = $pdo->prepare("SELECT COUNT(*) FROM children $whereSql");
$countStmt->execute($params);
$total = $countStmt->fetchColumn();
$totalPages = ceil($total / $limit);

// Get paginated children
$sql = "SELECT * FROM children $whereSql ORDER BY created_at DESC LIMIT :limit OFFSET :offset";
$stmt = $pdo->prepare($sql);
foreach ($params as $key => $val) {
    $stmt->bindValue($key, $val);
}
$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$children = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth" >
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Admin Dashboard – Christmas Joy</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"
        integrity="sha512-p1e7xTTkD6aBl7/YoEe7BjN4qD2XWv7kuHRO7N8Tw5Y6g4EZhU0zQiyv0yn6hOXjAyNa3JkDy+h19nup3zkeCQ=="
        crossorigin="anonymous"
        referrerpolicy="no-referrer" />
  <style>
    /* Festive snow animation */
    @keyframes snowFall {
      0% {
        transform: translateY(-10px);
        opacity: 1;
      }
      100% {
        transform: translateY(100vh);
        opacity: 0;
      }
    }

    .snowflake {
      position: fixed;
      top: -10px;
      color: #fff;
      font-size: 1rem;
      user-select: none;
      animation-name: snowFall;
      animation-timing-function: linear;
      animation-iteration-count: infinite;
      pointer-events: none;
      z-index: 9999;
    }

    /* Custom scrollbar for table */
    ::-webkit-scrollbar {
      height: 8px;
      width: 8px;
    }
    ::-webkit-scrollbar-track {
      background: #ffe6e6;
      border-radius: 8px;
    }
    ::-webkit-scrollbar-thumb {
      background-color: #ef4444;
      border-radius: 8px;
    }

    /* Header sparkle */
    .sparkle {
      position: absolute;
      border-radius: 50%;
      background: radial-gradient(circle at center, #fff, transparent);
      opacity: 0.7;
      pointer-events: none;
      animation: sparkleAnim 2s linear infinite;
    }
    @keyframes sparkleAnim {
      0%, 100% {
        opacity: 0.7;
        transform: scale(1);
      }
      50% {
        opacity: 0.2;
        transform: scale(0.8);
      }
    }
  </style>
</head>
<body class="bg-gradient-to-b from-red-50 via-white to-red-100 min-h-screen flex flex-col relative overflow-x-hidden text-gray-900 font-sans">

  <!-- Snowflakes -->
  <div id="snowflakes"></div>

  <!-- Top Info Bar -->
  <div class="bg-red-50 text-sm text-gray-700 border-b border-red-200">
    <div class="max-w-7xl mx-auto flex justify-between items-center px-4 py-2">
      <div class="flex items-center space-x-4">
        <span><i class="fas fa-envelope text-red-600 mr-1"></i> admin@christmasjoy.org</span>
      </div>
      <div class="space-x-3 hidden sm:flex">
        <a href="#" aria-label="Facebook" class="hover:text-red-600 transition" title="Facebook"><i class="fab fa-facebook-f"></i></a>
        <a href="#" aria-label="Twitter" class="hover:text-red-600 transition" title="Twitter"><i class="fab fa-twitter"></i></a>
        <a href="#" aria-label="Instagram" class="hover:text-red-600 transition" title="Instagram"><i class="fab fa-instagram"></i></a>
      </div>
    </div>
  </div>

  <!-- Main Header -->
  <header class="bg-white shadow sticky top-0 z-50 relative overflow-visible">
    <div class="max-w-7xl mx-auto flex justify-between items-center py-4 px-6 relative">
      <div class="text-2xl font-bold text-red-700 flex items-center space-x-2 relative">
        <img src="../assets/logo.png" alt="Christmas Joy Logo" class="w-10 h-10 rounded-full shadow-lg" />
        <span>Christmas Joy Admin</span>

        <!-- Sparkles -->
        <span class="sparkle" style="width:6px; height:6px; top:5px; left:50px; animation-delay: 0s;"></span>
        <span class="sparkle" style="width:4px; height:4px; top:15px; left:80px; animation-delay: 0.5s;"></span>
        <span class="sparkle" style="width:5px; height:5px; top:10px; left:70px; animation-delay: 1s;"></span>
      </div>
      <nav class="hidden md:flex space-x-6 font-medium text-sm text-gray-700" role="navigation" aria-label="Main navigation">
        <a href="dashboard.php" class="hover:text-red-600 transition focus:outline-none focus:ring-2 focus:ring-red-600 rounded">Dashboard</a>
        <a href="add_child.php" class="hover:text-red-600 transition focus:outline-none focus:ring-2 focus:ring-red-600 rounded">Add Child</a>
        <a href="../logout.php" class="text-red-600 hover:text-red-700 transition focus:outline-none focus:ring-2 focus:ring-red-600 rounded">Logout</a>
      </nav>
      <button id="mobileMenuBtn" class="md:hidden text-gray-600 hover:text-red-600 focus:outline-none" aria-label="Open menu" aria-expanded="false" aria-controls="mobileMenu">
        <i class="fas fa-bars text-xl"></i>
      </button>
    </div>
    <div id="mobileMenu" class="md:hidden bg-white shadow-inner px-6 py-4 hidden" role="menu">
      <a href="dashboard.php" class="block py-2 text-gray-700 hover:text-red-600 focus:outline-none focus:bg-red-100 rounded" role="menuitem">Dashboard</a>
      <a href="add_child.php" class="block py-2 text-gray-700 hover:text-red-600 focus:outline-none focus:bg-red-100 rounded" role="menuitem">Add Child</a>
      <a href="../logout.php" class="block py-2 text-red-600 hover:text-red-700 focus:outline-none focus:bg-red-100 rounded" role="menuitem">Logout</a>
    </div>
  </header>

  <script>
    const menuBtn = document.getElementById('mobileMenuBtn');
    const mobileMenu = document.getElementById('mobileMenu');
    menuBtn?.addEventListener('click', () => {
      const expanded = menuBtn.getAttribute('aria-expanded') === 'true' || false;
      menuBtn.setAttribute('aria-expanded', !expanded);
      mobileMenu.classList.toggle('hidden');
    });

    // Generate snowflakes dynamically
    const snowContainer = document.getElementById('snowflakes');
    const snowflakeCount = 50;
    for(let i = 0; i < snowflakeCount; i++) {
      const snowflake = document.createElement('div');
      snowflake.classList.add('snowflake');
      snowflake.style.left = Math.random() * 100 + 'vw';
      snowflake.style.fontSize = (Math.random() * 10 + 10) + 'px';
      snowflake.style.animationDuration = (Math.random() * 10 + 10) + 's';
      snowflake.style.animationDelay = (Math.random() * 10) + 's';
      snowflake.innerHTML = '&#10052;'; // snowflake symbol
      snowContainer.appendChild(snowflake);
    }
  </script>

  <!-- Main Content -->
  <main class="flex-grow container mx-auto py-10 px-4 max-w-7xl">
    <h1 class="text-4xl font-extrabold mb-8 text-gray-900 drop-shadow-md tracking-wide">🎄 Children Management</h1>

    <div class="flex flex-col md:flex-row md:justify-between md:items-center mb-6 gap-4">
      <a href="add_child.php" class="inline-block bg-red-600 text-white px-6 py-3 rounded-lg shadow-lg hover:bg-red-700 transition focus:outline-none focus:ring-4 focus:ring-red-400">+ Add New Child</a>
      <form method="GET" class="flex flex-col sm:flex-row gap-3 sm:items-center w-full md:w-auto">
        <input
          type="text"
          name="search"
          placeholder="Search by name..."
          value="<?= htmlspecialchars($search) ?>"
          class="border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-red-500 flex-grow"
          aria-label="Search children by name"
        />
        <select
          name="status"
          class="border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-red-500"
          aria-label="Filter by gift status"
        >
          <option value="" <?= $statusFilter === '' ? 'selected' : '' ?>>All Statuses</option>
          <option value="gifted" <?= $statusFilter === 'gifted' ? 'selected' : '' ?>>Gifted</option>
          <option value="not_gifted" <?= $statusFilter === 'not_gifted' ? 'selected' : '' ?>>Needs Gift</option>
        </select>
        <button
          type="submit"
          class="bg-red-600 text-white px-5 py-2 rounded-lg shadow-lg hover:bg-red-700 transition focus:outline-none focus:ring-4 focus:ring-red-400"
          aria-label="Filter children"
        >
          Filter
        </button>
      </form>
    </div>

    <div class="hidden md:block bg-white shadow-xl rounded-2xl overflow-x-auto border border-red-200">
      <table class="w-full min-w-[700px] border-collapse">
        <thead class="bg-red-100 text-red-700 font-semibold tracking-wide">
          <tr>
            <th class="p-4 text-left">Image</th>
            <th class="p-4 text-left">Name</th>
            <th class="p-4 text-left">Age</th>
            <th class="p-4 text-left">Gift</th>
            <th class="p-4 text-left">Status</th>
            <th class="p-4 text-left">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($children)): ?>
            <tr><td colspan="6" class="text-center py-12 text-gray-400 italic">No children found.</td></tr>
          <?php else: ?>
            <?php foreach ($children as $child): ?>
              <tr class="border-t border-red-200 hover:bg-red-50 transition">
                <td class="p-4">
                  <img src="<?= htmlspecialchars($child['image_url'] ?? 'https://via.placeholder.com/64?text=🎅') ?>" alt="Child image" class="w-16 h-16 rounded-xl object-cover shadow-sm border border-red-200" />
                </td>
                <td class="p-4 font-semibold"><?= htmlspecialchars($child['name']) ?></td>
                <td class="p-4"><?= htmlspecialchars($child['age']) ?> yrs</td>
                <td class="p-4 max-w-xs"><?= htmlspecialchars($child['gift']) ?></td>
                <td class="p-4">
                  <?php if ($child['gifted']): ?>
                    <span class="inline-block px-3 py-1 bg-green-600 text-white rounded-full text-sm font-semibold shadow-sm">Gifted</span>
                  <?php else: ?>
                    <span class="inline-block px-3 py-1 bg-red-600 text-white rounded-full text-sm font-semibold shadow-sm">Needs Gift</span>
                  <?php endif; ?>
                </td>
                <td class="p-4 space-x-3 text-sm">
                  <a href="edit_child.php?id=<?= $child['id'] ?>" class="text-blue-600 hover:underline focus:outline-none focus:ring-2 focus:ring-blue-400 rounded">Edit</a>
                  |
                  <a href="delete_child.php?id=<?= $child['id'] ?>" class="text-red-600 hover:underline focus:outline-none focus:ring-2 focus:ring-red-400 rounded" onclick="return confirm('Delete this child?')">Delete</a>
                  <?php if (!$child['gifted']): ?>
                    | <a href="mark_gifted.php?id=<?= $child['id'] ?>" class="text-green-700 hover:underline focus:outline-none focus:ring-2 focus:ring-green-400 rounded">Mark Gifted</a>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

    <!-- Mobile cards -->
    <div class="md:hidden space-y-4 mt-6">
      <?php if (empty($children)): ?>
        <p class="text-center text-gray-400 italic py-8">No children found.</p>
      <?php else: ?>
        <?php foreach ($children as $child): ?>
          <div class="bg-white p-4 rounded-xl shadow-md flex items-center space-x-4 border border-red-200">
            <img src="<?= htmlspecialchars($child['image_url'] ?? 'https://via.placeholder.com/64?text=🎅') ?>" alt="Child image" class="w-16 h-16 rounded-xl object-cover flex-shrink-0 border border-red-300 shadow-sm" />
            <div class="flex-1">
              <h2 class="text-lg font-semibold"><?= htmlspecialchars($child['name']) ?></h2>
              <p class="text-sm text-gray-700">Age: <?= htmlspecialchars($child['age']) ?> yrs</p>
              <p class="mt-1">
                <?php if ($child['gifted']): ?>
                  <span class="inline-block px-2 py-1 rounded-full bg-green-600 text-white text-xs font-semibold shadow">Gifted</span>
                <?php else: ?>
                  <span class="inline-block px-2 py-1 rounded-full bg-red-600 text-white text-xs font-semibold shadow">Needs Gift</span>
                <?php endif; ?>
              </p>
            </div>
            <div class="flex flex-col space-y-2 text-sm whitespace-nowrap">
              <a href="edit_child.php?id=<?= $child['id'] ?>" class="text-blue-600 hover:underline focus:outline-none focus:ring-2 focus:ring-blue-400 rounded">Edit</a>
              <a href="delete_child.php?id=<?= $child['id'] ?>" class="text-red-600 hover:underline focus:outline-none focus:ring-2 focus:ring-red-400 rounded" onclick="return confirm('Delete this child?')">Delete</a>
              <?php if (!$child['gifted']): ?>
                <a href="mark_gifted.php?id=<?= $child['id'] ?>" class="text-green-700 hover:underline focus:outline-none focus:ring-2 focus:ring-green-400 rounded">Mark Gifted</a>
              <?php endif; ?>
            </div>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>

    <!-- Pagination -->
    <?php if ($totalPages > 1): ?>
      <nav class="mt-10 flex justify-center space-x-3 text-gray-700 select-none" aria-label="Pagination">
        <?php if ($page > 1): ?>
          <a href="?page=<?= $page - 1 ?>&search=<?= urlencode($search) ?>&status=<?= urlencode($statusFilter) ?>" class="px-4 py-2 rounded-lg bg-red-100 text-red-600 font-semibold hover:bg-red-200 focus:outline-none focus:ring-2 focus:ring-red-400" aria-label="Previous page">Previous</a>
        <?php endif; ?>

        <?php for ($p = 1; $p <= $totalPages; $p++): ?>
          <a href="?page=<?= $p ?>&search=<?= urlencode($search) ?>&status=<?= urlencode($statusFilter) ?>"
             class="px-4 py-2 rounded-lg font-semibold <?= $p === $page ? 'bg-red-600 text-white' : 'bg-red-100 text-red-700 hover:bg-red-200' ?> focus:outline-none focus:ring-2 focus:ring-red-400"
             aria-current="<?= $p === $page ? 'page' : 'false' ?>">
            <?= $p ?>
          </a>
        <?php endfor; ?>

        <?php if ($page < $totalPages): ?>
          <a href="?page=<?= $page + 1 ?>&search=<?= urlencode($search) ?>&status=<?= urlencode($statusFilter) ?>" class="px-4 py-2 rounded-lg bg-red-100 text-red-600 font-semibold hover:bg-red-200 focus:outline-none focus:ring-2 focus:ring-red-400" aria-label="Next page">Next</a>
        <?php endif; ?>
      </nav>
    <?php endif; ?>
  </main>

  <!-- Footer -->
  <footer class="bg-white border-t mt-16 px-6 py-6 text-sm text-gray-600 shadow-inner">
    <div class="max-w-7xl mx-auto flex flex-col md:flex-row justify-between items-center gap-4">
      <div class="flex items-center gap-2 text-gray-700 font-semibold">
        <svg class="w-5 h-5 text-red-600" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
          <path d="M12 2a10 10 0 100 20 10 10 0 000-20zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z" />
        </svg>
        Christmas Joy &copy; <?= date('Y') ?>
      </div>
      <div>
        <a href="privacy.php" class="hover:text-red-600 transition focus:outline-none focus:underline">Privacy Policy</a> |
        <a href="terms.php" class="hover:text-red-600 transition focus:outline-none focus:underline">Terms</a>
      </div>
    </div>
  </footer>

</body>
</html>
