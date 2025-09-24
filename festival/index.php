<?php
// Sample data for children (replace with DB logic later)
$children = [
    ['name' => 'Emily', 'age' => 6, 'gift' => 'Dollhouse', 'gifted' => false],
    ['name' => 'Lucas', 'age' => 8, 'gift' => 'Remote Car', 'gifted' => true],
];
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Gift a Child this Christmas 🎁</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Inter:wght@400;600&display=swap" rel="stylesheet" />
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(to bottom, #0f172a, #1e293b);
            color: white;
            position: relative;
            overflow-x: hidden;
        }
        .snowflake {
            position: fixed;
            top: -10px;
            z-index: 1000;
            color: #ffffff80;
            font-size: 1.2rem;
            user-select: none;
            pointer-events: none;
            animation: fall linear infinite;
        }
        @keyframes fall {
            0% {
                transform: translateY(0) rotate(0deg);
                opacity: 1;
            }
            100% {
                transform: translateY(100vh) rotate(360deg);
                opacity: 0;
            }
        }
        .great-vibes {
            font-family: 'Great Vibes', cursive;
        }
        .glass {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.15);
            transition: box-shadow 0.3s ease;
        }
        .glass:hover,
        .glass:focus-within {
            box-shadow: 0 0 15px 3px rgba(255, 255, 255, 0.3);
            outline: none;
        }
        /* Anchor scroll offset for sticky header */
        section[id] {
            scroll-margin-top: 72px; /* Header height + some space */
        }
        a.button, button.button {
            cursor: pointer;
            display: inline-block;
            font-weight: 600;
            border-radius: 9999px;
            padding: 0.5rem 1.5rem;
            transition: background-color 0.3s ease;
            user-select: none;
        }
        a.button {
            background-color: #16a34a; /* green-600 */
            color: white;
            text-decoration: none;
        }
        a.button:hover,
        a.button:focus-visible {
            background-color: #15803d; /* green-700 */
            outline: 2px solid #d97706; /* amber-600 */
            outline-offset: 2px;
        }
        button.button {
            background-color: #facc15; /* yellow-400 */
            color: black;
            border: none;
        }
        button.button:hover,
        button.button:focus-visible {
            background-color: #eab308; /* yellow-500 */
            outline: 2px solid #78350f; /* amber-900 */
            outline-offset: 2px;
        }
    </style>
