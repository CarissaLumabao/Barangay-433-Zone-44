<?php

require_once('phpexecution/uniretrieve.php');

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/usersupport0.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
    <link rel="icon" type="image/x-icon" href="css/pictures/Logo/brgylogo.svg">
    <title>User Support</title>
</head>
<body>
    <div class="sidebar">
        <div id="sidebartopa">
            <a href="dashboard.php">
                <div id="sidebartopwimg" class="sidebartopwimg" onclick="toggleActive('sidebartopwimg1')">
                    <img src="css/pictures/sidebar/home.svg" alt="home">
                    <span>Home</span>    
                </div>
            </a>

            <a href="filerequest.php">
                <div id="sidebartopwimg" class="sidebartopwimg">
                    <img src="css/pictures/sidebar/file.svg" alt="File">
                    <span>File Request</span>
                </div>
            </a>

            <a href="profileuser.php">
                <div id="sidebartopwimg" class="sidebartopwimg" onclick="toggleActive('sidebartopwimg3')">
                    <img src="css/pictures/sidebar/profile.svg" alt="Profile">
                    <span>Profile</span>   
                </div>
            </a>
            <a href="usersupport.php">
                <div id="sidebartopwimg" class="sidebartopwimg">
                    <img src="css/pictures/sidebar/support.svg" alt="Support">
                    <span>Support</span>  
                </div>
            </a>
        </div>
        
        <div id="sidebarbottoma">
            <a href="phpexecution/endsession.php">
                <div id="sidebartopwimg" class="sidebartopwimg">
                    <img src="css/pictures/sidebar/logout.svg" alt="Logout">
                    <span>Logout</span>  
                </div>
            </a>
        </div>

        <hr>

        <div id="profilebox">
            <div id="profileimage"></div>

            <div id="namebox">
                <h5 id="firstname"><?php echo $user['last_name'] . ', ' . substr($user['first_name'], 0, 1).'.';?></h5>
                <p><?php echo $user['email'];?></p>
            </div>
        </div>
    </div>
    
    <script>
        $(document).ready(function(){
            var firstname = $('#firstname').text();
            var intials = firstname.charAt(0);
            $('#profileimage').text(intials);
        });
    </script>

<section id="for100vh">
  <div class="main-support-container">
    <!-- LEFT SIDE: SUPPORT + BARANGAY CONTACT -->
    <div class="left-support-box">
      <!-- ABOUT / SUPPORT FORM -->
      <div id="aboutsection">
        <h1 class="dashboard-title">USER SUPPORT</h1>
        <div id="middlebox">
          <p>Any question you want to ask? Do it here!</p>
          <form id="login-form" action="phpexecution/sendmail.php" method="POST">
            <div id="inp1">
              <div id="inp1label">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="Enter your email" value="<?php echo $user['email'];?>" required>
              </div>

              <div id="inp1label">
                <label for="name">Name</label>
                <input type="text" id="name" name="name" placeholder="Enter your name" value="<?php echo $user['first_name'] . ' ' . $user['last_name'];?>" required>
              </div>
            </div>

            <div id="inp1">
              <div id="inp1label">
                <label for="mess">Message</label>
                <textarea id="mess" name="mess" placeholder="Enter your message..."></textarea>
              </div>
            </div>

            <button style="margin-top: 15px;">Send</button>
          </form>
        </div>
      </div>

      <!-- BARANGAY CONTACT -->
      <div id="barangay-contact">
        <h2>Barangay Contact Information</h2>
        <p><strong>📞︎ Barangay Contact:</strong> 09XX-XXX-XXXX</p>
        <p><strong>✉ Email Address:</strong> barangay433zone44@gmail.com</p>
        <p><strong>ⓕ Facebook Page:</strong> Barangay 433 Zone 44 </p>
        <p>For urgent inquiries, please contact us during office hours (8:00 AM – 5:00 PM, Monday to Friday).</p>
      </div>
    </div>

    <!-- RIGHT SIDE: FAQ -->
<div id="faqsection">
    <h2>Frequently Asked Questions</h2>
    <div class="faq-item">
        <button class="faq-question">How can I update my personal information?</button>
        <div class="faq-answer">
            Go to your account profile page and click “Edit Profile.” Update your information and save the changes.
        </div>
    </div>
    <div class="faq-item">
        <button class="faq-question">How do I request a document?</button>
        <div class="faq-answer">
            Go to the File Request tab and fill out the request form.
        </div>
    </div>
        <div class="faq-item">
        <button class="faq-question"> Are there any fees for processing documents?</button>
        <div class="faq-answer">
            Some documents may require a processing fee. Kindly inquire with the barangay personnel for more detailed information about the fees.
        </div>
    </div>
    <div class="faq-item">
        <button class="faq-question">How long does it take to process a document request?</button>
        <div class="faq-answer">
            Processing time varies but usually takes 3 to 5 business days. You will be notified via email once your document is ready.
        </div>
    </div>
            <div class="faq-item">
        <button class="faq-question">Where can I pick up my approved documents?</button>
        <div class="faq-answer">
            You can pick up your documents at the Barangay Hall during office hours once you receive the pickup confirmation email.
        </div>
    </div>
    <div class="faq-item">
        <button class="faq-question">Can I update my profile?</button>
        <div class="faq-answer">
            Yes, you can edit your info in the Profile tab.
        </div>
    </div>
    <div class="faq-item">
        <button class="faq-question">How do I contact the barangay?</button>
        <div class="faq-answer">
            Check the contact info below or send a message via the support form.
        </div>
    </div>
</div>
  </div>
</section>

<script>
    $(document).ready(function () {
        // Handle login form submission
        $('#login-form').submit(function (event) {
            event.preventDefault(); // Prevent default form submission

            var formData = $(this).serialize(); // Serialize form data

            $.ajax({
                type: 'POST',
                url: 'phpexecution/sendmail.php',
                data: formData,
                success: function (response) {
                    alert('Email ' + response);
                    if (response.trim() === 'Successful') {
                        window.location.href = 'https://barangay-433-zone-44.000webhostapp.com/Barangay/usersupport.php';
                    }
                },
                error: function (xhr, status, error) {
                    console.error(xhr.responseText);
                }
            });
        });

        // FAQ dropdown logic
        const faqQuestions = document.querySelectorAll('.faq-question');
        faqQuestions.forEach(question => {
            question.addEventListener('click', () => {
                const answer = question.nextElementSibling;
                answer.classList.toggle('active');
                question.classList.toggle('open');
            });
        });
    });
</script>

</body>
</html>