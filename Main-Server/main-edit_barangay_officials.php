<?php
require_once('phpexecution/uniretrieve.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="server-css/server-officials2.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment-timezone/0.5.36/moment-timezone-with-data.min.js"></script>
    <link rel="icon" type="image/x-icon" href="server-css/pictures/Logo/brgylogo.svg">
    <title>Barangay Officials</title>
    <link rel="stylesheet" href="css/aboutus.css">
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
                <div id="sidebartopwimg" class="sidebartopwimg active">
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
                <img src="server-css/pictures/sidebar/logout.svg" alt="logout">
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
    var initials = firstname.charAt(0).toUpperCase();
    $('#profileimage').text(initials);
});
</script>

<section id="for100vh">
    <div id="aboutsection" class="officials">
        <h1 class="dashboard-title">BARANGAY OFFICIALS</h1>
<table border="1" id="officialsTable">
    <tr>
        <th>Name</th>
        <th>Position</th>
        <th>Photo</th> 
        <th>Action</th>
    </tr>
    <?php while ($row = $result->fetch_assoc()) { ?>
        <tr>
            <form action="update_barangay_officials.php" method="POST" enctype="multipart/form-data">
                <td><input type="text" name="name" value="<?php echo htmlspecialchars($row['name']); ?>" required></td>
                <td><input type="text" name="position" value="<?php echo htmlspecialchars($row['position']); ?>" required></td>
                <td>
                    <div class="icon-container"> <img src="server-css/pictures/Logo/eye.svg" class="view-photo-icon"
                             data-photo-path="/Server/uploads/<?php echo htmlspecialchars($row['photo']); ?>"
                             alt="View Photo" style="cursor: pointer; width: 27px; height: 27px;">
                        <input type="hidden" name="photo" value="<?php echo htmlspecialchars($row['photo']); ?>">
                        <input type="file" name="newPhoto" style="display: none;" onchange="previewImage(this)">
                        <img src="server-css/pictures/Logo/change.svg" class="change-photo-icon"
                             alt="Change Photo" style="cursor: pointer; width: 29px; height: 29px;">
                    </div> </td>
                <td>
                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                    <button type="submit">Update</button>
                    <button type="button" onclick="deleteOfficials(<?php echo $row['id']; ?>, this)">Delete</button>
                </td>
            </form>
        </tr>
    <?php } ?>
</table>

        <div id="photoModal" class="modal">
            <div class="modal-content">
                <span class="close">&times;</span>
                <img id="modalPhoto" src="" alt="Barangay Official Photo">
            </div>
        </div>

        <button type="button" onclick="addSlot()" id="addSlotBtn">Add Slot</button>
    </div>
</section>

    <style>
        /* Modal (Popup) Styles */
.modal {
    display: none; /* Change this from 'flex' to 'none' */
    position: fixed;
    z-index: 1000;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    overflow: auto;
    background-color: rgba(0,0,0,0.7);
    /* Remove 'display: flex;' from here */
    justify-content: center; /* Keep these for when JS sets display to flex */
    align-items: center;   /* Keep these for when JS sets display to flex */
}

.modal-content {
    background-color: #fefefe;
    padding: 20px;
    border: 1px solid #888;
    width: 80%;
    max-width: 700px;
    box-shadow: 0 4px 8px 0 rgba(0,0,0,0.2),0 6px 20px 0 rgba(0,0,0,0.19);
    animation-name: animatetop;
    animation-duration: 0.4s;
    position: relative;
    text-align: center;
}

.modal-content img {
    max-width: 100%;
    height: auto;
    display: block;
    margin: 0 auto;
}

.icon-container {
    display: flex; 
    justify-content: center; 
    align-items: center; 
    gap: 10px;

}
/* Close Button */
.close {
    color: #aaa;
    position: absolute;
    top: 10px;
    right: 20px;
    font-size: 28px;
    font-weight: bold;
    cursor: pointer;
}

.close:hover,
.close:focus {
    color: black;
    text-decoration: none;
    cursor: pointer;
}

/* Add Animation */
@keyframes animatetop {
    from {top: -300px; opacity: 0}
    to {top: 0; opacity: 1}
}

#addSlotBtn {
    background-color: #04AA6D;
    color: white;
    border: none;
    padding: 20px 20px;
    font-size: 20px;
    cursor: pointer;
    margin-top: 10px;
    display: block;
}

#addSlotBtn:hover {
    background-color:rgb(8, 161, 105);
}
    </style>

<script>

$(document).ready(function(){
    var firstname = $('#firstname').text();
    var initials = firstname.charAt(0).toUpperCase();
    $('#profileimage').text(initials);
});

