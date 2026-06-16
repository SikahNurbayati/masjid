@php
    $sections = $this->getSections();
@endphp

<x-filament-widgets::widget>
    <div class="panel-overview">
        <div class="panel-overview-header">
            <h2 class="panel-overview-title">Ringkasan pengelolaan</h2>
            <p class="panel-overview-lead">
                Akses cepat ke modul yang tersedia sesuai peran akun Anda.
            </p>
        </div>

        @forelse ($sections as $section)
            <x-filament::section
                class="panel-overview-section"
                :heading="$section['title']"
                :description="$section['description']"
                :icon="$section['icon']"
            >
                <x-slot name="afterHeader">
                    <x-filament::link
                        :href="$section['url']"
                        :color="$section['color']"
                        icon="heroicon-m-arrow-right"
                        icon-position="after"
                    >
                        Buka modul
                    </x-filament::link>
                </x-slot>

                <div class="panel-overview-grid">
                    @foreach ($section['items'] as $item)
                        <a
                            href="{{ $item['url'] }}"
                            class="panel-overview-card"
                        >
                            <span class="panel-overview-card-label">{{ $item['label'] }}</span>
                            <span class="panel-overview-card-desc">{{ $item['description'] }}</span>
                            <span class="panel-overview-card-link">
                                Buka
                                <x-filament::icon
                                    icon="heroicon-m-chevron-right"
                                    class="panel-overview-card-icon"
                                />
                            </span>
                        </a>
                    @endforeach
                </div>
            </x-filament::section>
        @empty
            <x-filament::section>
                <p class="text-sm text-gray-600">
                    Tidak ada modul yang dapat diakses untuk akun ini.
                </p>
            </x-filament::section>
        @endforelse
    </div>
</x-filament-widgets::widget>

<style>
    .panel-overview {
        display: flex;
        flex-direction: column;
        gap: 1.25rem;
    }

    .panel-overview-header {
        padding: 0 0.15rem;
    }

    .panel-overview-title {
        margin: 0;
        font-size: 1.125rem;
        font-weight: 700;
        color: rgb(var(--gray-950));
    }

    .panel-overview-lead {
        margin: 0.35rem 0 0;
        font-size: 0.875rem;
        line-height: 1.55;
        color: rgb(var(--gray-600));
    }

    .panel-overview-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(13.5rem, 1fr));
        gap: 0.75rem;
    }

    .panel-overview-card {
        display: flex;
        flex-direction: column;
        gap: 0.35rem;
        padding: 0.9rem 1rem;
        border-radius: 0.75rem;
        border: 1px solid rgb(var(--gray-200));
        background: rgb(var(--gray-50));
        text-decoration: none;
        transition: border-color 0.15s ease, box-shadow 0.15s ease, transform 0.15s ease;
    }

    .panel-overview-card:hover {
        border-color: rgb(var(--primary-300));
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.06);
        transform: translateY(-2px);
    }

    .panel-overview-card-label {
        font-size: 0.9rem;
        font-weight: 600;
        color: rgb(var(--gray-950));
    }

    .panel-overview-card-desc {
        flex: 1;
        font-size: 0.78rem;
        line-height: 1.45;
        color: rgb(var(--gray-600));
    }

    .panel-overview-card-link {
        display: inline-flex;
        align-items: center;
        gap: 0.2rem;
        margin-top: 0.15rem;
        font-size: 0.75rem;
        font-weight: 600;
        color: rgb(var(--primary-600));
    }

    .panel-overview-card-icon {
        width: 0.9rem;
        height: 0.9rem;
    }
</style>
