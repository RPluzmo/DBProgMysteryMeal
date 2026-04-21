<x-layout title="Reģistrēties">
    <section class="auth-shell">
        <div class="auth-card">
            <div class="panel__head">
                <h2>Izveidot kontu</h2>
                <p>Konts ļauj saglabāt favorītus, receptes un rezultātus pie sava profila.</p>
            </div>

            <form method="POST" action="{{ route('register.store') }}" class="form-stack">
                @csrf
                <div class="form-field">
                    <label for="name">Vārds</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required>
                </div>

                <div class="form-field">
                    <label for="email">E-pasts</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required>
                </div>

                <div class="form-field">
                    <label for="password">Parole</label>
                    <input id="password" type="password" name="password" required>
                </div>

                <div class="form-field">
                    <label for="password_confirmation">Apstiprini paroli</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required>
                </div>

                <button type="submit" class="button button--primary">Reģistrēties</button>
            </form>

            <p class="auth-link-row">
                Jau ir konts?
                <a href="{{ route('login') }}">Ielogojies šeit</a>
            </p>
        </div>
    </section>
</x-layout>
