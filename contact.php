<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Contact Us - Smart Canteen</title>
  <link rel="stylesheet" href="contact.css"/>
</head>
<style>
      header {
    background: rgba(0, 0, 0, 0.7);
    padding: 20px;
    text-align: center;
    animation: fadeInDown 1s ease-out;
}

header h1 {
    margin: 0;
    font-size: 36px;
    color: #ffcc00;
}

/* Navigation bar */
nav ul {
    display: flex;
    justify-content: center;
    padding: 0;
    list-style: none;
    flex-wrap: wrap;
    /* background-color: rgba(255, 255, 255, 0.1); */
    margin-top: 20px;
    border-radius: 10px;
    overflow: hidden;
}

nav ul li {
    margin: 10px 15px;
}

nav ul li a {
    color: white;
    text-decoration: none;
    padding: 10px 15px;
    background: rgba(0, 0, 0, 0.3);
    border-radius: 5px;
    transition: all 0.3s ease;
}

nav ul li a:hover {
    background: #ffcc00;
    color: black;
    transform: scale(1.1);
}
</style>
<body>
  <header>
    <h1>📞 Contact Us</h1>
    <nav>
      <ul>
        <li><a href="index.php">🏠 Home</a></li>
        <li><a href="about.php">ℹ️ About</a></li>
        <li><a href="feedback.php">📝 Feedback</a></li>
      </ul>
    </nav>
  </header>

  <main>
    <!-- Contact Information -->
    <section class="contact-info">
      <h2>Get in Touch</h2>
      <p><strong>Email:</strong> <a href="mailto:usmanali154198itlaptop@gmail.com">usmanali154198itlaptop@gmail.com</a></p>
      <p><strong>Phone:</strong> <a href="tel:+9234409900517">0344 0990517</a></p>
      <p><strong>WhatsApp:</strong> <a href="https://wa.me/9234409900517" target="_blank">Chat on WhatsApp</a></p>
      <p><strong>Address:</strong> University of Technology, Nowshera</p>
    </section>

    <!-- Chatbot Instructions -->
    <section class="chatbot-section">
      <h2>🤖 Instruction Chatbot</h2>
      <p>Need quick help? Choose from the options below or ask our chatbot.</p>

      <div class="chatbot-options">
        <button onclick="chatbotReply('order')">📦 How to Place an Order</button>
        <button onclick="chatbotReply('attendance')">🧾 How to Check Meal Attendance</button>
        <button onclick="chatbotReply('payment')">💳 How to Make a Payment</button>
        <button onclick="chatbotReply('reports')">📊 View Reports</button>
        <button onclick="chatbotReply('feedback')">✍️ Provide Feedback</button>
        <button onclick="chatbotReply('admin')">🆘 Contact Admin</button>
      </div>

      
      <div class="chat-interface">
    <input type="text" id="chatInput" placeholder="Type your message here..." />
    <button id="sendBtn">Send</button>
    <button id="startSpeech">🎙️ Speak</button>
</div>
<div id="chatbox"></div>
    </section>

    <!-- FAQs -->
    <section class="faq-section">
      <h2>❓ Frequently Asked Questions</h2>
      <ul>
        <li><strong>Q:</strong> Can I cancel an order?<br><strong>A:</strong> Yes, within 5 minutes after placing.</li>
        <li><strong>Q:</strong> Can I update my attendance?<br><strong>A:</strong> No, once marked, it’s final for that meal.</li>
        <li><strong>Q:</strong> Where can I track my balance?<br><strong>A:</strong> Use the “Reports” page for all transactions.</li>
      </ul>
    </section>
  </main>

  <footer>
    <p>&copy; 2025 UoT Nowshera Canteen. All rights reserved.</p>
  </footer>

  <script src="contact.js"></script>
</body>
</html>