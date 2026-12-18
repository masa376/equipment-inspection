<div>
    <label for="name" class="block text-sm font-medium">名前 <span class="text-red-600">*</span></label>
    <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}"
        class="mt-1 w-full rounded border border-gray-300 px-3 py-2">
    @error('name')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

<div>
    <label for="email" class="block text-sm font-medium">メールアドレス <span class="text-red-600">*</span></label>
    <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}"
        class="mt-1 w-full rounded border border-gray-300 px-3 py-2">
    @error('email')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

<div>
    <label for="role" class="block text-sm font-medium">権限 <span class="text-red-600">*</span></label>
    <select name="role" id="role" class="mt-1 w-full rounded border border-gray-300 px-3 py-2">
        <option value="staff" @selected(old('role', $user->role) === 'staff')>スタッフ</option>
        <option value="admin" @selected(old('role', $user->role) === 'admin')>管理者</option>
    </select>
    @error('role')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

<fieldset class="rounded border border-gray-200 p-4">
    <legend class="px-1 text-sm text-gray-600">
        パスワード{{ $user->exists ? ' (変更するときだけ入力) ' : '' }}
    </legend>
    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label for="password" class="block text-sm font-medium">パスワード</label>
            <input id="password" name="password" type="password" autocomplete="new-password"
                class="mt-1 w-full rounded border border-gray-300 px-3 py-2">
            @error('password')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label for="password_confirmation" class="block text-sm font-medium">パスワード（確認）</label>
            <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password"
                class="mt-1 w-full rounded border border-gray-300 px-3 py-2">
        </div>
    </div>
    <p class="mt-2 text-xs text-gray-500">8文字以上</p>
</fieldset>

<div>
    <label class="flex items-center gap-2 text-sm">
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $user->is_active))>
        有効（ログイン可）
    </label>
    @error('is_active')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>