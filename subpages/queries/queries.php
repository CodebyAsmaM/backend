<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FAQs & Contact Us</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="../header_cards.css">
    <link rel="stylesheet" href="queries.css">
    <style>
      
    </style>
</head>
<body>
   <!----------------------------------Navbar ------------------------------------------------------->
   <?php include '../../navbar.php'; ?>
    <!------------------------------------Heading---------------------------------->
    <div class="header">
    <h1>FAQ&CONTACT US</h1>
</div>

<div class="container">
    <!-- FAQ Section -->
    <div class="faq-container">
        <h2>Application FAQs:</h2>
<?php
            // Example: Fetching deadlines from database
            include '../../dbconnection.php';
            $sql = "SELECT id, question, answer FROM faqs";
            $result = $mysqli->query($sql);

            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo  '<div class="faq">
 
                     <span>'. $row['question'] .'</span>
                <i class="fas fa-plus toggle-btn"></i>
                      </div>
                   <div class="answer">'. $row['answer'] .'</div>
        <hr>';
    }
} else {
      echo "<span>.no Faq found .</span>";
  
}
?></div>

<?php
// Get data from form

if (isset($_POST['submit'])) {
$subject=$_POST['subject'];
$name = $_POST['name'];
$email = $_POST['email'];
$message = $_POST['message'];

// Insert query
$sql = "INSERT INTO contactus (name, email, message,subject) VALUES ('$name', '$email', '$message','$subject')";

if ($mysqli->query($sql) === TRUE) {
    echo " Message sent successfully!";
} else {
    echo "Error: " . $sql . "<br>" . $mysqli->error;
}
}
?>


<form method="POST" action="">
    <!-- Contact Us Section -->
    <div class="contact-section">
        <h1>Contact us:</h1>
        <div class="contact-box">
            <input type="text" placeholder="Your Name" name="name">
            <input type="text" placeholder="Subject" name="subject">
            <input type="email" placeholder="Email" name="email">
         
            <textarea placeholder="Message" rows="5" name="message"></textarea>
            <input type="submit" value="submit" name="submit" class="btn">
        </div>
    </div></form>
</div>
<?php
$mysqli->close();
?>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const faqs = document.querySelectorAll(".faq");

            faqs.forEach(faq => {
                const toggleBtn = faq.querySelector(".toggle-btn");
                const answer = faq.nextElementSibling;

                faq.addEventListener("click", function() {
                    if (answer.style.display === "block") {
                        answer.style.display = "none";
                        toggleBtn.classList.replace("fa-minus", "fa-plus");
                    } else {
                        answer.style.display = "block";
                        toggleBtn.classList.replace("fa-plus", "fa-minus");
                    }
                });
            });
        });
    </script>
 <!----------------------------------FooterSection -------------------------------------------------->
 <?php include '../../footer.php'; ?>
</body>
</html>
