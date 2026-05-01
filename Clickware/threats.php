<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clickware-Threats</title>
    <link rel="stylesheet" href="webpage.css">
</head>
<body>
     <nav>
        <p>Clickware</p>
        <ul>
            <li><a href="home.php">Home</a></li>
            <li><a href="about.php">About</a></li>
            <li><a href="threats.php" class="active">Threats</a></li>
            <li><a href="tips.php">Tips</a></li>
            <li><a href="quiz.php">Quiz</a></li>
            <li><a href="report.php">Reports</a></li>
            <li><a href="contact.php">Contacts</a></li>
            <li><a href="loginpage.php">Login</a></li>
            <li><a href="logout.php" class="logout-btn">Logout</a></li>
        </ul>
    </nav>
    <main>
        <section class="cyber-threats">
            <h1>Common Cyber Threats</h1>
            <p>Learn about the most common cyber threats and learn to protect your self online</p>
        </section>

            <article class="phishing-con">
                <img src="../pictures/phishing.jpg" alt="phishing" width="450px">
                    <div class="phishing-info">
                        <h2>Phishing</h2>
                        <p class="definition"><strong>Definition:</strong> This is a type of cyber attack that uses deceptive emauls, text, phone calls, or websites to trick poeple into revealing sensitve information like passwords, credit card numbers, or even bank acount details</p>
                        <p class="how-it-work"><strong>Types Of Phishing / How It Work: </strong></p>
                        <dl>
                            <dt>Spear phishing</dt>
                            <dd>A more personal version of phishing. The scammers targets you directly using your personal or details they found online, making it very real. For example, Hi vince, it's anna from HR. We need your signed copy of the new contract - please download it here.” (link goes to a fake login page.) </dd>

                            <dt>Smishing</dt>
                            <dd>This happens through text messages (SMS) instead of emails. Attackers will send a text with a fake link or phone numbver. For example "Congratulations! you won a $250 gift card.Click this link to claim within 24 hours."</dd>

                            <dt>Vishing</dt>
                            <dd>This happens in phone calls where scammers pretend to be someone you can trust - like your bank or a government worker - and ask for private information, for example, “This is your bank. Please tell me your PIN to verify your account.”</dd>

                            <dt>Email phishing</dt>
                            <dd>The most common type of phishing, where a scammer sends a fake email to trick people into giving personal information. For example, an email pretending to be from your bank asking you to “verify your account” or claiming your account has been lock and needs to be verified.</dd>

                        </dl>
                    </div>
            </article>

            <article class="malware-con">
                <img src="../pictures/malware.jpg" alt="malware" width="440px">
                    <div class="malware-info">
                        <h2>Malware</h2>
                        <p class="definition"><strong>Definition: </strong> A program designed to damage, distrupt, or gained unauthorized access to computer system, network, and data.</p>
                        <p class="how-it-work"><strong>Types Of Malware / How It Work:</strong></p>
                        
                        <dl>
                            <dt>Virus</dt>
                            <dd>Malware that attaches itself to files or programs and spreads when those files are shared. It can corrupt or delete data.</dd>

                            <dt>Worm</dt>
                            <dd>Malware that spreads automatically from one computer to another without needing human action.</dd>

                            <dt>Ransomeware</dt>
                            <dd>Malware that locks your files or device and demands payment to unlock them.Example: WannaCry ransomware, which encrypted files and asked victims to pay in cryptocurrency.</dd>

                            <dt>Spyware</dt>
                            <dd>Malware that secretly monitors your activities and collects personal information, like passwords, browsing history, or credit card numbers.</dd>

                            <dt>Adware</dt>
                            <dd>Software that shows unwanted ads on your device, often bundled with free programs. Some adware can track your browsing habits.</dd>

                            <dt>Trojan</dt>
                            <dd>Malware that pretends to be a normal program or file to trick you into installing it. Once inside, it can steal data or give attackers control.</dd>
                            
                        </dl>
                    </div>
            </article>

            <article class="mitm-con">
                <img src="../pictures/MITM.jpg" alt="man-in-the-middle" width="450px">
                <div class="mitm-info">
                    <h2>Man-In-The-Mdille (MITM)</h2>
                    <p class="definition"><strong>Definition:</strong> A cyberattack where an attacker intercepts and potentially alters communication between two parties to steal data, such as login credentials or financial information. Attackers insert themselves into a conversation, making each party believe they are communicating directly with each other, while the attacker relays messages and secretly collects information.</p>
                    <p class="how-it-work"><strong>Common Attack Types / How It Work:</strong></p>

                    <dl>
                        <dt>Publick Wi-Fi</dt>
                        <dd>Attacker creater fake Wi-fi with common names to trick users into connecting. Once connected, they can get access through your device</dd>

                        <dt>ARP Spoofing</dt>
                        <dd>In a local network, an attacker sends forged ARP messages to associate their MAC address with the IP address of another host or the default gateway, routing all traffic through their machine. </dd>

                        <dt>DNS Spoofing</dt>
                        <dd> An attacker redirects a user to a fake website by providing a fake IP address when the user tries to visit a legitimate site. </dd>

                        <dt>SSL/TLS Stripping</dt>
                        <dd>The attacker intercepts the connection and prevents it from being encrypted, forcing it to a less secure HTTP connection. </dd>
                    </dl>
                </div>
            </article>

            <article>
                <img src="../pictures/DDOS.jpg" alt="ddos" width="450px">
                <div>
                    <h2>Distributed Denial of Service (DDoS)</h2>
                    <p class="definition"><strong>Definition:</strong> a cyberattack that floods a target server, website, or network with a massive amount of fake internet traffic from multiple compromised computers, called a botnet, to overwhelm its resources and make it unavailable to legitimate users</p>
                    <p class="how-it-work"><strong>Common Attack Types / How It Work:</strong></p>
                    
                    <dl>
                        <dt>Botnets</dt>
                        <dd>Attackers use a network of infected computers, smartphones, or IoT devices ("zombies") to send the malicious traffic.v</dd>

                        <dt>Overwhelming the target</dt>
                        <dd>The sheer volume of requests overwhelms the target's bandwidth and processing capacity, similar to how a single computer's CPU can be maxed out.</dd>

                        <dt>Disruption</dt>
                        <dd>This results in slow performance or completely crashes the service, such as a website, application, or network. </dd>

                        <dt>Volumetric attacks</dt>
                        <dd>he most common type, which aims to consume all available bandwidth with a massive surge of traffic.</dd>

                        <dt>Protocol attacks</dt>
                        <dd>These target weaknesses in network protocols to exhaust the server's resources, such as a SYN flood attack, which exploits the TCP handshake process.</dd>

                        <dt>Application layer attacks</dt>
                        <dd>These target vulnerabilities in specific applications to crash the server by overloading it with computationally expensive requests, such as HTTP floods. </dd>
                    </dl>
                </div>
            </article>
    </main>
    <footer>
        <p> © 2025 Clickware - Stay Safe Online - Creator: John Joshua S. Montejo - Want to learn how you can protect your data? <a href="tips.html">Explore Tips</a></p>
    </footer>
</body>
</html>