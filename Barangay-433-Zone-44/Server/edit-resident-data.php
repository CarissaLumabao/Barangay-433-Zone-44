<?php
require_once('phpexecution/uniretrieve.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="stylesheet" href="server-css/server-data.css" />
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="icon" type="image/x-icon" href="server-css/pictures/Logo/brgylogo.svg" />
    <title>Resident Data</title>
</head>

<body>
    <div class="sidebar">
        <div id="sidebartopa">
            <a href="server-dashboard.php">
                <div id="sidebartopwimg" class="sidebartopwimg">
                    <img src="server-css/pictures/sidebar/home.svg" alt="home" />
                    <span>Home</span>
                </div>
            </a>

            <a href="resident-data.php">
                <div id="sidebartopwimg" class="sidebartopwimg">
                    <img src="server-css/pictures/sidebar/folder.svg" alt="" />
                    <span>Resident Information</span>
                </div>
            </a>
            
            <a href="report.php">
                <div id="sidebartopwimg" class="sidebartopwimg" onclick="toggleActive('sidebartopwimg1')">
                    <img src="server-css/pictures/sidebar/bar_chart.svg" alt="home">
                    <span>Report</span>    
                </div>
            </a>

            <a href="server-profile.php">
                <div id="sidebartopwimg" class="sidebartopwimg">
                    <img src="server-css/pictures/sidebar/profile.svg" alt="Profile" />
                    <span>Profile</span>
                </div>
            </a>

            <a href="server-add-admin.php">
                <div id="sidebartopwimg" class="sidebartopwimg">
                    <img src="server-css/pictures/sidebar/addmin.svg" alt="Profile" />
                    <span>New Admin</span>
                </div>
            </a>

            <a href="edit_barangay_officials.php">
                <div id="sidebartopwimg" class="sidebartopwimg">
                    <img src="server-css/pictures/sidebar/teamwork.svg" alt="" />
                    <span>Barangay Officials</span>
                </div>
            </a>

            <a href="server-audit_trail.php">
                <div id="sidebartopwimg" class="sidebartopwimg">
                    <img src="server-css/pictures/sidebar/audit.svg" alt="Audit Trail" />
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
                <h5 id="firstname"><?php echo ucfirst($user['username']); ?></h5>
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

<!-- Table Header -->
<div class="table-container">
    <div class="table-header">
        <table id="activity-table-head">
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
                </tr>
            </thead>
        </table>
    </div>

    <div class="table-body">
        <table id="activity-table-body">
            <tbody>
                <?php include 'phpexecution/fetchuser.php'; ?>
                <tr id="noResultRow" style="display: none;">
                    <td colspan="11">No result for <span class="thesearch" id="searchQuery"></span></td>
                </tr>
            </tbody>
        </table>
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
    var filter = input.value.toUpperCase();
    var tbody = document.querySelector("#activity-table-body");
    var tr = tbody.getElementsByTagName("tr");
    var found = false;

    for (var i = 0; i < tr.length; i++) {
        // Skip the "no result" row
        if (tr[i].id === "noResultRow") continue;

        var td = tr[i].getElementsByTagName("td");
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

document.getElementById("saveExcelBtn").addEventListener("click", function () {
    let table = document.getElementById("activity-table-body");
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