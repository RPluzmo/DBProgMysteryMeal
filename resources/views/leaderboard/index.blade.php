<x-layout title="Leaderboard">
    <section class="panel panel-page">
        <div class="panel__head">
            <h2>Leaderboards</h2>
            <p>Labākie rezultāti pēc noķerto ēdienu skaita un izdzīvotā laika.</p>
        </div>

        @if ($scores->count() > 0)
            <div class="table-shell">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Lietotājs</th>
                            <th>Punkti</th>
                            <th>Laiks</th>
                            <th>Datums</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($scores as $score)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $score->user?->name ?? 'Viesis' }}</td>
                                <td>{{ $score->score }}</td>
                                <td>{{ $score->survival_seconds }} s</td>
                                <td>{{ $score->created_at?->format('d.m.Y H:i') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="empty-state">
                <div>
                    <strong>Leaderboard ir tukšs</strong>
                    <p>Uzspēlē mini-spēli un izveido pirmo ierakstu.</p>
                </div>
            </div>
        @endif
    </section>
</x-layout>
