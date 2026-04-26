<x-layout title="Ielogoties">
    <section class="auth-shell">
        <div class="auth-card">
            <div class="panel__head">
                <h2>Ielogoties</h2>
            </div>

            <form method="POST" action="{{ route('login.store') }}" class="form-stack">
                @csrf
                <div class="form-field">
                    <label for="email">E-pasts</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required>
                </div>

                <div class="form-field">
                    <label for="password">Parole</label>
                    <input id="password" type="password" name="password" required>
                </div>

                <label class="checkbox-field">
                    <input type="checkbox" name="remember" value="1">
                    <span>Atcerēties mani</span>
                </label>

                <button type="submit" class="button button--primary">Ielogoties</button>
            </form>

            <div>
                <h2>admin@admin.lv</h2>
            </div>
            <div>
                <h2>password</h2>
            </div>

            <p class="auth-link-row">
                Nav konta?
                <a href="{{ route('register') }}">Reģistrējies šeit</a>
            </p>
        </div>
    </section>
</x-layout>
