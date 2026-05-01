(function(){
      const form = document.getElementById('quizForm');

      const correctAnswers = ['B','B','B','B','B','C','B','B','B','B'];
      const explanations = [
        'Phishing often uses urgent language and fake links asking for credentials.',
        'Malware includes viruses, trojans, worms that harm systems or steal data.',
        'Ransomware encrypts files and extorts victims for payment.',
        'Smishing is phishing via SMS/text messages.',
        'MITM attackers intercept communications (e.g., on unsecured Wi-Fi).',
        'Use strong unique passwords and 2FA to prevent credential theft.',
        'Malware symptoms include slow performance, pop-ups, and unknown programs.',
        'A VPN encrypts your traffic and helps protect on public Wi-Fi.',
        'DDoS floods a service with traffic to make it unavailable.',
        'Scams often promise big rewards and pressure you to pay in untraceable ways.'
      ];

      form.addEventListener('submit', function(e){
        e.preventDefault();

        let score = 0;
        let unanswered = 0;

        for (let i = 1; i <= 10; i++) {
          const qName = 'q' + i;
          const selected = form.elements[qName].value; 
          const feedbackEl = document.querySelector('#q'+i+' .feedback');

          
          const selectedInput = form.querySelector('input[name="'+qName+'"]:checked');
          if (!selectedInput) {
           
            unanswered++;
            feedbackEl.innerHTML = '<span class="wrong">You did not answer this question.</span>';
            continue;
          }

          const answer = selectedInput.value;
          if (answer === correctAnswers[i-1]) {
            score++;
            feedbackEl.innerHTML = '<span class="correct">Correct!</span> — ' + explanations[i-1];
          } else {
            feedbackEl.innerHTML = '<span class="wrong">Incorrect.</span> Correct answer: <strong>' + correctAnswers[i-1] + '</strong>. — ' + explanations[i-1];
          }
        }

        const percent = Math.round((score / 10) * 100);
        const resultDiv = document.getElementById('result');
        resultDiv.innerHTML = '<strong>Your score: ' + score + '/10 (' + percent + '%)</strong>';
        if (unanswered > 0) {
          resultDiv.innerHTML += ' — You left ' + unanswered + ' question(s) unanswered.';
        }
        
        resultDiv.scrollIntoView({behavior: 'smooth'});
      });
    })();