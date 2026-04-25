<x-layout title="Admin panelis">
    <section class="panel panel-page">
        <div class="panel__head">
            <h2>Administracijas panelis</h2>
            <p>Parskats par lietotajiem, lomam, receptem un spelem.</p>
        </div>

        <div class="admin-stats">
            <div class="stat-box"><span>Lietotaji</span><strong>{{ $stats['users'] }}</strong></div>
            <div class="stat-box"><span>Administratori</span><strong>{{ $stats['admins'] }}</strong></div>
            <div class="stat-box"><span>Receptes</span><strong>{{ $stats['recipes'] }}</strong></div>
            <div class="stat-box"><span>Rezultati</span><strong>{{ $stats['scores'] }}</strong></div>
        </div>

        <div class="admin-actions">
            <a href="{{ route('admin.users.index') }}" class="button button--secondary">Parvaldit lietotajus</a>
            <a href="{{ route('admin.roles.index') }}" class="button button--secondary">Parvaldit lomas</a>
            <a href="{{ route('admin.recipes.index') }}" class="button button--secondary">Parvaldit receptes</a>
        </div>

        <div class="admin-grid">
            <div class="panel panel-inner">
                <div class="panel__head panel__head--compact">
                    <h2>Jaunakie lietotaji</h2>
                </div>
                <div class="simple-list">
                    @foreach ($recentUsers as $user)
                        <div class="simple-list__item">
                            <strong>{{ $user->name }}</strong>
                            <span>{{ $user->email }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="panel panel-inner">
                <div class="panel__head panel__head--compact">
                    <h2>Jaunakas receptes</h2>
                </div>
                <div class="simple-list">
                    @foreach ($recentRecipes as $recipe)
                        <div class="simple-list__item">
                            <strong>{{ $recipe->title }}</strong>
                            <span>{{ $recipe->cook_minutes }} min</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="panel panel-inner">
                <div class="panel__head panel__head--compact">
                    <h2>Jaunakie rezultati</h2>
                </div>
                <div class="simple-list">
                    @foreach ($recentScores as $score)
                        <div class="simple-list__item">
                            <strong>{{ $score->user?->name ?? 'Viesis' }}</strong>
                            <span>{{ $score->score }} punkti / {{ $score->survival_seconds }} s</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
</x-layout>
