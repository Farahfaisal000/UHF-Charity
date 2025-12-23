<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Support Center</title>
    <link rel="stylesheet" href="../CssFile/Support.css">
    <script src="login.js"></script>
</head>
<body>
<div class="support-page">
    <header class="support-header">
        <h1>Support Center</h1>
        <p>How can we assist you today?</p>
    </header>
    <section class="contact-info">
        <h2>Contact Information</h2>
        <p><strong>Email:</strong> support@example.com</p>
        <p><strong>Phone:</strong> +1 (123) 456-7890</p>
        <p><strong>Hours:</strong> Monday - Friday, 9 AM - 5 PM</p>
    </section>
    <section class="live-chat">
        <h2>Live Chat</h2>
        <p>Click the button below to start a live chat with our support team.</p>
        <button onclick="window.location.href='https://livechat.example.com'">Start Live Chat</button>
    </section>
    <section class="support-form">
        <h2>Submit a Support Request</h2>
        <form action="send_email.php" method="POST">
            <input type="text" name="name" placeholder="Your Name" required>
            <input type="email" name="email" placeholder="Your Email" required>
            <input type="text" name="subject" placeholder="Subject" required>
            <textarea name="message" placeholder="Your Message" required></textarea>
            <button type="submit">Send Message</button>
        </form>
    </section>
    <section class="faq">
        <h2>Frequently Asked Questions</h2>
        <ul>
            <li><a href="#faq1">How do I reset my password?</a></li>
            <li><a href="#faq2">How can I track my donation?</a></li>
            <li><a href="#faq3">Where can I find more information about your cause?</a></li>
        </ul>
    </section>
    <section class="knowledge-base">
        <h2>Knowledge Base</h2>
        <ul>
            <li><a href="/articles/article1">Understanding Our Mission</a></li>
            <li><a href="/articles/article2">Donation Process Explained</a></li>
            <li><a href="/articles/article3">Volunteer Opportunities</a></li>
        </ul>
    </section>
    <section class="feedback">
        <h2>Feedback</h2>
        <p>We value your feedback! Let us know how we can improve your support experience.</p>
        <form action="/submit-feedback" method="POST">
            <textarea name="feedback" placeholder="Your Feedback" required></textarea>
            <button type="submit">Submit Feedback</button>
        </form>
    </section>
</div>
</body>
</html>