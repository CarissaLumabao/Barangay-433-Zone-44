<?php
require_once('phpexecution/uniretrieve.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="server-css/server-audit1.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment-timezone/0.5.36/moment-timezone-with-data.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
    <link rel="icon" type="image/x-icon" href="server-css/pictures/Logo/brgylogo.svg">
    <title>Server Audit Trail</title>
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
                <div id="sidebartopwimg" class="sidebartopwimg active">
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
        <div id="aboutsection" class="audit">
            
            <div class="notification-dropdown">
                <button class="notification-toggle">Notifications</button>
                    <div class="notification-container">
                        <div class="notification-list" id="notificationList">
                        </div>
                    </div>
            </div>
            
            <div class="h1button">
                <h1 class="dashboard-title">AUDIT TRAIL</h1>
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
        margin-left: 0px;
    ">
        <img src="server-css/pictures/sidebar/report_save.svg" alt="save" style="width: 16px; height: 16px;" />
        Save
    </button>
    </div>

   <div class="table-wrapper">
    <table id="audittable">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>File Code</th>
                <th>File ID</th>
                <th>Status</th>
                <th>Timestamp</th>
                <th>Date Issued</th>
                <th>Reason</th>
                <th>Denied By</th>
                <th>Reference Number</th>
                <th>Admin Name</th>
                <th>Admin Position</th>
                <th>Approved By</th>
            </tr>
        </thead>
        <tbody>
            <?php include 'phpexecution/fetchuser_activity-audit.php'; ?>
        </tbody>
    </table>
</div>
    </section>
    
    <script>
document.getElementById("saveExcelBtn").addEventListener("click", function () {
  let table = document.getElementById("audittable");
  let workbook = XLSX.utils.table_to_book(table, { sheet: "Audit Log" });

  // OPTIONAL: Auto-fit columns to avoid ######
  const worksheet = workbook.Sheets["Audit Log"];
  const range = XLSX.utils.decode_range(worksheet['!ref']);
  const columnWidths = [];

  for (let C = range.s.c; C <= range.e.c; ++C) {
    columnWidths.push({ wch: 20 }); // Set column width to 20 characters
  }

  worksheet['!cols'] = columnWidths;

  XLSX.writeFile(workbook, "audit_log.xlsx");
});
function searchTable() {
    var input = document.getElementById("searchInput");
    var filter = input.value.toUpperCase();
    var table = document.getElementById("audittable");
    var tr = table.getElementsByTagName("tr");
    let found = false;

    for (let i = 1; i < tr.length; i++) {
        let tds = tr[i].getElementsByTagName("td");
        let rowContainsFilter = false;

        for (let j = 0; j < tds.length; j++) {
            let td = tds[j];
            let text = td.textContent || td.innerText;
            let upperText = text.toUpperCase();

            // Reset previous highlights
            td.innerHTML = text;

            if (upperText.indexOf(filter) > -1) {
                rowContainsFilter = true;

                // Highlight match
                const regex = new RegExp(`(${input.value})`, "gi");
                td.innerHTML = text.replace(regex, "<mark>$1</mark>");
            }
        }

        tr[i].style.display = rowContainsFilter ? "" : "none";
        if (rowContainsFilter) found = true;
    }
}
        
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
