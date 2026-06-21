@php($bg = $backgroundUrl ?? (isset($site) ? $site->headerForRoute(request()->route()?->getName() ?? '', ($title ?? ''))['backgroundUrl'] : asset('img/hero1.jpg')))
@php($pageTitle = $pageTitle ?? (isset($site) ? $site->headerForRoute(request()->route()?->getName() ?? '', ($title ?? ''))['title'] : ($title ?? '')))
@php($crumbCurrent = $crumbCurrent ?? $pageTitle)

<section class="page-hero" style="--page-hero-bg:url({{ json_encode($bg, JSON_UNESCAPED_SLASHES) }})">
	<div class="page-hero-overlay"></div>
	<div class="container page-hero-inner">
		<h1 class="page-hero-title">{{ $pageTitle }}</h1>
		<div class="page-hero-breadcrumb">
			<a href="{{ route('home') }}">Home</a>
			<span aria-hidden="true">/</span>
			<span>{{ $crumbCurrent }}</span>
		</div>
	</div>
</section>

<style>
	.page-hero{
		position:relative;
		min-height: 46vh;
		display:flex;
		align-items:flex-end;
		padding: 6.5rem 0 3.35rem; /* space for fixed nav */
		color:#fff;
		background-image: var(--page-hero-bg);
		background-size: cover;
		background-position: center;
	}
	.page-hero-overlay{
		position:absolute;
		inset:0;
		background: linear-gradient(180deg, rgba(0,0,0,.25), rgba(0,0,0,.72));
	}
	.page-hero-inner{ position:relative; z-index:1; text-align:center; }
	.page-hero-title{
		margin:0 0 .6rem;
		font-family:'Cinzel', Georgia, serif;
		font-weight:500;
		letter-spacing:.06em;
		text-transform:uppercase;
		font-size: clamp(2.15rem, 4.1vw, 3.1rem);
		line-height:1.12;
		text-shadow: 0 22px 55px rgba(0,0,0,.55);
	}
	.page-hero-breadcrumb{
		font-size:.9rem;
		color:rgba(255,255,255,.82);
		letter-spacing:.02em;
	}
	.page-hero-breadcrumb a{
		color:rgba(255,255,255,.88);
		text-decoration:none;
		border-bottom:1px solid rgba(255,255,255,.28);
	}
	.page-hero-breadcrumb a:hover{ color:#fff; border-bottom-color: rgba(255,255,255,.55); }
	@media (max-width: 700px){
		.page-hero{ min-height: 42vh; padding: 7.25rem 0 2.75rem; }
		.page-hero-title{ font-size: clamp(1.65rem, 7.5vw, 2.35rem); }
	}
	@media (max-width: 480px){
		.page-hero{ min-height: 40vh; padding: 8.75rem 0 2.5rem; }
		.page-hero-title{ font-size: clamp(1.45rem, 6.8vw, 2rem); line-height:1.15; }
		.page-hero-breadcrumb{ font-size:.82rem; }
	}
</style>

