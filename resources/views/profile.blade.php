<!DOCTYPE html>
<html lang="en">
<head>
  @vite('resources/css/app.css')
</head>
<body class="flex">
  <!-- Sidebar -->
  <aside class="w-64 bg-gray-800 text-white h-screen p-4">
    <h2 class="text-xl font-bold mb-6">Bening's</h2>
    <nav class="space-y-2">
      <a href="#" class="block px-4 py-2 rounded hover:bg-gray-700">Dashboard</a>
      <a href="#" class="block px-4 py-2 rounded hover:bg-gray-700">Input Data</a>
      <a href="#" class="block px-4 py-2 bg-gray-700">Profile</a>
    </nav>
  </aside>

  <!-- Main -->
  <main class="flex-1 p-6">
    <h1 class="text-2xl font-bold mb-4">Edit Profile</h1>
    <form class="space-y-4">
      <div>
        <label class="block text-sm font-medium">Nama Awal</label>
        <input type="text" class="w-full border px-4 py-2 rounded-lg" />
      </div>
      <div>
        <label class="block text-sm font-medium">Nama Akhir</label>
        <input type="text" class="w-full border px-4 py-2 rounded-lg" />
      </div>
      <div>
        <label class="block text-sm font-medium">Email</label>
        <input type="email" class="w-full border px-4 py-2 rounded-lg" />
      </div>
      <div>
        <label class="block text-sm font-medium">Alamat Klinik</label>
        <textarea class="w-full border px-4 py-2 rounded-lg"></textarea>
      </div>
      <div class="flex space-x-4">
        <button type="button" class="bg-gray-400 px-4 py-2 rounded-lg">Cancel</button>
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg">Save</button>
      </div>
    </form>
  </main>
</body>
</html>
