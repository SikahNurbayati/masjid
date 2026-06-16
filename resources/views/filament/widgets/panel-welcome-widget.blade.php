@php
    $user = filament()->auth()->user();
    $roleLabel = \App\Support\UserRole::labels()[$user->role] ?? $user->role;
    $welcomeHint = \App\Support\UserRole::dashboardWelcomeHint($user);
@endphp

<x-filament-widgets::widget>
    <x-filament::section
        class="panel-welcome"
        :heading="null"
    >
        <div class="panel-welcome-inner">
            <x-filament-panels::avatar.user
                size="lg"
                :user="$user"
                loading="lazy"
            />

            <div class="panel-welcome-copy">
                <p class="panel-welcome-eyebrow">Selamat datang kembali</p>
                <h2 class="panel-welcome-name">{{ filament()->getUserName($user) }}</h2>
                <p class="panel-welcome-role">{{ $roleLabel }}</p>
                <p class="panel-welcome-hint">
                    {{ $welcomeHint }}
                </p>
            </div>

            <form
                action="{{ filament()->getLogoutUrl() }}"
                method="post"
                class="panel-welcome-logout"
            >
                @csrf
                <x-filament::button
                    color="gray"
                    icon="heroicon-o-arrow-left-end-on-rectangle"
                    tag="button"
                    type="submit"
                >
                    Keluar
                </x-filament::button>
            </form>
        </div>
    </x-filament::section>
</x-filament-widgets::widget>

<style>
    .panel-welcome .panel-welcome-inner {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 1.25rem 1.5rem;
    }

    .panel-welcome .panel-welcome-copy {
        flex: 1 1 16rem;
        min-width: 0;
    }

    .panel-welcome .panel-welcome-eyebrow {
        margin: 0 0 0.25rem;
        font-size: 0.75rem;
        font-weight: 500;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: rgb(var(--gray-500));
    }

    .panel-welcome .panel-welcome-name {
        margin: 0;
        font-size: 1.35rem;
        font-weight: 700;
        line-height: 1.25;
        color: rgb(var(--gray-950));
    }

    .panel-welcome .panel-welcome-role {
        margin: 0.35rem 0 0.5rem;
        font-size: 0.875rem;
        font-weight: 500;
        color: rgb(var(--primary-600));
    }

    .panel-welcome .panel-welcome-hint {
        margin: 0;
        max-width: 42rem;
        font-size: 0.875rem;
        line-height: 1.55;
        color: rgb(var(--gray-600));
    }

    .panel-welcome .panel-welcome-logout {
        margin-left: auto;
    }
</style>