</head>
<body>
    <header class="bg-slate-950 text-white py-4 sticky top-0 z-50 shadow-md">
        <div class="max-w-6xl mx-auto flex justify-between items-center px-6">
            <h1 class="text-xl font-bold">🎄 Christmas Joy</h1>
            <nav aria-label="Primary Navigation">
                <a href="#children" class="px-4 hover:text-yellow-300 transition focus:outline-none focus:ring-2 focus:ring-yellow-400 rounded" aria-label="Go to Children Wish List">Wish List</a>
                <a href="#how-it-works" class="px-4 hover:text-yellow-300 transition focus:outline-none focus:ring-2 focus:ring-yellow-400 rounded" aria-label="Learn How It Works">How It Works</a>
                <a href="#contact" class="px-4 hover:text-yellow-300 transition focus:outline-none focus:ring-2 focus:ring-yellow-400 rounded" aria-label="Contact Section">Contact</a>
            </nav>
        </div>
    </header>

    <!-- Snowfall container -->
    <div id="snow" aria-hidden="true"></div>

    <main>
        <!-- Hero Section -->
        <section class="text-center py-20 bg-gradient-to-br from-red-700 to-red-900 relative">
            <div class="max-w-3xl mx-auto px-4">
                <h1 class="text-5xl md:text-6xl font-bold mb-4 great-vibes text-yellow-300 drop-shadow-lg" tabindex="0">🎄 Spread Christmas Joy 🎁</h1>
                <p class="text-lg md:text-xl text-white opacity-90 mb-6">Sponsor a Christmas gift for a child and bring light to their holiday season.</p>
                <a href="#" class="mt-4 inline-block bg-green-600 hover:bg-green-700 text-white font-medium px-4 py-2 rounded-full transition gift-child-btn"
                   data-child-name="<?= htmlspecialchars($child['name']) ?>"
                   data-gift-name="<?= htmlspecialchars($child['gift']) ?>"
                >
                  Gift This Child
                </a>

            </div>
        </section>

        <!-- Children Wish List Section -->
        <section id="children" class="py-16 bg-slate-900" aria-labelledby="children-heading">
            <div class="max-w-6xl mx-auto px-6">
                <h2 id="children-heading" class="text-3xl font-bold text-center text-white mb-12">🎁 Children’s Wish List</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-8">
                    <?php foreach ($children as $child): ?>
                    <article class="glass rounded-xl p-6 text-center shadow-xl" tabindex="0" aria-label="<?= htmlspecialchars($child['name']) ?>, age <?= (int)$child['age'] ?> wishes for <?= htmlspecialchars($child['gift']) ?>">
                        <h3 class="text-2xl font-bold text-yellow-200"><?= htmlspecialchars($child['name']) ?>, Age <?= (int)$child['age'] ?></h3>
                        <p class="mt-2 text-lg text-white">Wishes for: <span class="font-semibold"><?= htmlspecialchars($child['gift']) ?></span></p>
                        <?php if ($child['gifted']): ?>
                            <div class="mt-4 bg-gray-400 text-white font-semibold px-4 py-2 rounded-full" aria-label="Gifted status">✅ Already Gifted</div>
                        <?php else: ?>
                            <button class="button mt-4" aria-label="Gift <?= htmlspecialchars($child['name']) ?>">Gift This Child</button>
                        <?php endif; ?>
                    </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- How It Works -->
        <section id="how-it-works" class="py-16 bg-slate-800 text-white text-center" aria-labelledby="how-it-works-heading">
            <h2 id="how-it-works-heading" class="text-3xl font-bold mb-8">✨ How It Works</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-5xl mx-auto px-4">
                <div>
                    <div class="text-4xl mb-2" aria-hidden="true">🎁</div>
                    <h3 class="text-xl font-semibold mb-2">1. Choose a Child</h3>
                    <p class="opacity-80">Browse the wish list and select a child you'd like to sponsor.</p>
                </div>
                <div>
                    <div class="text-4xl mb-2" aria-hidden="true">💌</div>
                    <h3 class="text-xl font-semibold mb-2">2. Send Your Gift</h3>
                    <p class="opacity-80">Fill a quick form and complete your donation or gift sponsorship.</p>
                </div>
                <div>
                    <div class="text-4xl mb-2" aria-hidden="true">🎉</div>
                    <h3 class="text-xl font-semibold mb-2">3. Make Christmas Magical</h3>
                    <p class="opacity-80">We ensure your gift gets to the child and brightens their Christmas.</p>
                </div>
            </div>
        </section>

        <!-- Community Section -->
        <section class="bg-slate-900 py-16 text-white text-center" aria-labelledby="community-heading">
            <h2 id="community-heading" class="text-3xl font-bold mb-8">❤️ From Our Community</h2>
            <div class="max-w-4xl mx-auto px-4">
                <blockquote class="italic text-lg mb-6" tabindex="0">“Sponsoring a gift last year was the highlight of our holiday season. Thank you for making it so easy!”</blockquote>
                <p class="text-yellow-300 font-semibold">— Sarah M., Donor</p>
            </div>
        </section>

        <!-- Contact / Subscription Section -->
        <section id="contact" class="bg-slate-900 py-12 text-white text-center" aria-labelledby="contact-heading">
            <h2 id="contact-heading" class="text-3xl font-bold mb-4">📬 Stay in Touch</h2>
            <p class="mb-6 opacity-80">Want to help more or partner with us? Leave your email:</p>
            <form class="flex flex-col md:flex-row justify-center gap-4 max-w-xl mx-auto" onsubmit="return false;" novalidate>
                <label for="email" class="sr-only">Email Address</label>
                <input type="email" id="email" placeholder="Your email" class="px-4 py-2 rounded-md text-black w-full md:w-auto" required />
                <button type="submit" class="button">Subscribe</button>
            </form>
        </section>
    </main>

    <!-- Footer -->
    <footer class="bg-slate-800 text-center py-6 text-white text-sm" role="contentinfo">
        &copy; <?= date('Y') ?> Christmas Joy Foundation. All rights reserved.
    </footer>

