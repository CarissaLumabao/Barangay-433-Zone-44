<?php

require_once('phpexecution/uniretrieve.php');

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="server-css/server-dsh.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment-timezone/0.5.36/moment-timezone-with-data.min.js"></script>
    <link rel="icon" type="image/x-icon" href="server-css/pictures/Logo/brgylogo.svg">
    <title>Request</title>
</head>
<body>
    <div class="sidebar">
        <div id="sidebartopa">
            <a href="mainadmin-dashboard.php">
                <div id="sidebartopwimg" class="sidebartopwimg active">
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
                <div id="sidebartopwimg" class="sidebartopwimg">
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
                <div id="sidebartopwimg" class="sidebartopwimg">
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
    
    <script>
        $(document).ready(function(){
            var firstname = $('#firstname').text();
            var intials = firstname.charAt(0).toUpperCase();
            $('#profileimage').text(intials);
        });
    </script>

        <section id="for100vh">
            <div id="aboutsection" class="table-container">    
                <div class="notification-dropdown">
                    <button class="notification-toggle">Notifications</button>
                    <div class="notification-container">
                        <div class="notification-list" id="notificationList">
                            <!-- Notifications will be appended here dynamically -->
                        </div>
                    </div>
                </div>
                
                <h1 class="dashboard-title">MAIN SERVER DASHBOARD</h1>


                <div class="importantcontainer">
                    <div class="importanta">
                        <a class="importantcontaineractive" href="mainadmin-dashboard.php">REQUEST</a>
                        <a class="importantcontainernotactive" href="main-dashboard-onprocess.php">IN PROCESS</a>
                        <a class="importantcontainernotactive" href="main-dashboard-denied.php">DENIED</a>
                        <a class="importantcontainernotactive" href="main-dashboard-pickup.php">SCHEDULED</a>
                        <a class="importantcontainernotactive" href="main-dashboard-completed.php">COMPLETED</a>
                    </div>

                    <div class="search-container">
                        <img src="server-css/pictures/dashboard/search.svg" alt="search">
                        <input type="text" id="searchInput" onkeyup="searchTable()" placeholder="Search">
                    </div>
                </div>
            
                <table border="1" id="activity-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>REQUESTER</th>
                            <th>FILE NAME</th>
                            <th>PURPOSE</th>
                            <th>DATE REQUESTED</th>
                            <th>STATUS</th>
                            <th>ACTION</th>
                        </tr>
                    </thead>
                    <tbody id="tableBody">
                        <?php include 'phpexecution/fetchuser_activity.php'; ?>
                        <tr id="noResultRow" style="display: none;">
                            <td colspan="7">No result for <span class="thesearch" id="searchQuery"></span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>



    <script>
        $(document).ready(function() {
            $('.notification-toggle').click(function() {
                $('.notification-container').toggleClass('show');
            });
        
            // Close dropdown if user clicks outside of it
            $(document).on('click', function(event) {
                if (!$(event.target).closest('.notification-dropdown').length) {
                    $('.notification-container').removeClass('show');
                }
            });
        });
        
        function toggleActive(id) {
            var element = document.getElementById(id);
            element.classList.toggle('active');
        }    
        
        function searchTable() {
    var input = document.getElementById("searchInput");
    var filter = input.value.toUpperCase();
    var table = document.querySelector("table");
    var tr = document.getElementById("tableBody").getElementsByTagName("tr");
    var found = false;

    for (var i = 0; i < tr.length; i++) {
        var td = tr[i].getElementsByTagName("td");
        var display = "none";
        var rowContainsFilter = false;

        for (var j = 0; j < td.length; j++) {
            var cell = td[j];
            var text = cell.textContent || cell.innerText;
            var upperText = text.toUpperCase();

            // Remove previous highlights
            cell.innerHTML = text;

            if (upperText.indexOf(filter) > -1) {
                rowContainsFilter = true;
                found = true;

                // Highlight match
                var regex = new RegExp(`(${input.value})`, "gi");
                cell.innerHTML = text.replace(regex, "<mark>$1</mark>");
            }
        }

        tr[i].style.display = rowContainsFilter ? "" : "none";
    }

    // Handle "no results" row
    var noResultRow = document.getElementById("noResultRow");
    if (noResultRow) {
        if (!found && filter.trim() !== "") {
            noResultRow.style.display = "";
            document.getElementById("searchQuery").textContent = '"' + input.value + '"';
        } else {
            noResultRow.style.display = "none";
        }
    }
}

        
        function checkNotifications() {
            $.ajax({
                url: 'phpexecution/check_notifications.php',
                method: 'GET',
                success: function(response) {
                    try {
                        // Parse the JSON response
                        var notifications = response;
            
                        // Ensure notifications is an array
                        if (Array.isArray(notifications)) {
                            var notificationList = $('#notificationList');
            
                            notifications.forEach(function(notification) {
                                // Check if the notification already exists in the list to avoid duplicates
                                if (!notificationList.find(`#notification-${notification.id}`).length) {
                                    var notificationItem = `
                                        <div class="notification-item" id="notification-${notification.id}">
                                            <div class="notification-avatar"></div>
                                            <div class="notification-content">
                                                <p>${notification.message}</p>
                                                <span>${timeAgo(notification.timestamp)}</span>
                                            </div>
                                        </div>
                                    `;
                                    notificationList.append(notificationItem);
                                }
                            });
                        }
                    } catch (e) {
                        console.error("Failed to parse JSON response: ", e);
                        console.error("Response received: ", response);
                    }
                },
                error: function(xhr, status, error) {
                    console.error("AJAX error: ", status, error);
                }
            });

        }

        // Convert timestamp to a 'time ago' format
        function timeAgo(timestamp) {
            var now = moment.tz("Asia/Manila");
            var past = moment.tz(timestamp, "Asia/Manila");
            
            var secondsPast = now.diff(past, 'seconds');
            
            if (secondsPast < 60) {
                return `${Math.round(secondsPast)} seconds ago`;
            }
            if (secondsPast < 3600) {
                return `${Math.round(secondsPast / 60)} minutes ago`;
            }
            if (secondsPast <= 86400) {
                return `${Math.round(secondsPast / 3600)} hours ago`;
            }
            if (secondsPast > 86400) {
                var day = past.date();
                var month = past.format("MMM");
                var year = past.year() === now.year() ? "" : ` ${past.year()}`;
                return `${day} ${month}${year}`;
            }
        }

        // Poll for notifications every 3 seconds (for demonstration)
        setInterval(checkNotifications, 3000);

        // Initial check when page loads
        $(document).ready(function() {
            checkNotifications();
        });
    </script>
</body>
</html>