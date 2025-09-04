<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Laravel 12</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex">

    <!-- Sidebar -->
    <aside class="w-64 bg-indigo-700 text-white min-h-screen p-5">
        <h2 class="text-2xl font-bold mb-6">My Dashboard</h2>
        <nav class="space-y-3">
            <a href="{{ url('/dashboard') }}" class="block py-2 px-3 rounded hover:bg-indigo-600">🏠 Home</a>
            <a href="{{ url('/reports') }}" class="block py-2 px-3 rounded hover:bg-indigo-600">📊 Reports</a>
            <a href="#" class="block py-2 px-3 rounded hover:bg-indigo-600">⚙️ Settings</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full text-left py-2 px-3 rounded hover:bg-red-600">🚪 Logout</button>
            </form>
        </nav>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 p-8">
        <!-- Header -->
        <header class="flex justify-between items-center mb-8">
            <h1 class="text-2xl font-bold text-gray-800">Welcome {{ Auth::user()->name ?? 'User' }} 🎉</h1>
            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">Online</span>
        </header>

        <!-- Cards -->
        <section class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white shadow rounded-lg p-6">
                <h2 class="text-gray-500 text-sm mb-2">Total Users</h2>
                <p class="text-2xl font-bold text-indigo-600">1,245</p>
            </div>
            <div class="bg-white shadow rounded-lg p-6">
                <h2 class="text-gray-500 text-sm mb-2">Orders</h2>
                <p class="text-2xl font-bold text-indigo-600">320</p>
            </div>
            <div class="bg-white shadow rounded-lg p-6">
                <h2 class="text-gray-500 text-sm mb-2">Revenue</h2>
                <p class="text-2xl font-bold text-indigo-600">$12,400</p>
            </div>
        </section>

        <!-- Table -->
        <section class="bg-white shadow rounded-lg p-6">
            <h2 class="text-lg font-semibold mb-4 text-gray-700">Recent Activity</h2>
            <table class="w-full border border-gray-200">
                <thead>
                    <tr class="bg-gray-100 text-gray-600">
                        <th class="p-3 border">Name</th>
                        <th class="p-3 border">entry time</th>
                        <th class="p-3 border">Activity</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="text-center">
                        <td class="p-3 border">Prissa</td>
                        <td class="p-3 border">10.45 9/4/25</td>
                        <td class="p-3 border text-green-600 font-semibold">Online</td>
                    </tr>
                    <tr class="text-center">
                        <td class="p-3 border">Kya</td>
                        <td class="p-3 border">11.50 11/4/25</td>
                        <td class="p-3 border text-yellow-600 font-semibold">Oflline</td>
                    </tr>
                    <tr class="text-center">
                        <td class="p-3 border">Mira</td>
                        <td class="p-3 border">06.20 15/4/25</td>
                        <td class="p-3 border text-red-600 font-semibold">Online</td>
                    </tr>
                </tbody>
            </table>
        </section>
    </main>
</body>
</html>
