<x-layout title="Mans profils">
    <section class="panel panel-page">
        <div class="panel__head">
            <h2>Mans profils</h2>
            <p>Maini konta informaciju un paroli.</p>
        </div>

        <form method="POST" action="{{ route('profile.update') }}" class="form-stack">
            @csrf
            @method('PUT')

            <div class="form-grid">
                <div class="form-field">
                    <label for="name">Vards</label>
                    <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required>
                </div>

                <div class="form-field">
                    <label for="email">E-pasts</label>
                    <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required>
                </div>
            </div>

            <div class="form-grid">
                <div class="form-field">
                    <label for="password">Jauna parole</label>
                    <input id="password" type="password" name="password" autocomplete="new-password">
                </div>

                <div class="form-field">
                    <label for="password_confirmation">Paroles apstiprinajums</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password">
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="button button--primary">Saglabat izmainas</button>
            </div>
        </form>
    </section>
</x-layout>