document.addEventListener('DOMContentLoaded', function() {
    // Get the modal, the image inside it, and the close button
    const photoModal = document.getElementById("photoModal");
    const modalPhoto = document.getElementById("modalPhoto");
    const closeBtn = document.getElementsByClassName("close")[0];


    if (closeBtn) { 
        closeBtn.onclick = function() {
            photoModal.style.display = "none";
        };
    }


    window.onclick = function(event) {
        if (event.target == photoModal) {
            photoModal.style.display = "none";
        }
    };


    document.querySelectorAll('.change-photo-icon').forEach(icon => {
        icon.addEventListener('click', function() {
            // Find the hidden file input in the same table cell and trigger its click
            const fileInput = this.previousElementSibling; // The hidden file input is immediately before the icon
            if (fileInput && fileInput.type === 'file') {
                fileInput.click();
            }
        });
    });

    document.querySelectorAll('.view-photo-icon').forEach(icon => {
        icon.addEventListener('click', function() {
            const photoPath = this.getAttribute('data-photo-path');
            viewPhoto(photoPath);
        });
    });
});


function viewPhoto(photoPath) {
    const photoModal = document.getElementById("photoModal"); 
    const modalPhoto = document.getElementById("modalPhoto"); 

    if (!photoModal || !modalPhoto) {
        console.error("Modal elements not found. Check HTML structure and script loading order.");
        alert("Error: Photo viewer is not set up correctly.");
        return;
    }

    if (photoPath) {
        if (photoPath.startsWith('data:')) {
            modalPhoto.src = photoPath; // Set the image source
            photoModal.style.display = "flex"; // Show the modal (using flex for centering)
        } else if (photoPath.includes('default.png') || photoPath === '/Server/uploads/') {
            alert('No specific photo uploaded yet. This is a placeholder or no photo is assigned.');
        } else if (photoPath !== '') {
            modalPhoto.src = photoPath; // Set the image source
            photoModal.style.display = "flex"; // Show the modal
        } else {
            alert('No photo available for viewing. Please upload one.');
        }
    } else {
        alert('Photo path not found.');
    }
}

// Preview uploaded image immediately (updates the data-photo-path for the eye icon)
function previewImage(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            let eyeIcon = input.closest('td').querySelector('.view-photo-icon');
            if (eyeIcon) {
                eyeIcon.setAttribute('data-photo-path', e.target.result);
            }
        };
        reader.readAsDataURL(input.files[0]);
    }
}

// Add a new slot dynamically
function addSlot() {
    let table = document.getElementById("officialsTable");
    let row = table.insertRow(-1);

    row.innerHTML = `
        <form action="save_barangay_officials.php" method="POST" enctype="multipart/form-data">
            <td><input type="text" name="name" placeholder="Enter Name" required></td>
            <td><input type="text" name="position" placeholder="Enter Position" required></td>
            <td>
                <div class="icon-container"> <img src="server-css/pictures/Logo/eye.svg" class="view-photo-icon" data-photo-path="" alt="View Photo" style="cursor: pointer; width: 24px; height: 24px;">
                    <input type="hidden" name="photo" value="">
                    <input type="file" name="newPhoto" style="display: none;" onchange="previewImage(this)">
                    <img src="server-css/pictures/Logo/change.svg" class="change-photo-icon" alt="Change Photo" style="cursor: pointer; width: 27px; height: 27px;">
                </div> </td>
            <td>
                <button type="submit" class="saveBtn">Save</button>
                <button type="button" onclick="this.closest('tr').remove()">Cancel</button>
            </td>
        </form>
    `;

    // Attach click event listener for the newly created eye icon
    row.querySelector('.view-photo-icon').addEventListener('click', function() {
        const photoPath = this.getAttribute('data-photo-path');
        viewPhoto(photoPath);
    });

    // Attach click event listener for the newly created change icon
    row.querySelector('.change-photo-icon').addEventListener('click', function() {
        const fileInput = this.previousElementSibling; // The hidden file input is immediately before the change icon
        if (fileInput && fileInput.type === 'file') {
            fileInput.click();
        }
    });
}

// Delete official (from database)
function deleteOfficials(id, button) {
    if (confirm("Are you sure you want to delete this official?")) {
        fetch("delete_barangay_officials.php?id=" + id, {
            method: "GET"
        })
        .then(response => response.text())
        .then(data => {
            if (data.trim() === "success") {
                button.closest("tr").remove();
                alert('Official deleted successfully!');
            } else {
                alert("Failed to delete: " + data);
            }
        })
        .catch(error => console.error("Error:", error));
    }
}

// Save new added official (and existing ones via update form)
document.addEventListener("click", function(event) {
    if (event.target.classList.contains("saveBtn") || (event.target.type === "submit" && event.target.closest("form"))) {
        event.preventDefault(); // Prevent default form submission

        let form = event.target.closest("form");
        if (!form) return;

        let formData = new FormData(form);

        const fileInput = form.querySelector('input[name="newPhoto"]');
        if (fileInput && fileInput.files[0]) {
            formData.set("photo", fileInput.files[0]);
        } else {
            const existingPhotoValue = form.querySelector('input[name="photo"]').value;
            formData.set("photo", existingPhotoValue);
        }
        formData.delete("newPhoto");

        let actionUrl = form.action;

        fetch(actionUrl, {
            method: "POST",
            body: formData
        })
        .then(response => response.text())
        .then(data => {
            if (data.trim() === "success") {
                alert("Operation successful!");
                location.reload();
            } else {
                alert("Error: " + data);
            }
        })
        .catch(error => console.error("Error:", error));
    }
});
</script>

</body>
</html>
