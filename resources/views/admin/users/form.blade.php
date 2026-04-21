<x-layout :title="$mode === 'create' ? 'Jauns lietotājs' : 'Rediģēt lietotāju'">
    <section class="panel panel-page">
        <div class="panel__head">
            <h2>{{ $mode === 'create' ? 'Jauns lietotājs' : 'Rediģēt lietotāju' }}</h2>
            <p>Pārvaldi konta datus, lomu un piekļuves statusu.</p>
        </div>

        <form
            method="POST"
            action="{{ $mode === 'create' ? route('admin.users.store') : route('admin.users.update', $user) }}"
            class="form-stack"
        >
            @csrf
            @if ($mode === 'edit')
                @method('PUT')
            @endif

            <div class="form-grid">
                <div class="form-field">
                    <label for="name">Vārds</label>
                    <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required>
                </div>

                <div class="form-field">
                    <label for="email">E-pasts</label>
                    <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required>
                </div>
            </div>

            <div class="form-grid">
                <div class="form-field">
                    <label for="password">Parole</label>
                    <input id="password" type="password" name="password" {{ $mode === 'create' ? 'required' : '' }}>
                </div>

                <div class="form-field">
                    <label for="role">Loma</label>
                    <select id="role" name="role">
                        <option value="user" @selected(old('role', $user->role) === 'user')>user</option>
                        <option value="admin" @selected(old('role', $user->role) === 'admin')>admin</option>
                    </select>
                </div>
            </div>

            <div class="form-field">
                <label for="is_active">Statuss</label>
                <select id="is_active" name="is_active">
                    <option value="1" @selected((string) old('is_active', (int) $user->is_active) === '1')>Aktīvs</option>
                    <option value="0" @selected((string) old('is_active', (int) $user->is_active) === '0')>Neaktīvs</option>
                </select>
            </div>

            <div class="form-actions">
                <button type="submit" class="button button--primary">Saglabāt</button>
                <a href="{{ route('admin.users.index') }}" class="button button--secondary">Atpakaļ</a>
            </div>
        </form>
    </section>
</x-layout>
