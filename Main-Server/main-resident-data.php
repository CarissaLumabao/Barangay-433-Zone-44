<?php
require_once('phpexecution/uniretrieve.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="stylesheet" href="server-css/server-data1.css" />
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="icon" type="image/x-icon" href="server-css/pictures/Logo/brgylogo.svg" />
    <title>Resident Data</title>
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
                <div id="sidebartopwimg" class="sidebartopwimg active">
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
                    <img src="server-css/pictures/sidebar/logout.svg" alt="Logout" />
                    <span>Logout</span>
                </div>
            </a>
        </div>

        <hr/>

        <div id="profilebox">
            <div id="profileimage"></div>

            <div id="namebox">
                <h5 id="firstname"><?php echo ucfirst($_SESSION['server']['username']); ?></h5>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function () {
            var firstname = $("#firstname").text();
            var intials = firstname.charAt(0).toUpperCase();
            $("#profileimage").text(intials);
        });
    </script>

<section id="for100vh">
    <div id="aboutsection">
            

        <div class="h1button">
            <h1 class="dashboard-title">RESIDENT INFORMATION</h1>
        </div>
    <div class="importantcontainer">
            <div class="search-container">
                <img src="server-css/pictures/dashboard/search.svg" alt="search">
                <input type="text" id="searchInput" onkeyup="searchTable()" placeholder="Search">
            </div>

            <button id="saveExcelBtn" style="
        background-color: #04AA6D;
        color: white;
        border: none;
        padding: 12px 12px;
        border-radius: 4px;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 17px;
        margin-left: 15px;
        margin-top: 20px;
    ">
        <img src="server-css/pictures/sidebar/report_save.svg" alt="save" style="width: 16px; height: 16px;" />
        Save
    </button>
    </div>

<div class="table-container">
  <div class="scroll-wrapper">
    <div class="table-body">
      <table class="activity-table">
        <thead>
          <tr>
            <th>ID</th>
            <th>Last Name</th>
            <th>First Name</th>
            <th>Middle Name</th>
            <th>Contact</th>
            <th>Email</th>
            <th>Birthdate</th>
            <th>Age</th>
            <th>Gender</th>
            <th>Address</th>
            <th>City</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php include 'phpexecution/fetchuser.php'; ?>
          <tr id="noResultRow" style="display: none;">
            <td colspan="12">No result for <span class="thesearch" id="searchQuery"></span></td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</div>

<div>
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
    var filter = input.value.toLowerCase();
    var table = document.querySelector(".activity-table"); // updated selector
    var rows = table.getElementsByTagName("tr");

    for (var i = 1; i < rows.length; i++) { // start from 1 to skip the header
        var row = rows[i];
        var cells = row.getElementsByTagName("td");
        var found = false;

        for (var j = 0; j < cells.length; j++) {
            if (cells[j]) {
                var textValue = cells[j].textContent || cells[j].innerText;
                if (textValue.toLowerCase().indexOf(filter) > -1) {
                    found = true;
                    break;
                }
            }
        }

        row.style.display = found ? "" : "none";
    }
}


document.getElementById("saveExcelBtn").addEventListener("click", function () {
    let table = document.getElementById("activity-table");
    let html = table.outerHTML;

    let url = 'data:application/vnd.ms-excel,' + escape(html); // Excel MIME type
    let link = document.createElement("a");
    link.href = url;
    link.download = 'resident_data.xls';
    link.click();
});
        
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

        $(document).ready(function() {
    // Enable editing on "Edit"
    $(document).on('click', '.editBtn', function() {
        const row = $(this).closest('tr');
        row.find('td[contenteditable]').attr('contenteditable', 'true').addClass('editing');
        row.find('.editBtn').hide();
        row.find('.saveBtn').show();
    });

    // Save changes
    $(document).on('click', '.saveBtn', function() {
        const row = $(this).closest('tr');
        const id = row.data('id');
        const cells = row.find('td');
        
        const updatedData = {
            id: id,
            last_name: cells.eq(1).text(),
            first_name: cells.eq(2).text(),
            mid_name: cells.eq(3).text(),
            contact: cells.eq(4).text(),
            email: cells.eq(5).text(),
            birthdate: cells.eq(6).text(),
            age: cells.eq(7).text(),
            sex: cells.eq(8).text(),
            address: cells.eq(9).text(),
            city: cells.eq(10).text()
        };

        $.ajax({
            url: 'phpexecution/update_resident.php',
            method: 'POST',
            data: updatedData,
            success: function(response) {
                alert(response);
                row.find('td[contenteditable]').attr('contenteditable', 'false').removeClass('editing');
                row.find('.editBtn').show();
                row.find('.saveBtn').hide();
            },
            error: function() {
                alert("Error updating data.");
            }
        });
    });
});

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