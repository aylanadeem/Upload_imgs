<?php
require_once "database.php";
$sql = "SELECT * FROM user_data";
$result = mysqli_query($conn , $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Profile Card</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen flex items-center justify-center bg-gradient-to-r from-purple-700 to-blue-500">
  <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">

    <?php
    while($row = mysqli_fetch_array($result)){
      $name = $row["name"];
      $img = $row["image"];
      $imgurl = "uploads/" . $img;
    ?>
      <div class="bg-white rounded-2xl shadow-xl p-8 w-80 text-center">
        <img src="<?php echo $imgurl ?>" alt="Profile Picture" class="w-24 h-24 rounded-full mx-auto mb-4 border-2 border-purple-500 object-cover">
        <p class="text-lg font-semibold text-purple-700"><?php echo $name ?></p>
      </div>
    <?php
    }
    ?>
  </div>
</body>
</html>
