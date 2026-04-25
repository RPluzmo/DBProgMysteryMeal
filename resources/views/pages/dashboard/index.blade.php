<x-layout title="Mystery Meal" :app-data="$appData">
    @include('pages.dashboard.partials.hero', ['appData' => $appData])

    <div class="dashboard-grid">
        @include('pages.dashboard.partials.recipe-search', ['appData' => $appData])
        @include('pages.dashboard.partials.recipe-results')
        @include('pages.dashboard.partials.favorites', ['appData' => $appData])
        @include('pages.dashboard.partials.custom-recipes-list')
        @include('pages.dashboard.partials.custom-recipes-form', ['appData' => $appData])
        @include('pages.dashboard.partials.minigame', ['appData' => $appData])
    </div>
</x-layout>
