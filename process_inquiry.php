<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    require_once "config.php";

    // Get & sanitize values
    $name        = trim($_POST["name"] ?? "");
    $email       = trim($_POST["email"] ?? "");
    $phone       = trim($_POST["phone"] ?? "");
    $destination = trim($_POST["destination"] ?? "");
    $start_date  = trim($_POST["start_date"] ?? "");
    $end_date    = trim($_POST["end_date"] ?? "");
    $travelers   = intval($_POST["travelers"] ?? 0);
    $message     = trim($_POST["message"] ?? "");

    // Basic validation
    if (
        $name === "" || $email === "" || $phone === "" ||
        $destination === "" || $start_date === "" || $end_date === "" ||
        $travelers <= 0
    ) {
        header("Location: index.php?status=error");
        exit();
    }

    $sql = "INSERT INTO travel_inquiries 
            (name, email, phone, destination, start_date, end_date, travelers, message) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    if ($stmt) {
        mysqli_stmt_bind_param(
            $stmt,
            "ssssssis",
            $name,
            $email,
            $phone,
            $destination,
            $start_date,
            $end_date,
            $travelers,
            $message
        );

        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            mysqli_close($conn);
            header("Location: index.php?status=success");
            exit();
        } else {
            mysqli_stmt_close($stmt);
            mysqli_close($conn);
            header("Location: index.php?status=error");
            exit();
        }
    } else {
        mysqli_close($conn);
        header("Location: index.php?status=error");
        exit();
    }
} else {
    header("Location: index.php");
    exit();
}
?>
