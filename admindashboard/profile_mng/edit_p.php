<?php
include '../../adminlogin_signup/sessioncheck.php';
include_once 'dbconnection.php';
//include_once 'check_session.php';
//include_once 'sessioncheck.php';
$id = $_SESSION['id'];
$success = $_SESSION[ 'success_msg' ] ?? '';
$error = $_SESSION[ 'error_msg' ] ?? '';
$verifyMsg = $_SESSION[ 'verify_msg' ] ?? '';

unset( $_SESSION[ 'success_msg' ], $_SESSION[ 'error_msg' ], $_SESSION[ 'verify_msg' ] );

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<title>Edit Profile</title>
<link href="https://fonts.googleapis.com/css2?family=Inria+Serif&family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet" />
<style>
* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
    font-family: 'Inter', sans-serif;
}
body {
    background-color: #fafafa;
    padding: 50px;
    display: flex;
    justify-content: center;
}
.edit-profile-form {
    width: 100%;
    max-width: 500px;
    padding: 40px;
    background: white;
    border: 1px solid #ddd;
    border-radius: 20px;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.05);
}
.edit-profile-form h2 {
    font-family: 'Inria Serif', serif;
    font-size: 28px;
    font-weight: 400;
    margin-bottom: 30px;
    color: #222;
    text-align: center;
}
.form-group {
    margin-bottom: 20px;
    position: relative;
}
.form-group label {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 14px;
    font-weight: 600;
    margin-bottom: 8px;
    color: #444;
}
.form-group label .material-symbols-outlined {
    font-size: 18px;
    /* color: #7b0000; */
color: #008080;
}
.form-group input {
    width: 100%;
    padding: 12px 16px;
    border: 1px solid #ccc;
    border-radius: 10px;
    font-size: 14px;
    transition: border-color 0.2s;
}
.form-group input:focus {
    border-color: #008080;
    outline: none;
}
.edit-icon {
    position: absolute;
    right: 10px;
    top: 40px;
    cursor: pointer;
    font-size: 18px;
    color: #008080;
}
.action-buttons {
    display: flex;
    justify-content: space-between;
    gap: 15px;
    margin-top: 30px;
}
.action-buttons button {
    flex: 1;
    padding: 12px;
    font-size: 14px;
    border: none;
    border-radius: 10px;
    cursor: pointer;
    transition: background-color 0.2s;
}
.save-btn {
    background-color: #008080;
    color: white;
}
.save-btn:hover {
    background-color: #008190;
}
.cancel-btn {
    background-color: #eee;
    color: #333;
}
.cancel-btn:hover {
    background-color: #ddd;
}
.modal {
    display: none;
    position: fixed;
    z-index: 1000;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.5);
}
.modal-content {
    background-color: white;
    margin: 10% auto;
    padding: 20px;
    width: 400px;
    border-radius: 10px;
    position: relative;
}
.modal-content h3 {
    font-family: 'Inria Serif', serif;
    font-weight: 400;
    color: #222;
    text-align: center;
    margin-bottom: 15px;
}
.close-modal {
    position: absolute;
    top: 10px;
    right: 15px;
    font-size: 18px;
    cursor: pointer;
}
.otp-inputs {
    display: flex;
    justify-content: space-between;
    gap: 5px;
}
.otp-inputs input {
    width: 40px;
    height: 40px;
    font-size: 18px;
    text-align: center;
    border: 1px solid #ccc;
    border-radius: 6px;
}
.loading {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-top: 10px;
}
.spinner {
    width: 18px;
    height: 18px;
    border: 3px solid #ccc;
    border-top-color: #008080;
    border-radius: 50%;
    animation: spin 1s linear infinite;
}
@keyframes spin {
to {
transform: rotate(360deg);
}
}
.timer {
    font-size: 14px;
    margin-top: 10px;
    color: #555;
    text-align: center;
}
.result-animation {
    display: none;
    position: absolute;
    top: 30%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 80px;
    height: 80px;
    z-index: 1000;
    animation: popIn 0.4s ease;
}
@keyframes popIn {
from {
transform: scale(0.5) translate(-50%, -50%);
opacity: 0;
}
to {
transform: scale(1) translate(-50%, -50%);
opacity: 1;
}
}
.result-animation.success::before {
    content: '';
    width: 40px;
    height: 20px;
    border-left: 4px solid green;
    border-bottom: 4px solid green;
    transform: rotate(-45deg);
    position: absolute;
    left: 20px;
    top: 30px;
    animation: drawTick 0.6s ease-out;
}
@keyframes drawTick {
0% {
width: 0;
height: 0;
opacity: 0;
}
100% {
width: 40px;
height: 20px;
opacity: 1;
}
}
.result-animation.error::before, .result-animation.error::after {
    content: '';
    position: absolute;
    width: 40px;
    height: 4px;
    background-color: red;
    top: 38px;
    left: 20px;
    border-radius: 2px;
    opacity: 0;
    animation: crossFade 0.6s forwards;
}
.result-animation.error::before {
    transform: rotate(45deg);
}
.result-animation.error::after {
    transform: rotate(-45deg);
}
@keyframes crossFade {
from {
width: 0;
opacity: 0;
}
to {
width: 40px;
opacity: 1;
}
}
</style>
</head>
<body>
<form class="edit-profile-form" method="post" action="update_profile.php" autocomplete="off">
    <h2>Edit Profile</h2>
    <?php if ($success): ?>
    <div style="color:green;margin-bottom:10px;"> <?php echo $success; ?> </div>
    <?php  endif; ?>
    <?php  if ($error): ?>
    <div style="color:red;margin-bottom:10px;"> <?php echo $error; ?> </div>
    <?php endif; ?>
    <?php if ($verifyMsg): ?>
    <div style="margin-bottom:10px; color: <?php echo (stripos($verifyMsg, '❌') !== false || stripos($verifyMsg, 'error') !== false || stripos($verifyMsg, 'fail') !== false) ? 'red' : 'green'; ?>"> <?php echo $verifyMsg; ?> </div>
    <?php endif; ?>


    
    <div class="form-group">
        <label for="username"><span class="material-symbols-outlined">person</span>Username</label>
        <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($_SESSION['user']); ?>" autocomplete="off" />
    </div>
    <div class="form-group">
        <label for="email"><span class="material-symbols-outlined">mail</span>Email</label>
        <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($_SESSION['email']); ?>" readonly />
        <span class="material-symbols-outlined edit-icon" onclick="openEmailModal()">edit</span> </div>
    <div class="form-group">
        <label for="old-password"><span class="material-symbols-outlined">lock</span>Old Password</label>
        <input type="password" id="old-password" name="old_password" autocomplete="new-password" />
    </div>
    <div class="form-group">
        <label for="new-password"><span class="material-symbols-outlined">lock_reset</span>New Password</label>
        <input type="password" id="new-password" name="new_password" autocomplete="new-password"/>
    </div>
    <div class="action-buttons">
        <button type="submit" class="save-btn">Save Changes</button>
        <button type="button" class="cancel-btn" onclick="goBack()">Cancel</button>
    </div>
