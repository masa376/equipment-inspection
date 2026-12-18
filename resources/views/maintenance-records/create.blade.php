<x-app-layout title="保守記録の登録">
    <h1 class="mb-4 text-xl font-bold">保守記録の登録</h1>

    <form action="{{ route('maintenance-records.store') }}" method="POST" class="max-w-xl space-y-4 rounded bg-white p-6 shadow">
        @csrf
        @include('maintenance-records._form')

        <div class="flex gap-2">
            <button type="submit" class="rounded bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">登録する</button>
            <a href="{{ route('maintenance-records.index') }}" class="rounded border border-gray-300 px-4 py-2">戻る</a>
        </div>
    </form>
</x-app-layout>