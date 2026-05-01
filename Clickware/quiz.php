<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clickware-Quiz</title>
    <link rel="stylesheet" href="webpage.css">
</head>
<body>
     <nav>
        <p>Clickware</p>
        <ul>
            <li><a href="home.php">Home</a></li>
            <li><a href="about.php">About</a></li>
            <li><a href="threats.php">Threats</a></li>
            <li><a href="tips.php">Tips</a></li>
            <li><a href="quiz.php" class="active">Quiz</a></li>
            <li><a href="report.php">Reports</a></li>
            <li><a href="contact.php">Contacts</a></li>
            <li><a href="loginpage.php">Login</a></li>
            <li><a href="logout.php" class="logout-btn">Logout</a></li>
        </ul>
    </nav>


<h1>ClickWare Quiz — 10 Questions</h1>
  <p>Answer the questions and click <strong>Submit</strong>. Your score will appear below.</p>

  <form id="quizForm">
    
    <div class="question" id="q1">
      <h3>1. Which sign most likely indicates a phishing email?</h3>
      <div class="choices">
        <label><input type="radio" name="q1" value="A"> A. An email from a known contact with correct grammar</label>
        <label><input type="radio" name="q1" value="B"> B. A message asking you to click a link and “verify” your account urgently</label>
        <label><input type="radio" name="q1" value="C"> C. An email containing only an invoice PDF from a vendor you use</label>
        <label><input type="radio" name="q1" value="D"> D. A newsletter you subscribed to last month</label>
      </div>
      <div class="feedback" aria-live="polite"></div>
    </div>

    
    <div class="question" id="q2">
      <h3>2. Malware is best described as:</h3>
      <div class="choices">
        <label><input type="radio" name="q2" value="A"> A. A security feature that speeds up your PC</label>
        <label><input type="radio" name="q2" value="B"> B. Malicious software that steals data, damages files, or gives attackers access</label>
        <label><input type="radio" name="q2" value="C"> C. An email filter for spam</label>
        <label><input type="radio" name="q2" value="D"> D. A backup program for photos</label>
      </div>
      <div class="feedback"></div>
    </div>

    
    <div class="question" id="q3">
      <h3>3. What does ransomware do?</h3>
      <div class="choices">
        <label><input type="radio" name="q3" value="A"> A. Automatically updates your software</label>
        <label><input type="radio" name="q3" value="B"> B. Encrypts files and demands payment to restore access</label>
        <label><input type="radio" name="q3" value="C"> C. Removes pop-up ads from websites</label>
        <label><input type="radio" name="q3" value="D"> D. Prevents DDoS attacks</label>
      </div>
      <div class="feedback"></div>
    </div>

    
    <div class="question" id="q4">
      <h3>4. Which is an example of smishing?</h3>
      <div class="choices">
        <label><input type="radio" name="q4" value="A"> A. A phone call pretending to be tech support</label>
        <label><input type="radio" name="q4" value="B"> B. A fraudulent SMS that contains a malicious link</label>
        <label><input type="radio" name="q4" value="C"> C. An email with a fake bank link</label>
        <label><input type="radio" name="q4" value="D"> D. A distributed attack that overloads a site</label>
      </div>
      <div class="feedback"></div>
    </div>

   
    <div class="question" id="q5">
      <h3>5. A man-in-the-middle (MITM) attack typically involves:</h3>
      <div class="choices">
        <label><input type="radio" name="q5" value="A"> A. Installing antivirus software for the victim</label>
        <label><input type="radio" name="q5" value="B"> B. Intercepting and possibly altering communication between two parties</label>
        <label><input type="radio" name="q5" value="C"> C. Physically stealing a laptop from a coffee shop</label>
        <label><input type="radio" name="q5" value="D"> D. Sending spam to many email addresses</label>
      </div>
      <div class="feedback"></div>
    </div>

    
    <div class="question" id="q6">
      <h3>6. Which practice most reduces the risk of credential theft?</h3>
      <div class="choices">
        <label><input type="radio" name="q6" value="A"> A. Reusing the same easy password on multiple sites</label>
        <label><input type="radio" name="q6" value="B"> B. Writing passwords on sticky notes</label>
        <label><input type="radio" name="q6" value="C"> C. Using strong, unique passwords and a password manager + 2FA</label>
        <label><input type="radio" name="q6" value="D"> D. Sharing your password with a friend</label>
      </div>
      <div class="feedback"></div>
    </div>

    
    <div class="question" id="q7">
      <h3>7. What is a key sign of a device infected with malware?</h3>
      <div class="choices">
        <label><input type="radio" name="q7" value="A"> A. Device running faster than usual</label>
        <label><input type="radio" name="q7" value="B"> B. Unexpected pop-ups, slow performance, or unknown programs appearing</label>
        <label><input type="radio" name="q7" value="C"> C. Battery life improving dramatically</label>
        <label><input type="radio" name="q7" value="D"> D. Cleaner desktop with no files</label>
      </div>
      <div class="feedback"></div>
    </div>

   
    <div class="question" id="q8">
      <h3>8. Which measure helps protect you on public Wi-Fi?</h3>
      <div class="choices">
        <label><input type="radio" name="q8" value="A"> A. Connecting to any network and entering sensitive details</label>
        <label><input type="radio" name="q8" value="B"> B. Using a VPN and avoiding sensitive transactions on open networks</label>
        <label><input type="radio" name="q8" value="C"> C. Disabling your phone's screen lock</label>
        <label><input type="radio" name="q8" value="D"> D. Installing random certificates from popups</label>
      </div>
      <div class="feedback"></div>
    </div>

   
    <div class="question" id="q9">
      <h3>9. A DDoS attack is aimed at:</h3>
      <div class="choices">
        <label><input type="radio" name="q9" value="A"> A. Encrypting a single user's files for ransom</label>
        <label><input type="radio" name="q9" value="B"> B. Overloading a website or network so it becomes unavailable</label>
        <label><input type="radio" name="q9" value="C"> C. Intercepting email messages on one device</label>
        <label><input type="radio" name="q9" value="D"> D. Social engineering someone's friend list</label>
      </div>
      <div class="feedback"></div>
    </div>

   
    <div class="question" id="q10">
      <h3>10. Which is a common sign that an email might be a scam/fraud?</h3>
      <div class="choices">
        <label><input type="radio" name="q10" value="A"> A. A message from your bank with your full account name and recent transaction</label>
        <label><input type="radio" name="q10" value="B"> B. An offer that seems too good to be true asking for urgent payment via gift cards or crypto</label>
        <label><input type="radio" name="q10" value="C"> C. A carefully worded receipt from a store you just bought from</label>
        <label><input type="radio" name="q10" value="D"> D. A newsletter with unsubscribe options</label>
      </div>
      <div class="feedback"></div>
    </div>

    <button type="submit">Submit</button>
  </form>

  <div id="result" aria-live="polite"></div>
    <footer>
        <p> © 2025 Clickware - Stay Safe Online - Creator: John Joshua Montejo - Report Cyber Threats You Incounter In <a href="about.php">Report</a></p>
    </footer>

    <script src="quiz.js"></script>
</body>
</html>