</form>

<!-- Email Modal -->
<div class="modal" id="emailModal">
    <div class="modal-content"> <span class="close-modal" onclick="closeEmailModal()">&times;</span>
        <h3>Change Email</h3>
        <div id="emailMessage" style="margin-bottom:10px;font-size:14px;"></div>
        <form id="emailChangeForm">
            <input type="email" id="newEmailInput" name="new_email" placeholder="Enter new email" required style="width: 100%; padding: 10px; margin-bottom: 10px; border-radius: 6px; border: 1px solid #ccc;">
            <button type="submit" id="snd" class="save-btn" style="width: 100%; height: 27px; border-radius: 10px; border-width: 0px;">Request OTP</button>
        </form>
        <div class="timer" id="otpTimer"></div>
        <div class="otp-inputs" id="otpInputs" style="margin-top:10px; display:none;"></div>
        <div class="loading" id="otpLoading" style="display:none;">
            <div class="spinner"></div>
            <span>Checking OTP...</span> </div>
        <div id="otpResultAnimation" class="result-animation"></div>
    </div>
</div>
<script>
function goBack() {
    if (document.referrer) {
        // If the user came from another page, go back
        window.history.back();
    }
    else {
        if ( $row1[ 'is_submitted' ] ) { 
            window.location.href ="../user-dashb.php" ;
            exit();
        } else {
            window.location.href= "../App_form_fillng/fill_form.php";
            exit();
        }
  }
}

function openEmailModal() {
    document.getElementById('emailModal').style.display = 'block';
}
let otpInterval; // global variable

