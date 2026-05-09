<?php

require_once('phpexecution/checklogin.php');


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="server-css/server-login1.css">
    <link rel="icon" type="image/x-icon" href="server-css/pictures/Logo/logo.jpg">
    <title>Server-Login</title>
</head>
<style>
/* Forgot Password Modal Styles */
#forgotPasswordModal {
  display: none;
  position: fixed;
  z-index: 999;
  left: 0; top: 0;
  width: 100%; height: 100%;
  background-color: rgba(0, 0, 0, 0.6);
  justify-content: center;
  align-items: center;
}

.modal-content {
  background-color: #fff;
  padding: 25px;
  border-radius: 10px;
  width: 90%;
  max-width: 400px;
  position: relative;
  box-shadow: 0 5px 15px rgba(0,0,0,0.3);
  animation: slideDown 0.3s ease-out;
  display: flex;
  flex-direction: column;
}

@keyframes slideDown {
  from { transform: translateY(-20px); opacity: 0; }
  to { transform: translateY(0); opacity: 1; }
}

.modal-content h3 {
  margin-top: 25;
  margin-bottom: 25px;
  font-size: 30px;
}

.modal-content p {
  margin-bottom: 30px;
}

.modal-content input[type="email"] {
  width: 100%;
  padding: 13px;
  margin-bottom: 15px;
  border: 1px solid #ccc;
  border-radius: 6px;
  font-size: 15px;
}

.modal-content button[type="submit"] {
  background-color: #4CAF50;
  color: white;
  border: none;
  padding: 10px 20px;
  cursor: pointer;
  border-radius: 6px;
}

.modal-content button[type="submit"]:hover {
  background-color: #45a049;
}

.close-button {
  position: absolute;
  top: 10px;
  right: 15px;
  font-size: 22px;
  cursor: pointer;
}

#codeInputs {
  display: flex;
  justify-content: center;
  gap: 10px;
  margin-bottom: 25px;
}

.code-box {
  width: 40px;
  height: 50px;
  font-size: 24px;
  text-align: center;
  border: 2px solid #ccc;
  border-radius: 6px;
  outline: none;
  transition: border-color 0.2s;
  margin-bottom: 15px;
}

.code-box:focus {
  border-color: #4CAF50;
}

</style>

<body>
    <div id="navbar">
        <div id="navbarlogo">
            <img src="server-css/pictures/Logo/logo.jpg" alt="none.png">
            <h1>Barangay 433 Zone 44</h1>
        </div>
    </div>

    <section id="for100vh">
        
        <div id="aboutsection">
<form id="login-form" action="phpexecution/loginquery.php" method="POST">
    <img src="server-css/pictures/Logo/logo.jpg" alt="Logo">
    <h2>Sign in</h2>
    <p>Welcome back, Admin</p>

    <div id="inp1">
        <div id="inp1label">
            <label for="username">Email</label>
            <input type="text" id="username" name="username" placeholder="Enter your email" required>
        </div>
    </div>

    <div id="inp1">
        <div id="inp1label">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Enter your password" required>
        </div>
    </div>

    <div id="fgpw">
        <a href="#" id="openForgotModal">Forgot password?</a>
    </div>

    <button type="submit">Sign In</button>
</form>
        </div>
          <svg id="bottom-wave" viewBox="0 0 1440 320" preserveAspectRatio="none">
    <path fill="#a6d9d2" fill-opacity="0.5" d="M0,64L48,69.3C96,75,192,85,288,117.3C384,149,480,203,576,213.3C672,224,768,192,864,160C960,128,1056,96,1152,101.3C1248,107,1344,149,1392,170.7L1440,192L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path>
  </svg>
    </section>

