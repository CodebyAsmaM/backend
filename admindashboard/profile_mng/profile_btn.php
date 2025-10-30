<?php
 include_once('../../adminlogin_signup/sessioncheck.php'); 
 include_once 'dbconnection.php';
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>APPLICATION FORM</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<!-- Linking Google Font Link For Icons -->
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
<style>
.profile-wrapper {
    position: relative;
    min-width: 220px;
}
.profile-button {
    margin-top: 20px;
    width: 100%;
    height: 60px;
    background: #ff5d35ff;  /* teal gradient */
    color: white;
    font-size: 15px;
    font-family: "Inria Serif", serif;
    font-weight: 500;
    border: none;
    border-radius: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10%;
    cursor: pointer;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    transition: background 0.3s ease, transform 0.2s ease;
    align-self: stretch;
}
.profile-button:hover {
    background: #ff6c47ff; /* hover teal */
    transform: translateY(-2px);
}
.dropdown {
    position: absolute;
    bottom: 110%;
    right: 0;
    background: #fff;
    color: #333;
    border-radius: 12px;
    width: 100%;
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
    display: none;
    flex-direction: column;
    overflow: hidden;
    z-index: 10;
}
.dropdown.show {
    display: flex;
    animation: fadeIn 0.3s ease;
}
.dropdown .user-info {
    padding: 16px;
    background-color: #fafafa;
    border-bottom: 1px solid #eee;
}
.dropdown .user-info h4 {
    margin: 0;
    font-size: 16px;
    font-weight: 600;
}
.dropdown .user-info p {
    margin: 4px 0 0;
    font-size: 12px;
    color: #666;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    max-width: 100%;
}
.dropdown a {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 12px 18px;
    text-decoration: none;
    color: #008080;  /* default teal text */
    transition: background 0.2s ease, color 0.2s ease;
    font-size: 14px;
}
.dropdown a .material-symbols-outlined {
    font-size: 20px;
    color: #008080;   /* default teal icon */
}
.dropdown a:hover {
    background: #f3f3f3;
    color: #008080;   /* hover text teal */
}
.dropdown a:hover .material-symbols-outlined {
    color: #008080;   /* hover icon teal */
}
.sidebar.collapsed .profile-button span:last-child {
    display: none;
}
.sidebar.collapsed .profile-wrapper {
    min-width: auto;
    width: 100%;
}
.sidebar.collapsed .profile-button {
    justify-content: center;
    padding: 12px;
}
.sidebar.collapsed .profile-wrapper .dropdown {
    width: auto; 
    min-width: 220px;
    left: 100%;
    transform: translateX(-50%);
}
</style>
</head>

<body>
<div class="profile-wrapper">
    <button class="profile-button" id="profileBtn"> 
        <span class="material-symbols-outlined" style="color: white">account_circle</span> 
        <span style="color: white; font-family: Inria Serif, serif; width: 20%;  white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
            <?php echo $_SESSION['user'] ?>
        </span> 
    </button>
    <div class="dropdown" id="profileDropdown">
        <div class="user-info">
            <h4 title="<?php echo $_SESSION['user'] ?>"><?php echo $_SESSION['user'] ?></h4>
            <p title="<?php echo $_SESSION['email'] ?>"><?php echo $_SESSION['email'] ?></p>
        </div>
        <a href="../profile_mng/edit_p.php"> 
            <span class="material-symbols-outlined">edit</span>Edit Profile 
        </a> 
        <a href="../profile_mng/logout.php"> 
            <span class="material-symbols-outlined">logout</span>Logout 
        </a> 
    </div>
</div>

<script>
    const profileBtn = document.getElementById("profileBtn");
    const profileDropdown = document.getElementById("profileDropdown");

    // Toggle dropdown on button click
    profileBtn.addEventListener("click", function (event) {
        event.stopPropagation();
        profileDropdown.classList.toggle("show");
    });

    // Close dropdown when clicking outside
    document.addEventListener("click", function (event) {
        if (!profileBtn.contains(event.target) && !profileDropdown.contains(event.target)) {
            profileDropdown.classList.remove("show");
        }
    });
</script>
</body>
</html>