<!-- Place this near the end of your <body> -->
    <div id="gift-modal" class="fixed inset-0 bg-black bg-opacity-70 flex items-center justify-center p-4 hidden z-50">
      <div class="bg-slate-900 rounded-lg max-w-md w-full p-6 relative">
        <button id="modal-close" class="absolute top-3 right-3 text-yellow-300 hover:text-yellow-400 text-2xl font-bold">&times;</button>
        
        <h2 class="text-2xl font-semibold text-yellow-300 mb-4" id="modal-child-name">Gift for [Child Name]</h2>
        <p class="mb-6 text-white" id="modal-gift-name">Gift: [Gift Name]</p>
        
        <form id="gift-form" class="space-y-6" novalidate>
          <div>
            <label for="donor-name" class="block mb-2 text-sm font-semibold text-yellow-300">Your Name</label>
            <div class="relative">
              <input
                type="text"
                id="donor-name"
                name="donor-name"
                required
                placeholder="Enter your full name"
                class="w-full rounded-md bg-gray-800 text-white placeholder-gray-400 px-4 py-3 pr-12 focus:outline-none focus:ring-2 focus:ring-yellow-400 transition"
              />
              <svg
                class="absolute right-3 top-1/2 transform -translate-y-1/2 h-5 w-5 text-yellow-400"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                stroke-linecap="round"
                stroke-linejoin="round"
                viewBox="0 0 24 24"
              >
                <path d="M16 21v-2a4 4 0 00-8 0v2"></path>
                <circle cx="12" cy="7" r="4"></circle>
              </svg>
            </div>
          </div>
        
          <div>
            <label for="donor-email" class="block mb-2 text-sm font-semibold text-yellow-300">Your Email</label>
            <div class="relative">
              <input
                type="email"
                id="donor-email"
                name="donor-email"
                required
                placeholder="you@example.com"
                class="w-full rounded-md bg-gray-800 text-white placeholder-gray-400 px-4 py-3 pr-12 focus:outline-none focus:ring-2 focus:ring-yellow-400 transition"
              />
              <svg
                class="absolute right-3 top-1/2 transform -translate-y-1/2 h-5 w-5 text-yellow-400"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                stroke-linecap="round"
                stroke-linejoin="round"
                viewBox="0 0 24 24"
              >
                <path d="M4 4h16v16H4z"></path>
                <path d="M22 4L12 14.01 2 4"></path>
              </svg>
            </div>
          </div>
        
          <button
            type="submit"
            class="w-full bg-yellow-400 hover:bg-yellow-300 text-slate-900 font-bold py-3 rounded-md shadow-lg transition-transform active:scale-95"
          >
            I’ll Buy This Gift 🎁
          </button>
        </form>

    
        <div id="thank-you-message" class="hidden text-center text-yellow-300 mt-6 font-semibold">
          🎉 Thank you for your generosity! We will contact you soon.
        </div>
      </div>
    </div>
    <!-- Snow JS -->
    <script>
        const snowContainer = document.getElementById('snow');
        const snowflakeChars = ['❄', '✻', '✼'];

        function createSnowflake() {
            const snowflake = document.createElement('div');
            snowflake.classList.add('snowflake');
            snowflake.innerText = snowflakeChars[Math.floor(Math.random() * snowflakeChars.length)];
            snowflake.style.left = `${Math.random() * 100}vw`;
            snowflake.style.animationDuration = `${3 + Math.random() * 5}s`;
            snowflake.style.fontSize = `${12 + Math.random() * 12}px`;
            document.body.appendChild(snowflake);
            setTimeout(() => {
                snowflake.remove();
            }, 8000);
        }
        setInterval(createSnowflake, 200);
        
        const modal = document.getElementById('gift-modal');
          const modalCloseBtn = document.getElementById('modal-close');
          const giftForm = document.getElementById('gift-form');
          const thankYouMessage = document.getElementById('thank-you-message');
          const modalChildName = document.getElementById('modal-child-name');
          const modalGiftName = document.getElementById('modal-gift-name');
        
          // Function to open modal and fill in child data
          function openGiftModal(childName, giftName) {
            modalChildName.textContent = `Gift for ${childName}`;
            modalGiftName.textContent = `Gift: ${giftName}`;
            giftForm.style.display = 'block';
            thankYouMessage.style.display = 'none';
            giftForm.reset();
            modal.classList.remove('hidden');
          }
        
          // Close modal
          modalCloseBtn.addEventListener('click', () => {
            modal.classList.add('hidden');
          });
        
          // Handle form submission (simulate)
          giftForm.addEventListener('submit', (e) => {
            e.preventDefault();
        
            // Normally here you'd send data to backend via AJAX or form submit
            // For demo, just show thank you message
            giftForm.style.display = 'none';
            thankYouMessage.style.display = 'block';
          });
        
          // Attach event listeners to each "Gift This Child" button
          document.querySelectorAll('.gift-child-btn').forEach(button => {
            button.addEventListener('click', (e) => {
              e.preventDefault();
              const childName = button.getAttribute('data-child-name');
              const giftName = button.getAttribute('data-gift-name');
              openGiftModal(childName, giftName);
            });
          });
    </script>
</body>
</html>
