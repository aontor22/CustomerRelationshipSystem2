<?php
include '../includes/connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $email = $_POST["email"];
    $password = $_POST["password"];

    $hashed_password = password_hash($password, PASSWORD_BCRYPT);

    $check_query = $conn->prepare("SELECT * FROM admin WHERE adminname = ? OR email = ?");
    $check_query->bind_param("ss", $username, $email);
    $check_query->execute();
    $check_result = $check_query->get_result();

    if ($check_result->num_rows > 0) {
        die("Admin name or email already exists!");
    }

    if ($stmt){
        ?>
            <script>
                swal({
                    title: "Success!",
                    text: "New User Data inserted!",
                    icon: "success",
                });
            </script>
        <?php
    }

    $stmt = $conn->prepare("INSERT INTO admin (adminname, email, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $username, $email, $hashed_password);

    if ($stmt->execute()) {
        echo "
        <script>
            alert('Admin created successfully!');
            window.location.href = './main.php';
        </script>";
        
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();
?>
