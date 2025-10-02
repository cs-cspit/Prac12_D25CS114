<?php
include "db12.php";
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $event_date = $_POST['event_date'];

    $stmt = $conn->prepare("INSERT INTO events12 (title, description, event_date) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $title, $description, $event_date);

    if ($stmt->execute()) {
        $message = " Event added successfully!";
    } else {
        $message = " Failed to add event!";
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Create Event 12</title>
    <style>
        body { background:#f5f0ff; font-family:Arial; display:flex; justify-content:center; align-items:center; height:100vh; }
        .box { background:#ca79e0; padding:25px; border-radius:12px; width:400px; color:white; text-align:center; }
        input, textarea { width:95%; padding:8px; margin:8px 0; border-radius:5px; border:none; }
        button { width:100%; padding:10px; background:#8e2f9e; color:white; border:none; border-radius:6px; cursor:pointer; }
        .msg { margin-top:10px; background:white; color:#8e2f9e; padding:6px; border-radius:6px; font-weight:bold; }
        a { display:block; margin-top:12px; color:yellow; text-decoration:none; }
    </style>
</head>
<body>
    <div class="box">
        <h2> Add Event 12</h2>
        <form method="post">
            <input type="text" name="title" placeholder="Event Title" required><br>
            <textarea name="description" placeholder="Event Description"></textarea><br>
            <input type="date" name="event_date" required><br>
            <button type="submit">Add Event</button>
        </form>
        <?php if(!empty($message)) echo "<p class='msg'>$message</p>"; ?>
        <a href="read_events12.php">View All Events</a>
    </div>
</body>
</html>