<div id="forgotPasswordModal">
  <div class="modal-content">
    <span class="close-button" id="closeForgotModal">&times;</span>

    <!-- Step 1: Email Input -->
    <div id="stepEmail">
      <h3>Forgot Password</h3>
      <p>Please enter your email address to receive a verification code.</p>
      <input type="email" id="forgotEmail" placeholder="Enter your email" required>
      <input type="hidden" id="storedEmail">

      <button id="sendCodeBtn">Send Code</button>
    </div>

    <!-- Step 2: Code Verification -->
    <div id="stepCode" style="display:none;">
      <h3>Enter Verification Code</h3>
      <p>Enter the 6-digit code sent to your email.</p>
      <div id="codeInputs">
        <input maxlength="1" class="code-box" />
        <input maxlength="1" class="code-box" />
        <input maxlength="1" class="code-box" />
        <input maxlength="1" class="code-box" />
        <input maxlength="1" class="code-box" />
        <input maxlength="1" class="code-box" />
      </div>
      <button id="verifyCodeBtn">Verify</button>
    </div>

    <!-- Step 3: Reset Password -->
<div id="stepReset" style="display:none;">
  <h3>Reset Password</h3>
  <div id="inp1">
    <div id="inp1label">
      <label for="new_password">New Password</label>
      <input type="password" id="new_password" name="new_password" placeholder="Enter your new password" required>
    </div>
  </div>
  <div id="inp1">
    <div id="inp1label">
      <label for="confirm_new_password">Confirm New Password</label>
      <input type="password" id="confirm_new_password" name="confirm_new_password" placeholder="Confirm your new password" required>
    </div>
  </div>
  <button id="resetPasswordBtn">Reset Password</button>
</div>
  </div>
</div>

<script>
$(document).ready(function () {
  // Open the Forgot Password Modal
  $('#openForgotModal').click(function (e) {
    e.preventDefault();
    $('#forgotPasswordModal').fadeIn().css('display', 'flex');
  });

  // Close Modal
  $('#closeForgotModal').click(function () {
    $('#forgotPasswordModal').fadeOut();
    $('#stepEmail').show();
    $('#stepCode, #stepReset').hide();
  });

 // Send Code
$('#sendCodeBtn').click(function () {
  const email = $('#forgotEmail').val().trim();
  if (!email) return alert("Please enter your email.");

  $.post('phpexecution/forgotpassword.php', { forgot_email: email }, function (response) {
    alert(response);

    $('#storedEmail').val(email); // Save email to hidden field
    $('#stepEmail').hide();
    $('#stepCode').show();
  }).fail(function () {
    alert("Server error.");
  });
});

// Verify Code
$('#verifyCodeBtn').click(function () {
  const code = $('.code-box').map(function () {
    return $(this).val().trim();
  }).get().join('');

  if (code.length !== 6) return alert("Enter the full 6-digit code.");

  const email = $('#storedEmail').val();

  $.post('phpexecution/verify_code.php', {
    code: code,
    email: email
  }, function (response) {
    if (response.trim() === 'valid') {
      $('#stepCode').hide();
      $('#stepReset').show();
    } else {
      alert("Invalid code.");
    }
  }).fail(function () {
    alert("Server error during verification.");
  });
});

  // Reset Password
$('#resetPasswordBtn').click(function () {
  const pass = $('#new_password').val();
  const confirm = $('#confirm_new_password').val();

  if (pass !== confirm) return alert("Passwords do not match.");

  $.post('phpexecution/reset_pass.php', {
    password: pass,
    confirm_password: confirm
  }, function (response) {
    alert(response);
    $('#forgotPasswordModal').fadeOut();
  });
});

  // Move to next input automatically
  $('.code-box').on('input', function () {
    if (this.value.length === 1) $(this).next('.code-box').focus();
  });

  $('#login-form').submit(function(event) {
  event.preventDefault();
  var formData = $(this).serialize();
  $.ajax({
    type: 'POST',
    url: 'phpexecution/loginquery.php',
    data: formData,
    success: function(response) {
      var role = response.trim().toLowerCase();

      if (role === 'admin') {
        window.location.href = '/Server/server-dashboard.php';
      } else if (role === 'superadmin') {
        window.location.href = '/Main-Server/mainadmin-dashboard.php';
      } else {
        alert('Login failed: ' + response);
      }
    },
    error: function(xhr, status, error) {
      console.error(xhr.responseText);
    }
  });
});

});
</script>


</body>
</html>