<x-app-layout title="ユーザー管理">
    <div class="mb-4 flex items-center justify-between">
        <h1 class="text-xl font-bold">ユーザー管理</h1>
        <a href="{{ route('admin.users.create') }}"
            class="rounded bg-blue-600 px-4 py-2 text-sm text-white hover:bg-blue-700">ユーザーを登録</a>
    </div>

    <div class="overflow-x-auto rounded bg-white shadow">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-left text-gray-600">
                <tr>
                    <th class="px-4 py-2">名前</th>
                    <th class="px-4 py-2">メールアドレス</th>
                    <th class="px-4 py-2">権限</th>
                    <th class="px-4 py-2">状態</th>
                    <th class="px-4 py-2"></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $user)
                    <tr class="border-t {{ $user->is_active ? '' : 'text-gray-400' }}">
                        <td class="px-4 py-2">
                            {{ $user->name }}
                            @if ($user->is(auth()->user()))
                                <span class="ml-1 text-xs text-gray-500">（自分）</span>
                            @endif
                        </td>
                        <td class="px-4 py-2">{{ $user->email }}</td>
                        <td class="px-4 py-2">
                            @if ($user->isAdmin())
                                <span class="rounded bg-blue-100 px-2 py-1 text-xs text-blue-800">管理者</span>
                            @else
                                <span class="rounded bg-gray-100 px-2 py-1 text-xs text-gray-700">スタッフ</span>
                            @endif
                        </td>
                        <td class="px-4 py-2">{{ $user->is_active ? '有効' : '無効' }}</td>
                        <td class="px-4 py-2 text-right">
                            <a href="{{ route('admin.users.edit', $user) }}" class="text-blue-600 hover:underline">編集</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-app-layout>