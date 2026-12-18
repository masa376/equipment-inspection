@props(['title' => ''])

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ? $title . ' | ' : '' }}点検・保守記録</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-100 text-gray-800">

    <header class="bg-white shadow">
        <div class="mx-auto flex max-w-5xl items-center justify-between px-4 py-3">
            <nav class="flex items-center gap-4 text-sm">
                <a href="{{ route('dashboard') }}" class="font-bold">点検・保守記録</a>
                <a href="{{ route('inspections.today') }}" class="text-gray-600 hover:text-gray-900">今日の点検</a>
                <a href="{{ route('inspections.index') }}" class="text-gray-600 hover:text-gray-900">点検履歴</a>
                <a href="{{ route('maintenance-records.index') }}" class="text-gray-600 hover:text-gray-900">保守記録</a>
                @can('admin')
                    <a href="{{ route('admin.equipment.index') }}" class="text-gray-600 hover:text-gray-900">装置管理</a>
                    <a href="{{ route('admin.users.index') }}" class="text-gray-600 hover:text-gray-900">ユーザー管理</a>
                @endcan
            </nav>
            <div class="flex items-center gap-3 text-sm">
                <span>{{ auth()->user()->name }}</span>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="text-gray-600 underline">ログアウト</button>
                </form>
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-5xl px-4 py-6">
        @if (session('status'))
            <div class="mb-4 rounded bg-green-50 p-3 text-sm text-green-800">{{ session('status') }}</div>
        @endif

        {{ $slot }}
    </main>

</body>
</html>