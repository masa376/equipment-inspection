<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ダッシュボード | 点検・保守記録</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-100 p-6">

    <x-app-layout title="ダッシュボード">
        <h1 class="text-xl font-bold">ダッシュボード</h1>

        <p class="mt-4">ようこそ、{{ auth()->user()->name }} さん</p>
        <p class="mt-2 text-sm text-gray-600">
            権限：{{ auth()->user()->isAdmin() ? '管理者' : 'スタッフ' }}
        </p>

        @can('admin')
            <div class="mt-4 rounded bg-blue-50 p-4 text-blue-800">
                管理者メニュー (装置の登録・点検項目の設定・ユーザー管理)
            </div>
        @endcan
    </x-app-layout>
</body>
</html>