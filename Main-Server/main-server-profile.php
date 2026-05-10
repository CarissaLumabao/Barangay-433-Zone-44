<?php

require_once('phpexecution/uniretrieve.php');

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="server-css/main-ad-profile.css"/>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
    <link rel="icon" type="image/x-icon" href="server-css/pictures/Logo/brgylogo.svg">
    <title>Server-Profile</title>
</head>
<body>
<div class="sidebar">
        <div id="sidebartopa">
            <a href="mainadmin-dashboard.php">
                <div id="sidebartopwimg" class="sidebartopwimg">
                    <img src="server-css/pictures/sidebar/homeactive.svg" alt="home">
                    <span>Home</span>    
                </div>
            </a>
            
            <a href="main-resident-data.php">
                <div id="sidebartopwimg" class="sidebartopwimg">
                    <img src="server-css/pictures/sidebar/folder.svg" alt="Profile" />
                    <span>Resident Information</span>
                </div>
            </a>
            
            <a href="main-report.php">
                <div id="sidebartopwimg" class="sidebartopwimg" onclick="toggleActive('sidebartopwimg1')">
                    <img src="server-css/pictures/sidebar/bar_chart.svg" alt="home">
                    <span>Report</span>    
                </div>
            </a>

            <a href="main-server-profile.php">
                <div id="sidebartopwimg" class="sidebartopwimg active">
                    <img src="server-css/pictures/sidebar/profile.svg" alt="Profile">
                    <span>Profile</span>   
                </div>
            </a>
            <a href="main-add-admin.php">
                <div id="sidebartopwimg" class="sidebartopwimg">
                    <img src="server-css/pictures/sidebar/addmin.svg" alt="Profile">
                    <span>New Admin</span>   
                </div>
            </a>

            <a href="main-edit_barangay_officials.php">
                <div id="sidebartopwimg" class="sidebartopwimg">
                    <img src="server-css/pictures/sidebar/teamwork.svg" alt="">
                    <span>Barangay Officials</span>   
                </div>
            </a>

            <a href="main-audit_trail.php">
                <div id="sidebartopwimg" class="sidebartopwimg">
                    <img src="server-css/pictures/sidebar/audit.svg" alt="Audit Trail">
                    <span>Audit Trail</span>   
                </div>
            </a> 
        </div>
        
        <div id="sidebarbottoma">
            <a href="phpexecution/endsession.php">
                <div id="sidebartopwimg" class="sidebartopwimg" onclick="toggleActive('sidebartopwimg4')">
                    <img src="server-css/pictures/sidebar/logout.svg" alt="Logout">
                    <span>Logout</span>  
                </div>
            </a>
        </div>

        <hr>

        <div id="profilebox">
            <div id="profileimage"></div>

            <div id="namebox">
                <h5 id="firstname"><?php echo ucfirst($_SESSION['server']['username']); ?></h5>
            </div>
        </div>
    </div>

 <section id="for100vh">
  <div id="aboutsection">
    <h1 class="dashboard-title">ADMIN PROFILE SETTINGS</h1>
    <p>Customize your account</p> 
    <!-- Centering wrapper -->
    <div class="form-center-wrapper">
      <form class="profile-form" id="profile-form">
        <div class="form-columns">
          <div class="left-column">
            <label for="username">Username</label>
            <input type="username" id="username" name="username" placeholder="Enter your username" value="<?php echo $user['username'];?>" required>

            <label for="email">Email</label>
            <input type="email" id="email" name="email" placeholder="Enter your email" value="<?php echo $user['email'];?>" required>
          </div>

          <div class="right-column">
            <label for="contact">Contact</label>
            <input type="phone_number" id="phone_number" name="phone_number" placeholder="Enter your contact number" value="<?php echo $user['phone_number'];?>" required>
           
             <label for="role">Admin Role</label>
            <input type="text" id="role" name="role" placeholder="Enter admin role" value="<?php echo $user['role']; ?>" required>
          </div>

        </div>

        <!-- Password section in separate container -->

       <h2>Password</h2>
        <div class="form-buttons">
            <button id="change-password-button" type="button" class="btn-password">Change Password</button>
            <button type="submit" class="btn-save">Save</button>
        </div>
      </form>
    </div>
  </div>
  