function closeEmailModal() {
    document.getElementById('emailModal').style.display = 'none';
    document.getElementById('otpTimer').style.display = 'none';
    document.getElementById('otpInputs').style.display = 'none';
    document.getElementById('emailChangeForm').style.display = 'block';
    document.getElementById("emailMessage").innerHTML = "";
    document.getElementById("newEmailInput").value = "";

    // Clear the timer if it's running
    if (otpInterval) clearInterval(otpInterval);
}
function wait(){
    document.getElementById('snd').disabled = true;
    document.getElementById('snd').style.opacity = 0.6;
    document.getElementById('snd').style.cursor = 'not-allowed';

}
function startTimer(duration) {
    const timerEl = document.getElementById("otpTimer");
    let seconds = duration;

    // Clear any previous interval
    if (otpInterval) clearInterval(otpInterval);

    timerEl.style.display = "block";

    otpInterval = setInterval(() => {
        const min = Math.floor(seconds / 60);
        const sec = seconds % 60;
        timerEl.textContent = `OTP expires in ${min}:${sec < 10 ? '0' + sec : sec}`;
        seconds--;

        if (seconds < 0) {
            clearInterval(otpInterval);
            timerEl.textContent = "OTP expired. Please request again.";
            document.getElementById('otpInputs').style.display = 'none';
            
        }
    }, 1000);
}

function handleOTPInputs(otpLength = 6) {
    const container = document.getElementById("otpInputs");
    container.innerHTML = "";
    container.style.display = "flex";
    for (let i = 0; i < otpLength; i++) {
        const input = document.createElement("input");
        input.maxLength = 1;
        input.type = "tel";  // or use input.setAttribute("pattern", "\\d*")
        input.inputMode = "numeric";
        input.addEventListener("input", () => {
            if (input.value && i < otpLength - 1) {
                container.children[i + 1].focus();
            }
            const otp = Array.from(container.children).map(inp => inp.value).join("");
            if (otp.length === otpLength) {
                document.getElementById("otpLoading").style.display = "flex";
                fetch("update_email.php", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/x-www-form-urlencoded"
                    },
                    body: `verify_otp=1&otp=${encodeURIComponent(otp)}`
                })
                .then(response => response.json())
                .then(data => {
                    document.getElementById("otpLoading").style.display = "none";
                    if (data.success) {
                        document.getElementById("emailMessage").innerHTML = `<span style='color:green'>${data.message}</span>`;
                        document.getElementById("email").value = document.getElementById("newEmailInput").value;
                        showAnimation(true);
                    } else {
                        document.getElementById("emailMessage").innerHTML = `<span style='color:red'>${data.message}</span>`;
                        showAnimation(false);
                    }
                })
                .catch(error => {
                    document.getElementById("otpLoading").style.display = "none";
                    document.getElementById("emailMessage").innerHTML = `<span style='color:red'>Error verifying OTP. Please try again.</span>`;
                    showAnimation(false);
                });
            }
        });

        container.appendChild(input);
    }

    container.children[0].focus();
}

document.getElementById("emailChangeForm").addEventListener("submit", function (e) {
  e.preventDefault();
    wait();
  const email = document.getElementById("newEmailInput").value;

  fetch("update_email.php", {
    method: "POST",
    headers: { "Content-Type": "application/x-www-form-urlencoded" },
    body: `request_otp=1&new_email=${encodeURIComponent(email)}`
  })
    .then(response => response.json())
    .then(data => {
          document.getElementById('snd').disabled = false;
    document.getElementById('snd').style.opacity = 1;
    document.getElementById('snd').style.cursor = 'pointer';
if (data.success) {
        document.getElementById("emailMessage").innerHTML = `<span style='color:green'>${data.message}</span>`;
        handleOTPInputs(); // show inputs
        startTimer(90);
      } else {
        document.getElementById("emailMessage").innerHTML = `<span style='color:red'>${data.message}</span>`;
      }
    })
    .catch(error => {
                document.getElementById('snd').disabled = false;
    document.getElementById('snd').style.opacity = 1;
    document.getElementById('snd').style.cursor = 'pointer';
      document.getElementById("emailMessage").innerHTML = "<span style='color:red'>Something went wrong. Try again.</span>";
    });
});

function showAnimation(success) {
  const anim = document.getElementById('otpResultAnimation');
  anim.className = 'result-animation ' + (success ? 'success' : 'error');
  anim.style.display = 'block';

  setTimeout(() => {
    anim.style.display = 'none';
    anim.className = 'result-animation'; // Reset class

    if (success) {
      closeEmailModal();
    } else {
      //document.getElementById('spinner').style.display = 'none';
      document.getElementById('emailChangeForm').style.display = 'block';
    }
  }, 1500);
}


</script>
</body>
</html>
