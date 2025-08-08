
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Upload Form</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="h-screen flex items-center justify-center bg-gradient-to-r from-purple-700 to-blue-500">
  <div class="bg-white rounded-2xl shadow-xl p-8 w-80 text-center">
    <h2 class="text-2xl font-bold text-purple-700 mb-6">Upload Your Image</h2>
    <form action="upload.php" method="POST" enctype="multipart/form-data" class="space-y-4">
      <input 
        type="text" 
        name="name" 
        placeholder="Enter Name" 
        class="w-full p-2 border-2 border-purple-500 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-600" 
        required
      >
      <input 
        type="file" 
        name="image" 
        class="w-full p-2 border-2 border-purple-500 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-600" 
        required
      >
      <button 
        type="submit" name="submit"
        class="w-full bg-purple-600 text-white py-2 rounded-lg font-semibold hover:bg-purple-700 transition"
      >
        Upload
      </button>
    </form>
  </div>
</body>
</html>
