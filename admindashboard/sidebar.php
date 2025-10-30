
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Styled Sidebar</title>
   
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inria+Serif:ital,wght@0,300;0,400;0,700;1,300;1,400;1,700&display=swap');
    </style>
 <!-- Correct FontAwesome CDN -->
 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body {
            margin: 0;
            font-family: "Inria Serif", serif;
            background-color: #f4f4f4;
        }


.sidebar {
    width: 270px;
    background-color: #008080;
    color: white;
    position: relative;
    left: 0;
    top: 0;
    padding: 15px;
    height: 200vh;
       
       /* height: 2000vh;*/
 

}





        /* .sidebar {
            width: 270px;
            
            height: 200vh;
            background-color: #008080;
            color: white;
            position: relative;
            left: 0;
            top: 0;
            padding: 15px;
       
        } Black Vertical Line */
        
        /* .sidebar {

            
            width: 250px;
            height: 200vh;
            background-color: #008080;
            color: white;
            padding: 15px;
        } */
        .sidebar h2 {
            font-size: 18px;
            margin-bottom: 15px;
            padding-bottom: 10px;
            background-color: #006666;
            padding: 10px;
            border-radius: 0px;
        }
        .menu-item {
            font-size: 16px;
            padding: 10px;
            display: flex;
            align-items: center;
            cursor: pointer;
            border-radius: 0px;
            margin-bottom: 5px;
            text-decoration: none;
            color: white;
        }
        .menu-item i {
            margin-right: 10px;
        }
        .menu-item:hover, .menu-item.active {
            background-color:rgb(255, 255, 255);
            color: #008080;
        }
        .sub-menu {
            padding-left: 20px;
        }
        .admin-btn {
            width: 100%;
            background-color: #ff6b5a;
            color: white;
            border: none;
            padding: 12px;
            text-align: center;
            font-size: 16px;
            border-radius: 5px;
            margin-top: 20px;
            cursor: pointer;
            margin-bottom: 30px;
        }
       




    </style>
</head>
<body>
    <div class="sidebar">
        <h2>Main Menu</h2>
        <a href="../dashboard/dashboard.php" class="menu-item"><i class="fas fa-home"></i> Dashboard</a>
        <a href="../calender/managedeadlines.php" class="menu-item"><i class="fas fa-calendar-day"></i>Calender & Deadlines</a>
       
        <a href="../contactus/managequeries.php" class="menu-item"><i class="fas fa-phone-alt"></i> Inbox</a>

        <h2>Merit Management</h2>
        <a href="../meritmanagement/setmeritcriteria.php" class="menu-item"><i class="fas fa-trophy"></i> Set Merit Criteria</a>
        <a href="../meritmanagement/displaymeritlist.php" class="menu-item"><i class="fas fa-list-ol"></i> View Merit List</a>

    

        <h2>Content Management</h2>
        <a href="../program/manageprogram.php" class="menu-item"><i class="fas fa-cogs"></i> Manage Program</a>
        <a href="../gallery/managegallery.php" class="menu-item"><i class="fas fa-image"></i> Manage Gallery</a>
        <a href="../policy/managepolicy.php" class="menu-item"><i class="fas fa-file-alt"></i> Manage Policy</a>
        <a href="../news/managenews.php" class="menu-item"><i class="fas fa-newspaper"></i> Manage News</a>
        <a href="../faq/managefaq.php" class="menu-item"><i class="fas fa-question-circle"></i> Manage FAQs</a>
       
        
        <!-- <button class="admin-btn"><i class="fas fa-user"></i><a href="../profile_mng/edit_p.php"> Hi Admin!</a></button> -->
     <?php include_once('../profile_mng/profile_btn.php'); ?> 
    
    </div>
  

    <script>


    const profileBtn = document.getElementById("profileBtn");
    const profileDropdown = document.getElementById("profileDropdown");

    // Toggle dropdown on button click
    profileBtn.addEventListener("click", function (event) {
        event.stopPropagation(); // stop bubbling
        profileDropdown.classList.toggle("show");
    });

    // Close dropdown when clicking outside
    document.addEventListener("click", function (event) {
        if (!profileBtn.contains(event.target) && !profileDropdown.contains(event.target)) {
            profileDropdown.classList.remove("show");
        }
    });





        // JavaScript to highlight the active menu item
        const menuItems = document.querySelectorAll('.menu-item');
        menuItems.forEach(item => {
            item.addEventListener('click', function () {
                menuItems.forEach(i => i.classList.remove('active')); // Remove active class from all items
                this.classList.add('active'); // Add active class to the clicked item
            });
        });
    </script>
</body>
</html>
