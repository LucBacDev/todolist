<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Todo List</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <nav class="bg-blue-600 text-white shadow-lg">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center">
            <a href="{{ route('todos.index') }}" class="text-2xl font-bold">📝 Todo List</a>
            <div class="flex items-center gap-6">
                <ul class="flex gap-6">
                    <li><a href="{{ route('todos.index') }}" class="hover:text-blue-200">Danh sách</a></li>
                    <li><a href="{{ route('todos.create') }}" class="hover:text-blue-200">Thêm mới</a></li>
                </ul>
                
                @auth
                    <div class="flex items-center gap-4 border-l pl-6 border-blue-400">
                        <span>👤 {{ Auth::user()->name }}</span>
                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="hover:text-blue-200 font-semibold">Đăng xuất</button>
                        </form>
                    </div>
                @endauth
            </div>
        </div>
    </nav>

    <main class="min-h-screen py-8">
        @if (session('success'))
            <div class="container mx-auto mb-4 px-6">
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="bg-gray-800 text-white text-center py-4 mt-8">
        <p>&copy; 2024 Todo List Application</p>
    </footer>
</body>
</html>