</section>

    <!-- Change Password Modal -->
    <div id="changePasswordModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <form id="change-password-form" action="phpexecution/change_password.php" method="POST">
                <h2>Change Password</h2>
                <div id="inp1">
                    <input type="hidden" id="username" name="username" style="width:40%;" placeholder="Enter your username" value="<?php echo $user['username'];?>" required>
                    <div id="inp1label">
                        <label for="current_password">Current Password</label>
                        <input type="password" id="current_password" name="current_password" placeholder="Enter your current password" required>
                    </div>
                </div>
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
                <button type="submit">Update Password</button>
            </form>
        </div>
    </div>
    
    <script>
         $(document).ready(function(){
            var firstname = $('#firstname').text();
            var intials = firstname.charAt(0);
            $('#profileimage').text(intials);
        });
    
        // Get modal element
        var modal = document.getElementById("changePasswordModal");

        // Get open modal button
        var btn = document.getElementById("change-password-button");

        // Get close button
        var span = document.getElementsByClassName("close")[0];

        // Listen for close click
        span.addEventListener('click', function() {
            modal.style.display = "none";
        });

        // Listen for outside click
        window.addEventListener('click', function(event) {
            if (event.target == modal) {
                modal.style.display = "none";
            }
        });
        // Save Profile AJAX
$('#profile-form').submit(function(event) {
    event.preventDefault(); // Prevent normal form submission
    
    var formData = {
        username: $('#username').val(),
        email: $('#email').val(),
        phone_number: $('#phone_number').val(),
        role: $('#role').val()
    };

    $.ajax({
        url: 'phpexecution/update_profile.php',
        type: 'POST',
        data: formData,
        success: function(response) {
            alert(response);
            if (response.trim() === 'Profile updated successfully.') {
                location.reload(); // Reload to reflect changes
            }
        },
        error: function(xhr, status, error) {
            alert('Error: ' + xhr.responseText);
        }
    });
});

        // Bind click event to open modal button
        $('#change-password-button').click(function() {
            $('#changePasswordModal').css('display', 'flex'); // Set display property using jQuery
        });
        
        $('#change-password-form').submit(function(event) {
            event.preventDefault();
            var formData = $(this).serialize();
            $.ajax({
                type: 'POST',
                url: 'phpexecution/update_admin_pass.php',
                data: formData,
                success: function(response) {
                    alert(response);
                    if (response.trim() === 'Successful') {
                         window.location.href = 'server-profile.php';
                    }
                },
                error: function(xhr, status, error) {
                    console.error(xhr.responseText);
                }
            });
        });
    </script>
    <style>
       #changePasswordModal{
            display:none;
            align-items: center; /* Center modal vertically */
            justify-content: center; /* Center modal horizontally */
            position: fixed; 
            z-index: 1; 
            left: 0;
            top: 0;
            width: 100%; 
            height: 100%; 
            overflow: auto; 
            background-color: rgba(0,0,0,0.4);
        }
        .modal {
            display: flex; /* Center modal */
            align-items: center; /* Center modal vertically */
            justify-content: center; /* Center modal horizontally */
            position: fixed; 
            z-index: 1; 
            left: 0;
            top: 0;
            width: 100%; 
            height: 100%; 
            overflow: auto; 
            background-color: rgba(0,0,0,0.4);
        }
        .modal-content {
            background-color: #fefefe;
            padding: 20px;
            border: 1px solid #888;
            width: 400px; /* Set modal width to 300px */
            box-shadow: 0 5px 15px rgba(0,0,0,.5);
            border-radius: 5px;
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
            position: relative;
        }
        .modal-content h2{
            margin-bottom:20px;
        }
        .modal-content button{
            width:100%;
        }
        .close {
            color: #aaa;
            position: absolute;
            top: 10px;
            right: 10px;
            font-size: 28px;
            font-weight: bold;
        }
        .close:hover,
        .close:focus {
            color: black;
            text-decoration: none;
            cursor: pointer;
        }
    </style>
</body>
</html>